<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->hasRole('admin')) {
            $stats = [
                'total_users' => User::count(),
                'total_events' => Event::count(),
                'total_registrations' => Registration::where('status_pendaftaran', 'terdaftar')->count(),
                'total_attendances' => Attendance::where('status_kehadiran', 'hadir')->count(),
            ];
            $recentEvents = Event::with('creator')->latest()->take(5)->get();
            return view('dashboard', compact('stats', 'recentEvents'));
        }

        if ($user->hasRole('panitia')) {
            $events = Event::where('created_by', $user->id)
                ->withCount(['registrations as terdaftar_count' => fn ($q) => $q->where('status_pendaftaran', 'terdaftar')])
                ->latest()
                ->get();
            return view('dashboard', compact('events'));
        }

        $myRegistrations = Registration::with(['event', 'attendance'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $upcomingEvents = Event::where('status', 'published')
            ->where('tanggal_mulai', '>=', now())
            ->orderBy('tanggal_mulai')
            ->take(4)
            ->get();

        return view('dashboard', compact('myRegistrations', 'upcomingEvents'));
    }
}