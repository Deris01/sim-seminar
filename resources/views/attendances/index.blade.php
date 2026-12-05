<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-slate-800 leading-tight">Presensi Peserta</h2>
                <p class="text-xs text-slate-500 mt-0.5">{{ $event->judul }}</p>
            </div>
            <a href="{{ route('attendances.report', $event) }}" class="px-4 py-2 bg-slate-800 text-white text-xs font-semibold rounded-lg hover:bg-slate-900">
                Export Laporan Kehadiran (PDF)
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-sm">{{ session('error') }}</div>
            @endif

            {{-- Form Check-In Cepat Kode Tiket --}}
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                <h3 class="font-semibold text-slate-800 text-sm mb-3">Verifikasi Cepat via Kode Tiket</h3>
                <form method="POST" action="{{ route('attendances.verify', $event) }}" class="flex flex-col sm:flex-row gap-3">
                    @csrf
                    <input type="text" name="kode_tiket" placeholder="Masukkan kode tiket (contoh: SEM-2026-0002)" required class="flex-1 rounded-lg border-slate-300 font-mono text-sm">
                    <button type="submit" class="px-5 py-2.5 bg-emerald-600 text-white text-sm font-semibold rounded-lg hover:bg-emerald-700">
                        Check-In &amp; Terbitkan Sertifikat
                    </button>
                </form>
            </div>

            {{-- Daftar Peserta Terdaftar --}}
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <h3 class="font-semibold text-slate-800">Daftar Peserta Terdaftar ({{ $registrations->count() }})</h3>
                    <form method="GET" class="flex gap-2">
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Filter nama / kode tiket..." class="text-sm rounded-lg border-slate-300">
                        <button type="submit" class="px-3 py-1.5 bg-slate-100 text-slate-700 text-sm rounded-lg hover:bg-slate-200">Filter</button>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-50 text-slate-600 border-b">
                            <tr>
                                <th class="py-3 px-4">Kode Tiket</th>
                                <th class="py-3 px-4">Nama Peserta</th>
                                <th class="py-3 px-4">Instansi</th>
                                <th class="py-3 px-4">Status Kehadiran</th>
                                <th class="py-3 px-4">No. Sertifikat</th>
                                <th class="py-3 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse ($registrations as $reg)
                                <tr>
                                    <td class="py-3 px-4 font-mono font-semibold text-indigo-700">{{ $reg->kode_tiket }}</td>
                                    <td class="py-3 px-4 font-medium text-slate-900">{{ $reg->user->name }}</td>
                                    <td class="py-3 px-4 text-slate-600">{{ $reg->user->instansi ?? '-' }}</td>
                                    <td class="py-3 px-4">
                                        @if ($reg->attendance)
                                            <span class="px-2.5 py-0.5 text-xs font-semibold bg-emerald-50 text-emerald-700 rounded-full">
                                                Hadir ({{ $reg->attendance->waktu_hadir->format('H:i') }})
                                            </span>
                                        @else
                                            <span class="px-2.5 py-0.5 text-xs font-semibold bg-amber-50 text-amber-700 rounded-full">Belum Hadir</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 font-mono text-xs text-slate-600">{{ $reg->attendance->nomor_sertifikat ?? '-' }}</td>
                                    <td class="py-3 px-4 text-right">
                                        @if (! $reg->attendance)
                                            <form method="POST" action="{{ route('attendances.verify', $event) }}">
                                                @csrf
                                                <input type="hidden" name="kode_tiket" value="{{ $reg->kode_tiket }}">
                                                <button type="submit" class="px-3 py-1 bg-emerald-600 text-white text-xs font-semibold rounded-md hover:bg-emerald-700">
                                                    Verifikasi Hadir
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-xs text-slate-400">Selesai</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="py-6 text-center text-slate-500">Belum ada peserta terdaftar.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>