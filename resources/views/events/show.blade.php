<x-app-layout>
    <x-slot name="header">
        <a href="{{ route('events.index') }}" class="text-sm text-indigo-600 hover:underline">&larr; Kembali ke Katalog</a>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-sm">{{ session('error') }}</div>
            @endif

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                @if ($event->banner)
                    <img src="{{ asset('storage/' . $event->banner) }}" alt="{{ $event->judul }}" class="w-full h-64 object-cover">
                @endif

                <div class="p-6 sm:p-8 space-y-6">
                    <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
                        <span class="px-3 py-1 rounded-full uppercase bg-indigo-50 text-indigo-700">{{ $event->tipe }}</span>
                        <span class="px-3 py-1 rounded-full uppercase bg-slate-100 text-slate-700">Status: {{ $event->status }}</span>
                        <span class="px-3 py-1 rounded-full bg-amber-50 text-amber-700">Sisa Kuota: {{ $event->sisa_kuota }} / {{ $event->kuota }}</span>
                    </div>

                    <div>
                        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">{{ $event->judul }}</h1>
                        <p class="mt-2 text-sm text-slate-600">Narasumber: <strong class="text-slate-900">{{ $event->pembicara }}</strong></p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 bg-slate-50 rounded-xl text-sm">
                        <div>
                            <span class="text-slate-500 block text-xs">Waktu Pelaksanaan</span>
                            <strong class="text-slate-800">{{ $event->tanggal_mulai->format('d M Y, H:i') }} - {{ $event->tanggal_selesai->format('H:i') }} WIB</strong>
                        </div>
                        <div>
                            <span class="text-slate-500 block text-xs">Lokasi / Tautan</span>
                            <strong class="text-slate-800">{{ $event->lokasi_atau_link }}</strong>
                        </div>
                    </div>

                    <div class="prose max-w-none text-slate-700 text-sm leading-relaxed whitespace-pre-line">{{ $event->deskripsi }}</div>

                    <div class="pt-4 border-t border-slate-200">
                        @if ($registration && $registration->status_pendaftaran === 'terdaftar')
                            <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                <div>
                                    <p class="text-sm font-semibold text-emerald-900">Anda Sudah Terdaftar!</p>
                                    <p class="text-xs text-emerald-700 mt-0.5">Kode Tiket Anda: <strong class="font-mono text-sm">{{ $registration->kode_tiket }}</strong> (Tunjukkan ke panitia saat presensi)</p>
                                </div>

                                @if ($registration->attendance && $registration->attendance->status_kehadiran === 'hadir')
                                    <a href="{{ route('certificates.download', $registration) }}" class="px-4 py-2.5 bg-emerald-600 text-white text-sm font-semibold rounded-lg hover:bg-emerald-700 text-center">
                                        Unduh E-Sertifikat PDF
                                    </a>
                                @else
                                    <span class="text-xs font-medium px-3 py-1.5 bg-white text-emerald-800 rounded-lg border border-emerald-200">
                                        Menunggu Verifikasi Presensi Hari-H
                                    </span>
                                @endif
                            </div>
                        @elseif ($event->status === 'published' && $event->sisa_kuota > 0)
                            <form method="POST" action="{{ route('events.register', $event) }}">
                                @csrf
                                <button type="submit" class="w-full sm:w-auto px-6 py-3 bg-indigo-600 text-white font-semibold text-sm rounded-xl hover:bg-indigo-700">
                                    Daftar Seminar Sekarang
                                </button>
                            </form>
                        @else
                            <div class="p-3 bg-slate-100 text-slate-600 text-sm rounded-xl font-medium">
                                Pendaftaran untuk acara ini sudah ditutup atau kuota penuh.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>