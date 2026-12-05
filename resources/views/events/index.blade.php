<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight">Katalog Seminar &amp; Webinar</h2>
            <div class="flex items-center gap-3">
                <form method="GET" action="{{ route('events.index') }}" class="flex gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul atau pembicara..." class="text-sm rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                    <button type="submit" class="px-3 py-2 bg-slate-800 text-white text-sm rounded-lg hover:bg-slate-900">Cari</button>
                </form>
                @auth
                    @if (auth()->user()->hasRole('panitia', 'admin'))
                        <a href="{{ route('events.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700 whitespace-nowrap">
                            + Tambah Acara
                        </a>
                    @endif
                @endauth
            </div>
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

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($events as $event)
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col justify-between">
                        <div>
                            @if ($event->banner)
                                <img src="{{ asset('storage/' . $event->banner) }}" alt="{{ $event->judul }}" class="w-full h-44 object-cover">
                            @else
                                <div class="w-full h-44 bg-gradient-to-br from-indigo-600 to-slate-800 flex items-center justify-center p-6 text-white text-center font-bold">
                                    {{ $event->judul }}
                                </div>
                            @endif

                            <div class="p-5 space-y-2.5">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="px-2.5 py-0.5 rounded-full font-semibold uppercase {{ $event->tipe === 'online' ? 'bg-sky-50 text-sky-700' : 'bg-amber-50 text-amber-700' }}">
                                        {{ $event->tipe }}
                                    </span>
                                    <span class="text-slate-500 font-medium">
                                        Sisa Kuota: {{ max(0, $event->kuota - $event->terdaftar_count) }} / {{ $event->kuota }}
                                    </span>
                                </div>

                                <h3 class="font-bold text-lg text-slate-900 line-clamp-2">{{ $event->judul }}</h3>
                                <p class="text-xs text-slate-600">Narasumber: <strong>{{ $event->pembicara }}</strong></p>
                                <p class="text-xs text-slate-500">{{ $event->tanggal_mulai->format('d M Y, H:i') }} WIB</p>
                            </div>
                        </div>

                        <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-100 flex items-center justify-between gap-2">
                            <a href="{{ route('events.show', $event) }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                                Detail &amp; Daftar &rarr;
                            </a>

                            @auth
                                @if (auth()->user()->hasRole('admin') || (auth()->user()->hasRole('panitia') && $event->created_by === auth()->id()))
                                    <div class="flex items-center gap-2 text-xs">
                                        <a href="{{ route('attendances.index', $event) }}" class="px-2.5 py-1 bg-emerald-600 text-white rounded-md hover:bg-emerald-700">Presensi</a>
                                        <a href="{{ route('events.edit', $event) }}" class="px-2.5 py-1 bg-slate-200 text-slate-800 rounded-md hover:bg-slate-300">Edit</a>
                                        <form method="POST" action="{{ route('events.destroy', $event) }}" onsubmit="return confirm('Hapus acara ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 bg-rose-600 text-white rounded-md hover:bg-rose-700">Hapus</button>
                                        </form>
                                    </div>
                                @endif
                            @endauth
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 bg-white p-10 rounded-xl border border-slate-200 text-center text-slate-500">
                        Belum ada seminar yang tersedia.
                    </div>
                @endforelse
            </div>

            <div>{{ $events->links() }}</div>
        </div>
    </div>
</x-app-layout>