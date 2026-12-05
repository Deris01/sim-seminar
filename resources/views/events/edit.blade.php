<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">Edit Acara: {{ $event->judul }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-sm">
                @if ($errors->any())
                    <div class="mb-4 p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-xl text-sm">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('events.update', $event) }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf @method('PUT')
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Judul Acara</label>
                        <input type="text" name="judul" value="{{ old('judul', $event->judul) }}" required class="mt-1 w-full rounded-lg border-slate-300">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Narasumber / Pembicara</label>
                            <input type="text" name="pembicara" value="{{ old('pembicara', $event->pembicara) }}" required class="mt-1 w-full rounded-lg border-slate-300">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Tipe Pelaksanaan</label>
                            <select name="tipe" class="mt-1 w-full rounded-lg border-slate-300">
                                <option value="offline" @selected(old('tipe', $event->tipe) === 'offline')>Offline (Tatap Muka)</option>
                                <option value="online" @selected(old('tipe', $event->tipe) === 'online')>Online (Webinar)</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700">Lokasi Ruangan atau Link Meeting</label>
                        <input type="text" name="lokasi_atau_link" value="{{ old('lokasi_atau_link', $event->lokasi_atau_link) }}" required class="mt-1 w-full rounded-lg border-slate-300">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Waktu Mulai</label>
                            <input type="datetime-local" name="tanggal_mulai" value="{{ old('tanggal_mulai', $event->tanggal_mulai->format('Y-m-d\TH:i')) }}" required class="mt-1 w-full rounded-lg border-slate-300">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Waktu Selesai</label>
                            <input type="datetime-local" name="tanggal_selesai" value="{{ old('tanggal_selesai', $event->tanggal_selesai->format('Y-m-d\TH:i')) }}" required class="mt-1 w-full rounded-lg border-slate-300">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Kuota Peserta</label>
                            <input type="number" name="kuota" min="1" value="{{ old('kuota', $event->kuota) }}" required class="mt-1 w-full rounded-lg border-slate-300">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Status Publikasi</label>
                            <select name="status" class="mt-1 w-full rounded-lg border-slate-300">
                                <option value="published" @selected(old('status', $event->status) === 'published')>Published</option>
                                <option value="draft" @selected(old('status', $event->status) === 'draft')>Draft</option>
                                <option value="selesai" @selected(old('status', $event->status) === 'selesai')>Selesai</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700">Deskripsi Acara</label>
                        <textarea name="deskripsi" rows="4" required class="mt-1 w-full rounded-lg border-slate-300">{{ old('deskripsi', $event->deskripsi) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700">Ganti Banner Poster (Opsional)</label>
                        <input type="file" name="banner" accept="image/*" class="mt-1 block w-full text-sm text-slate-500">
                    </div>

                    <div class="pt-4 flex justify-end gap-3">
                        <a href="{{ route('events.index') }}" class="px-4 py-2 border border-slate-300 rounded-lg text-sm font-medium text-slate-700">Batal</a>
                        <button type="submit" class="px-5 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700">Perbarui Acara</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>