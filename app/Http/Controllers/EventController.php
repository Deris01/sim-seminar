<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::with('creator')
            ->withCount(['registrations as terdaftar_count' => fn ($q) => $q->where('status_pendaftaran', 'terdaftar')]);

        if (! $request->user() || $request->user()->hasRole('peserta')) {
            $query->whereIn('status', ['published', 'selesai']);
        } elseif ($request->user()->hasRole('panitia')) {
            $query->where('created_by', $request->user()->id);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('pembicara', 'like', '%' . $request->search . '%');
            });
        }

        $events = $query->orderByDesc('tanggal_mulai')->paginate(9)->withQueryString();
        return view('events.index', compact('events'));
    }

    public function create()
    {
        return view('events.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'pembicara' => 'required|string|max:255',
            'lokasi_atau_link' => 'required|string|max:255',
            'tipe' => 'required|in:online,offline',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'kuota' => 'required|integer|min:1',
            'status' => 'required|in:draft,published,selesai',
            'banner' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated['created_by'] = $request->user()->id;
        $validated['slug'] = Str::slug($validated['judul']) . '-' . Str::lower(Str::random(5));

        if ($request->hasFile('banner')) {
            $validated['banner'] = $request->file('banner')->store('banners', 'public');
        }

        Event::create($validated);

        return redirect()->route('events.index')->with('success', 'Acara seminar berhasil dibuat.');
    }

    public function show(Request $request, Event $event)
    {
        $registration = null;
        if ($request->user()) {
            $registration = $event->registrations()
                ->with('attendance')
                ->where('user_id', $request->user()->id)
                ->first();
        }

        return view('events.show', compact('event', 'registration'));
    }

    public function edit(Request $request, Event $event)
    {
        abort_if($request->user()->hasRole('panitia') && $event->created_by !== $request->user()->id, 403);
        return view('events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        abort_if($request->user()->hasRole('panitia') && $event->created_by !== $request->user()->id, 403);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'pembicara' => 'required|string|max:255',
            'lokasi_atau_link' => 'required|string|max:255',
            'tipe' => 'required|in:online,offline',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'kuota' => 'required|integer|min:1',
            'status' => 'required|in:draft,published,selesai',
            'banner' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('banner')) {
            if ($event->banner) {
                Storage::disk('public')->delete($event->banner);
            }
            $validated['banner'] = $request->file('banner')->store('banners', 'public');
        }

        $event->update($validated);

        return redirect()->route('events.index')->with('success', 'Data acara berhasil diperbarui.');
    }

    public function destroy(Request $request, Event $event)
    {
        abort_if($request->user()->hasRole('panitia') && $event->created_by !== $request->user()->id, 403);

        if ($event->banner) {
            Storage::disk('public')->delete($event->banner);
        }
        $event->delete();

        return redirect()->route('events.index')->with('success', 'Acara berhasil dihapus.');
    }
}