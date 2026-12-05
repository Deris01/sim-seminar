<nav x-data="{ open: false }" class="bg-white border-b border-slate-200 sticky top-0 z-30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center gap-8">
                <a href="{{ route('events.index') }}" class="flex items-center gap-2 font-bold text-lg text-indigo-700 tracking-tight">
                    <span>SIM-SEMINAR</span>
                </a>

                <div class="hidden sm:flex sm:items-center sm:gap-6 text-sm font-medium">
                    <a href="{{ route('events.index') }}" class="{{ request()->routeIs('events.*') ? 'text-indigo-600 font-semibold' : 'text-slate-600 hover:text-slate-900' }}">
                        Katalog Acara
                    </a>

                    @auth
                        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'text-indigo-600 font-semibold' : 'text-slate-600 hover:text-slate-900' }}">
                            Dashboard
                        </a>

                        @if (auth()->user()->hasRole('peserta'))
                            <a href="{{ route('tickets.index') }}" class="{{ request()->routeIs('tickets.*') ? 'text-indigo-600 font-semibold' : 'text-slate-600 hover:text-slate-900' }}">
                                Tiket &amp; Sertifikat
                            </a>
                        @endif

                        @if (auth()->user()->hasRole('admin'))
                            <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'text-indigo-600 font-semibold' : 'text-slate-600 hover:text-slate-900' }}">
                                Kelola Pengguna
                            </a>
                        @endif
                    @endauth
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:gap-4">
                @auth
                    <span class="px-2.5 py-0.5 text-xs font-semibold uppercase rounded-full bg-indigo-50 text-indigo-700 border border-indigo-200">
                        {{ auth()->user()->role }}
                    </span>

                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center gap-1.5 px-3 py-2 text-sm font-medium text-slate-700 hover:text-slate-900 focus:outline-none">
                                <span>{{ Auth::user()->name }}</span>
                                <svg class="fill-current h-4 w-4" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">Profil Saya</x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                    Keluar
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">Masuk</a>
                    <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-semibold text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">Daftar Akun</a>
                @endauth
            </div>
        </div>
    </div>
</nav>