<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight">
                Dashboard {{ ucfirst(auth()->user()->role) }}
            </h2>
            @if (auth()->user()->hasRole('panitia', 'admin'))
                <a href="{{ route('events.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700">
                    + Buat Acara Baru
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-sm">{{ session('error') }}</div>
            @endif

            {{-- TAMPILAN ADMIN --}}
            @if (auth()->user()->hasRole('admin'))
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                        <p class="text-xs font-medium uppercase text-slate-500">Total Pengguna</p>
                        <p class="mt-2 text-3xl font-bold text-slate-900">{{ $stats['total_users'] }}</p>
                    </div>
                    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                        <p class="text-xs font-medium uppercase text-slate-500">Total Acara</p>
                        <p class="mt-2 text-3xl font-bold text-indigo-600">{{ $stats['total_events'] }}</p>
                    </div>
                    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                        <p class="text-xs font-medium uppercase text-slate-500">Total Pendaftar</p>
                        <p class="mt-2 text-3xl font-bold text-amber-600">{{ $stats['total_registrations'] }}</p>
                    </div>
                    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                        <p class="text-xs font-medium uppercase text-slate-500">Peserta Hadir</p>
                        <p class="mt-2 text-3xl font-bold text-emerald-600">{{ $stats['total_attendances'] }}</p>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                    <h3 class="font-semibold text-slate-800 mb-4">Acara Terbaru</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-slate-50 text-slate-600 border-b">
                                <tr>
                                    <th class="py-3 px-4">Judul Acara</th>
                                    <th class="py-3 px-4">Penyelenggara</th>
                                    <th class="py-3 px-4">Jadwal</th>
                                    <th class="py-3 px-4">Status</th>
                                    <th class="py-3 px-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @foreach ($recentEvents as $ev)
                                    <tr>
                                        <td class="py-3 px-4 font-medium text-slate-900">{{ $ev->judul }}</td>
                                        <td class="py-3 px-4 text-slate-600">{{ $ev->creator->name }}</td>
                                        <td class="py-3 px-4 text-slate-600">{{ $ev->tanggal_mulai->format('d M Y H:i') }}</td>
                                        <td class="py-3 px-4"><span class="px-2 py-0.5 text-xs rounded-full bg-slate-100">{{ $ev->status }}</span></td>
                                        <td class="py-3 px-4 text-right">
                                            <a href="{{ route('attendances.index', $ev) }}" class="text-indigo-600 hover:underline font-medium">Presensi</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            {{-- TAMPILAN PANITIA --}}
            @elseif (auth()->user()->hasRole('panitia'))
                <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                    <h3 class="font-semibold text-slate-800 mb-4">Acara yang Anda Kelola</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-slate-50 text-slate-600 border-b">
                                <tr>
                                    <th class="py-3 px-4">Judul</th>
                                    <th class="py-3 px-4">Jadwal</th>
                                    <th class="py-3 px-4">Pendaftar / Kuota</th>
                                    <th class="py-3 px-4">Status</th>
                                    <th class="py-3 px-4 text-right">Kelola</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @forelse ($events as $ev)
                                    <tr>
                                        <td class="py-3 px-4 font-medium text-slate-900">{{ $ev->judul }}</td>
                                        <td class="py-3 px-4 text-slate-600">{{ $ev->tanggal_mulai->format('d M Y H:i') }}</td>
                                        <td class="py-3 px-4 font-semibold text-indigo-600">{{ $ev->terdaftar_count }} / {{ $ev->kuota }}</td>
                                        <td class="py-3 px-4"><span class="px-2 py-0.5 text-xs rounded-full bg-slate-100">{{ $ev->status }}</span></td>
                                        <td class="py-3 px-4 text-right space-x-3">
                                            <a href="{{ route('attendances.index', $ev) }}" class="text-emerald-600 hover:underline font-medium">Presensi</a>
                                            <a href="{{ route('events.edit', $ev) }}" class="text-indigo-600 hover:underline font-medium">Edit</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="py-6 text-center text-slate-500">Belum ada acara yang dibuat.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            {{-- TAMPILAN PESERTA --}}
            @else
                <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-semibold text-slate-800">Tiket &amp; Riwayat Seminar Saya</h3>
                        <a href="{{ route('tickets.index') }}" class="text-sm text-indigo-600 hover:underline">Lihat Semua &rarr;</a>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @forelse ($myRegistrations as $reg)
                            <div class="p-4 rounded-xl border border-slate-200 flex flex-col justify-between gap-3">
                                <div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs font-mono font-semibold px-2 py-0.5 rounded bg-slate-100 text-slate-700">{{ $reg->kode_tiket }}</span>
                                        <span class="text-xs font-semibold {{ $reg->attendance ? 'text-emerald-600' : 'text-amber-600' }}">
                                            {{ $reg->attendance ? 'Hadir Terverifikasi' : ucfirst($reg->status_pendaftaran) }}
                                        </span>
                                    </div>
                                    <h4 class="font-bold text-slate-900 mt-2">{{ $reg->event->judul }}</h4>
                                    <p class="text-xs text-slate-500 mt-1">{{ $reg->event->tanggal_mulai->format('d M Y, H:i') }} WIB</p>
                                </div>

                                @if ($reg->attendance && $reg->attendance->status_kehadiran === 'hadir')
                                    <a href="{{ route('certificates.download', $reg) }}" class="inline-flex justify-center items-center px-3 py-2 bg-emerald-600 text-white text-xs font-semibold rounded-lg hover:bg-emerald-700">
                                        Unduh E-Sertifikat PDF
                                    </a>
                                @endif
                            </div>
                        @empty
                            <p class="text-sm text-slate-500 col-span-2">Anda belum mendaftar seminar apa pun. <a href="{{ route('events.index') }}" class="text-indigo-600 underline">Jelajahi katalog acara</a>.</p>
                        @endforelse
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>