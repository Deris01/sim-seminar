<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Event;
use App\Models\Registration;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request, Event $event)
    {
        abort_if($request->user()->hasRole('panitia') && $event->created_by !== $request->user()->id, 403);

        $query = $event->registrations()
            ->with(['user', 'attendance'])
            ->where('status_pendaftaran', 'terdaftar');

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('kode_tiket', 'like', "%{$keyword}%")
                  ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$keyword}%")->orWhere('email', 'like', "%{$keyword}%"));
            });
        }

        $registrations = $query->orderBy('waktu_daftar')->get();

        return view('attendances.index', compact('event', 'registrations'));
    }

    public function verify(Request $request, Event $event)
    {
        abort_if($request->user()->hasRole('panitia') && $event->created_by !== $request->user()->id, 403);

        $request->validate([
            'kode_tiket' => 'required|string',
        ]);

        $registration = Registration::where('event_id', $event->id)
            ->where('kode_tiket', trim($request->kode_tiket))
            ->where('status_pendaftaran', 'terdaftar')
            ->first();

        if (! $registration) {
            return back()->with('error', 'Kode tiket tidak ditemukan atau status pendaftaran tidak aktif pada acara ini.');
        }

        if ($registration->attendance) {
            return back()->with('error', "Peserta {$registration->user->name} sudah tercatat hadir sebelumnya.");
        }

        $urutan = Attendance::count() + 1;
        $nomorSertifikat = 'CERT/SEM/' . now()->format('Y') . '/' . str_pad((string) $urutan, 4, '0', STR_PAD_LEFT);

        Attendance::create([
            'registration_id' => $registration->id,
            'verified_by' => $request->user()->id,
            'waktu_hadir' => now(),
            'status_kehadiran' => 'hadir',
            'nomor_sertifikat' => $nomorSertifikat,
        ]);

        return back()->with('success', "Presensi berhasil! {$registration->user->name} tercatat hadir (No. Sertifikat: {$nomorSertifikat}).");
    }

    public function reportPdf(Request $request, Event $event)
    {
        abort_if($request->user()->hasRole('panitia') && $event->created_by !== $request->user()->id, 403);

        $registrations = $event->registrations()
            ->with(['user', 'attendance'])
            ->where('status_pendaftaran', 'terdaftar')
            ->get();

        $pdf = Pdf::loadView('attendances.report-pdf', compact('event', 'registrations'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('Laporan-Kehadiran-' . $event->slug . '.pdf');
    }
}