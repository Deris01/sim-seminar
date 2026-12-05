<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #1e293b; }
        h2 { margin: 0 0 4px; color: #1e3a8a; }
        .meta { margin-bottom: 14px; font-size: 10px; color: #475569; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; }
        th { background-color: #1e3a8a; color: #ffffff; }
        .badge-hadir { color: #15803d; font-weight: bold; }
        .badge-belum { color: #b91c1c; }
    </style>
</head>
<body>
    <h2>Laporan Kehadiran Peserta Seminar</h2>
    <div class="meta">
        <strong>Judul Acara:</strong> {{ $event->judul }}<br>
        <strong>Pembicara:</strong> {{ $event->pembicara }} |
        <strong>Jadwal:</strong> {{ $event->tanggal_mulai->format('d M Y H:i') }} WIB<br>
        <strong>Total Terdaftar:</strong> {{ $registrations->count() }} / {{ $event->kuota }} |
        <strong>Total Hadir:</strong> {{ $registrations->filter(fn($r) => $r->attendance)->count() }}
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Tiket</th>
                <th>Nama Peserta</th>
                <th>Instansi</th>
                <th>Status Kehadiran</th>
                <th>Nomor Sertifikat</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($registrations as $i => $reg)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $reg->kode_tiket }}</td>
                    <td>{{ $reg->user->name }}</td>
                    <td>{{ $reg->user->instansi ?? '-' }}</td>
                    <td>
                        @if ($reg->attendance)
                            <span class="badge-hadir">Hadir ({{ $reg->attendance->waktu_hadir->format('H:i') }})</span>
                        @else
                            <span class="badge-belum">Belum Hadir</span>
                        @endif
                    </td>
                    <td>{{ $reg->attendance->nomor_sertifikat ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>