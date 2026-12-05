<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">Kelola Pengguna &amp; Hak Akses Role</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-sm">{{ session('error') }}</div>
            @endif

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-600 border-b">
                        <tr>
                            <th class="py-3 px-4">Nama</th>
                            <th class="py-3 px-4">Email</th>
                            <th class="py-3 px-4">Instansi</th>
                            <th class="py-3 px-4">Role Saat Ini</th>
                            <th class="py-3 px-4 text-right">Ubah Role</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach ($users as $u)
                            <tr>
                                <td class="py-3 px-4 font-medium text-slate-900">{{ $u->name }}</td>
                                <td class="py-3 px-4 text-slate-600">{{ $u->email }}</td>
                                <td class="py-3 px-4 text-slate-600">{{ $u->instansi ?? '-' }}</td>
                                <td class="py-3 px-4"><span class="px-2.5 py-0.5 text-xs font-semibold uppercase rounded-full bg-indigo-50 text-indigo-700">{{ $u->role }}</span></td>
                                <td class="py-3 px-4 text-right">
                                    <form method="POST" action="{{ route('admin.users.role', $u) }}" class="inline-flex items-center gap-2">
                                        @csrf @method('PATCH')
                                        <select name="role" class="text-xs rounded-lg border-slate-300">
                                            <option value="peserta" @selected($u->role === 'peserta')>Peserta</option>
                                            <option value="panitia" @selected($u->role === 'panitia')>Panitia</option>
                                            <option value="admin" @selected($u->role === 'admin')>Admin</option>
                                        </select>
                                        <button type="submit" class="px-3 py-1.5 bg-indigo-600 text-white text-xs font-semibold rounded-lg hover:bg-indigo-700">Simpan</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4">{{ $users->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>