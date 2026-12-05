<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">Tiket Seminar &amp; E-Sertifikat Saya</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-sm">{{ session('error') }}</div>
            @endif

            @forelse ($registrations as $reg)
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-0.5 text-xs font-mono font-bold bg-indigo-50 text-indigo-700 rounded">{{ $reg->kode_tiket }}</span>
                            @if ($reg->attendance)
                                <span class="px-2.5 py-0.5 text-xs font-semibold bg-emerald-50 text-emerald-700 rounded-full">Hadir &bull; Sertifikat Tersedia</span>
                            @else
                                <span class="px-2.5 py-0.5 text-xs font-semibold bg-slate-100 text-slate-700 rounded-full">{{ ucfirst($reg->status_pendaftaran) }}</span>
                            @endif
                        </div>
                        <h3 class="font-bold text-lg text-slate-900">{{ $reg->event->judul }}</h3>
                        <p class="text-xs text-slate-500">{{ $reg->event->tanggal_mulai->format('d M Y, H:i') }} WIB &bull; {{ $reg->event->lokasi_atau_link }}</p>
                    </div>

                    <div class="flex items-center gap-2">
                        @if ($reg->attendance && $reg->attendance->status_kehadiran === 'hadir')
                            <a href="{{ route('certificates.download', $reg) }}" class="px-4 py-2 bg-emerald-600 text-white text-xs font-semibold rounded-lg hover:bg-emerald-700">
                                Unduh E-Sertifikat PDF
                            </a>
                        @elseif ($reg->status_pendaftaran === 'terdaftar')
                            <form method="POST" action="{{ route('registrations.cancel', $reg) }}" onsubmit="return confirm('Batalkan pendaftaran ini?')">
                                @csrf @method('PATCH')
                                <button type="submit" class="px-3 py-2 border border-rose-300 text-rose-600 text-xs font-semibold rounded-lg hover:bg-rose-50">
                                    Batalkan
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="bg-white p-8 rounded-xl border border-slate-200 text-center text-slate-500 text-sm">
                    Belum ada tiket terdaftar.
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>