<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public function download(Request $request, Registration $registration)
    {
        abort_if($registration->user_id !== $request->user()->id, 403, 'Akses sertifikat ditolak.');

        $attendance = $registration->attendance;

        if (! $attendance || $attendance->status_kehadiran !== 'hadir') {
            return back()->with('error', 'E-Sertifikat hanya dapat diunduh setelah panitia memverifikasi kehadiran Anda.');
        }

        $event = $registration->event;
        $user = $registration->user;

        $pdf = Pdf::loadView('certificates.template', compact('registration', 'event', 'user', 'attendance'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('E-Sertifikat-' . $event->slug . '-' . $user->id . '.pdf');
    }
}