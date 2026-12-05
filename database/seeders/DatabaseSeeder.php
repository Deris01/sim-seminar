<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin Sistem',
            'email' => 'admin@seminar.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'instansi' => 'Universitas Pamulang',
            'no_hp' => '081200000001',
        ]);

        $panitia = User::create([
            'name' => 'Panitia Acara',
            'email' => 'panitia@seminar.test',
            'password' => Hash::make('password'),
            'role' => 'panitia',
            'instansi' => 'HIMA Teknik Informatika',
            'no_hp' => '081200000002',
        ]);

        $peserta1 = User::create([
            'name' => 'Derysa Maulana Putra Setya',
            'email' => 'peserta@seminar.test',
            'password' => Hash::make('password'),
            'role' => 'peserta',
            'instansi' => 'Universitas Pamulang',
            'no_hp' => '081200000003',
        ]);

        $peserta2 = User::create([
            'name' => 'Siti Rahmawati',
            'email' => 'siti@seminar.test',
            'password' => Hash::make('password'),
            'role' => 'peserta',
            'instansi' => 'Universitas Pamulang',
            'no_hp' => '081200000004',
        ]);

        $eventAktif = Event::create([
            'created_by' => $panitia->id,
            'judul' => 'Seminar Nasional AI & Computer Vision 2026',
            'slug' => Str::slug('Seminar Nasional AI & Computer Vision 2026'),
            'deskripsi' => 'Bedah arsitektur deteksi objek real-time dan implementasi machine learning di industri.',
            'pembicara' => 'Dr. Eng. Hendra Wijaya, M.Kom.',
            'lokasi_atau_link' => 'Auditorium Darsono Universitas Pamulang',
            'tipe' => 'offline',
            'tanggal_mulai' => now()->addDays(5)->setTime(9, 0),
            'tanggal_selesai' => now()->addDays(5)->setTime(13, 0),
            'kuota' => 100,
            'status' => 'published',
        ]);

        $eventSelesai = Event::create([
            'created_by' => $panitia->id,
            'judul' => 'Webinar Laravel Clean Architecture & Web Security',
            'slug' => Str::slug('Webinar Laravel Clean Architecture & Web Security'),
            'deskripsi' => 'Praktik terbaik mengamankan aplikasi web berbasis Laravel dari celah OWASP Top 10.',
            'pembicara' => 'Jaka Sutresna, S.Kom., M.Kom.',
            'lokasi_atau_link' => 'https://meet.google.com/contoh-link-webinar',
            'tipe' => 'online',
            'tanggal_mulai' => now()->subDays(2)->setTime(13, 0),
            'tanggal_selesai' => now()->subDays(2)->setTime(16, 0),
            'kuota' => 150,
            'status' => 'selesai',
        ]);

        // Peserta 1 sudah terdaftar & sudah diverifikasi hadir (siap cetak e-sertifikat)
        $regSelesai = Registration::create([
            'event_id' => $eventSelesai->id,
            'user_id' => $peserta1->id,
            'kode_tiket' => 'SEM-2026-0001',
            'status_pendaftaran' => 'terdaftar',
            'waktu_daftar' => now()->subDays(5),
        ]);

        Attendance::create([
            'registration_id' => $regSelesai->id,
            'verified_by' => $panitia->id,
            'waktu_hadir' => now()->subDays(2)->setTime(13, 10),
            'status_kehadiran' => 'hadir',
            'nomor_sertifikat' => 'CERT/SEM/2026/0001',
        ]);

        // Peserta 2 terdaftar pada acara mendatang (siap dites check-in oleh panitia)
        Registration::create([
            'event_id' => $eventAktif->id,
            'user_id' => $peserta2->id,
            'kode_tiket' => 'SEM-2026-0002',
            'status_pendaftaran' => 'terdaftar',
            'waktu_daftar' => now()->subHour(),
        ]);
    }
}