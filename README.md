# SIM-SEMINAR — Sistem Informasi Pendaftaran Seminar & Webinar

Aplikasi web berbasis Laravel untuk mengelola publikasi acara seminar/webinar, pendaftaran peserta dengan validasi kuota otomatis, verifikasi presensi hari-H, serta penerbitan E-Sertifikat dan laporan kehadiran dalam format PDF.

## Teknologi yang Digunakan

- **Backend:** PHP 8.3, Laravel Framework
- **Frontend:** Blade Templating, Tailwind CSS, Alpine.js, Vite
- **Database:** MySQL / MariaDB
- **Library Tambahan:** Laravel Breeze (Autentikasi), Barryvdh Laravel DomPDF (Cetak E-Sertifikat & Laporan PDF)

## Langkah Instalasi Lokal

1. Clone repositori ini:

    git clone https://github.com/Deris01/sim-seminar.git
    cd sim-seminar

2. Install dependensi PHP dan Node.js:

    composer install
    npm install && npm run build

3. Salin file konfigurasi environment dan sesuaikan kredensial database MySQL (`DB_DATABASE=sim_seminar`):

    cp .env.example .env
    php artisan key:generate

4. Jalankan migrasi tabel, seeder data awal, dan tautan penyimpanan publik:

    php artisan migrate --seed
    php artisan storage:link

5. Jalankan server pengembangan lokal:

    php artisan serve

## Akun Login Contoh (Hasil Seeder)

| Role        | Email                  | Password   | Hak Akses Utama                                                     |
| :---------- | :--------------------- | :--------- | :------------------------------------------------------------------ |
| **Admin**   | `admin@seminar.test`   | `password` | Pantau statistik sistem, kelola semua acara, ubah role pengguna     |
| **Panitia** | `panitia@seminar.test` | `password` | CRUD acara seminar, verifikasi presensi peserta, cetak laporan PDF  |
| **Peserta** | `peserta@seminar.test` | `password` | Lihat katalog seminar, daftar acara, unduh tiket & E-Sertifikat PDF |
