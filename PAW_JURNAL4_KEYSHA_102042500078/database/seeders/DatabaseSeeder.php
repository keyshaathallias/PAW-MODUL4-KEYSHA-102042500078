<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\MataKuliah;
use App\Models\Material;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Dosen Pengampu Default
        $dosen = User::updateOrCreate(
            ['email' => 'dosen@celoe.test'],
            [
                'name' => 'Dr. Ir. Budi Santoso, M.T.',
                'password' => Hash::make('dosen123'),
                'role' => 'dosen',
                'nomor_induk' => '198501012015041001',
            ]
        );

        // 2. Akun Mahasiswa Default
        $mahasiswa1 = User::updateOrCreate(
            ['email' => 'mahasiswa@celoe.test'],
            [
                'name' => 'Ahmad Pratama',
                'password' => Hash::make('mahasiswa123'),
                'role' => 'mahasiswa',
                'nomor_induk' => '1301210001',
            ]
        );

        // 3. Mata Kuliah Dasar (Modul 3)
        $course1 = MataKuliah::updateOrCreate(
            ['kode_mk' => 'IF301'],
            [
                'nama_mk' => 'Pengembangan Aplikasi Website',
                'deskripsi' => 'Mata kuliah yang membahas arsitektur aplikasi web modern menggunakan framework Laravel, MVC, Eloquent ORM, dan keamanan web.',
                'sks' => 4,
                'semester' => 'Ganjil 2026/2027',
                'dosen_id' => $dosen->id,
            ]
        );

        // 4. Daftarkan Mahasiswa ke Mata Kuliah Pertama (status approved)
        $course1->students()->syncWithoutDetaching([
            $mahasiswa1->id => ['status' => 'approved'],
        ]);

        // 5. Tambahkan Materi Contoh
        Material::updateOrCreate(
            ['course_id' => $course1->id, 'minggu_ke' => 1, 'urutan' => 1],
            [
                'judul' => 'Pengenalan Arsitektur MVC & Routing di Laravel 12',
                'konten' => 'Mempelajari alur HTTP Request, Route Middleware, Controller, dan pembuatan View menggunakan Blade Template.',
            ]
        );

        // TODO 8: Tambahkan minimal 2 mata kuliah lagi dengan semester berbeda, 1 mahasiswa tambahan, 2 tugas, dan contoh data submission
        // 6. Akun Mahasiswa Tambahan
        $mahasiswa2 = User::updateOrCreate(
            ['email'          => 'keysha@celoe.test'],
            [
                'name'        => 'Keysha Athallia',
                'password'    => Hash::make('password'),
                'role'        => 'mahasiswa',
                'nomor_induk' => '1301210002',
            ]
        );

        // 7. Mata Kuliah Tambahan dengan semester berbeda
        $course2 = MataKuliah::updateOrCreate(
            ['kode_mk'      => 'IF302'],
            [
                'nama_mk'   => 'Basis Data Lanjut',
                'deskripsi' => 'Membahas perancangan basis data, optimasi query, dan integrasi basis data pada aplikasi.',
                'sks'       => 3,
                'semester'  => 'Genap 2026/2027',
                'dosen_id'  => $dosen->id,
            ]
        );

        $course3 = MataKuliah::updateOrCreate(
            ['kode_mk'      => 'IF303'],
            [
                'nama_mk'   => 'Pemrograman Berbasis API',
                'deskripsi' => 'Mempelajari perancangan dan implementasi REST API untuk aplikasi web.',
                'sks'       => 3,
                'semester'  => 'Ganjil 2027/2028',
                'dosen_id'  => $dosen->id,
            ]
        );

        $course2->students()->syncWithoutDetaching([
            $mahasiswa1->id => ['status' => 'approved'],
            $mahasiswa2->id => ['status' => 'approved'],
        ]);
        $course3->students()->syncWithoutDetaching([
            $mahasiswa2->id => ['status' => 'approved'],
        ]);

        // 8. Tugas dan contoh pengumpulan jawaban
        $assignment1 = Assignment::updateOrCreate(
            ['course_id' => $course2->id, 'judul' => 'Perancangan Skema Basis Data'],
            [
                'deskripsi' => 'Rancang skema basis data relasional untuk aplikasi perpustakaan dan jelaskan normalisasinya.',
                'deadline'  => now()->addDays(7),
            ]
        );

        $assignment2 = Assignment::updateOrCreate(
            ['course_id' => $course3->id, 'judul' => 'Implementasi REST API'],
            [
                'deskripsi' => 'Buat rancangan endpoint REST API untuk pengelolaan data mata kuliah.',
                'deadline'  => now()->addDays(14),
            ]
        );

        Submission::updateOrCreate(
            ['assignment_id' => $assignment1->id, 'user_id' => $mahasiswa2->id],
            [
                'jawaban'       => 'Saya telah membuat skema tabel buku, anggota, dan peminjaman, lalu menerapkan normalisasi hingga bentuk normal ketiga.',
                'submitted_at'  => now(),
            ]
        );

        Submission::updateOrCreate(
            ['assignment_id' => $assignment2->id, 'user_id' => $mahasiswa2->id],
            [
                'jawaban'       => 'Endpoint yang dirancang meliputi GET /api/mata-kuliah, POST /api/mata-kuliah, dan PUT /api/mata-kuliah/{id}.',
                'submitted_at'  => now(),
            ]
        );
    }
}
