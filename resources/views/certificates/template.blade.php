<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        @page { margin: 24px; }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            margin: 0;
            padding: 0;
            color: #1e293b;
        }
        .outer-frame {
            border: 8px solid #1e3a8a;
            padding: 8px;
            height: 675px;
        }
        .inner-frame {
            border: 2px solid #d97706;
            padding: 36px 48px;
            height: 599px;
            text-align: center;
            background-color: #f8fafc;
        }
        .badge {
            font-size: 12px;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: #d97706;
            font-weight: bold;
            margin-bottom: 8px;
        }
        .title {
            font-size: 38px;
            font-weight: bold;
            color: #1e3a8a;
            letter-spacing: 4px;
            margin: 6px 0;
        }
        .cert-number {
            font-size: 12px;
            color: #64748b;
            margin-bottom: 28px;
        }
        .subtitle {
            font-size: 14px;
            color: #475569;
            margin-bottom: 10px;
        }
        .recipient {
            font-size: 30px;
            font-weight: bold;
            color: #0f172a;
            border-bottom: 2px solid #cbd5e1;
            display: inline-block;
            padding: 4px 36px 8px;
            margin-bottom: 18px;
        }
        .event-desc {
            font-size: 14px;
            line-height: 1.6;
            color: #334155;
            max-width: 760px;
            margin: 0 auto 36px;
        }
        .event-title {
            font-size: 18px;
            font-weight: bold;
            color: #1e3a8a;
        }
        .footer-table {
            width: 100%;
            margin-top: 24px;
            border-collapse: collapse;
        }
        .footer-table td {
            width: 33.33%;
            text-align: center;
            vertical-align: bottom;
            font-size: 12px;
            color: #334155;
        }
        .sign-line {
            width: 190px;
            border-top: 1px solid #1e293b;
            margin: 56px auto 6px;
            font-weight: bold;
            padding-top: 4px;
        }
    </style>
</head>
<body>
    <div class="outer-frame">
        <div class="inner-frame">
            <div class="badge">Universitas Pamulang &bull; Himpunan Mahasiswa Teknik Informatika</div>
            <div class="title">SERTIFIKAT PENGHARGAAN</div>
            <div class="cert-number">Nomor: {{ $attendance->nomor_sertifikat }}</div>

            <div class="subtitle">Diberikan dengan bangga kepada:</div>
            <div class="recipient">{{ $user->name }}</div>

            <div class="event-desc">
                Atas partisipasi aktif sebagai <strong>PESERTA</strong> dalam kegiatan:<br>
                <span class="event-title">"{{ $event->judul }}"</span><br>
                yang diselenggarakan secara <strong>{{ strtoupper($event->tipe) }}</strong> pada tanggal
                {{ $event->tanggal_mulai->translatedFormat('d F Y') }}
                bersama narasumber <strong>{{ rtrim($event->pembicara, '.') }}</strong>.
            </div>

            <table class="footer-table">
                <tr>
                    <td>
                        <div class="sign-line">{{ $event->pembicara }}</div>
                        Narasumber
                    </td>
                    <td>
                        <div style="font-size: 11px; color: #64748b;">
                            Kode Tiket: <strong>{{ $registration->kode_tiket }}</strong><br>
                            Terverifikasi: {{ $attendance->waktu_hadir->format('d/m/Y H:i') }} WIB
                        </div>
                    </td>
                    <td>
                        <div class="sign-line">{{ $event->creator->name }}</div>
                        Ketua Panitia Pelaksana
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>