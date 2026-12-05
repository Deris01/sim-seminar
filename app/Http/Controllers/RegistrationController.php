<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RegistrationController extends Controller
{
    public function myTickets(Request $request)
    {
        $registrations = Registration::with(['event', 'attendance'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('registrations.index', compact('registrations'));
    }

    public function store(Request $request, Event $event)
    {
        if ($event->status !== 'published') {
            return back()->with('error', 'Pendaftaran untuk acara ini tidak dibuka.');
        }

        if ($event->tanggal_selesai->isPast()) {
            return back()->with('error', 'Acara ini sudah berakhir.');
        }

        return DB::transaction(function () use ($request, $event) {
            $lockedEvent = Event::where('id', $event->id)->lockForUpdate()->first();

            $existing = Registration::where('event_id', $lockedEvent->id)
                ->where('user_id', $request->user()->id)
                ->first();

            if ($existing && $existing->status_pendaftaran === 'terdaftar') {
                return back()->with('error', 'Anda sudah terdaftar pada acara ini.');
            }

            $jumlahTerdaftar = Registration::where('event_id', $lockedEvent->id)
                ->where('status_pendaftaran', 'terdaftar')
                ->count();

            if ($jumlahTerdaftar >= $lockedEvent->kuota) {
                return back()->with('error', 'Maaf, kuota peserta sudah penuh.');
            }

            if ($existing) {
                $existing->update([
                    'status_pendaftaran' => 'terdaftar',
                    'waktu_daftar' => now(),
                ]);
            } else {
                Registration::create([
                    'event_id' => $lockedEvent->id,
                    'user_id' => $request->user()->id,
                    'kode_tiket' => 'SEM-' . now()->format('Y') . '-' . strtoupper(Str::random(6)),
                    'status_pendaftaran' => 'terdaftar',
                    'waktu_daftar' => now(),
                ]);
            }

            return redirect()->route('tickets.index')->with('success', 'Pendaftaran berhasil! Tiket digital Anda sudah terbit.');
        });
    }

    public function cancel(Request $request, Registration $registration)
    {
        abort_if($registration->user_id !== $request->user()->id, 403);

        if ($registration->attendance) {
            return back()->with('error', 'Tiket yang sudah dipresensi tidak dapat dibatalkan.');
        }

        $registration->update(['status_pendaftaran' => 'batal']);

        return back()->with('success', 'Pendaftaran berhasil dibatalkan.');
    }
}