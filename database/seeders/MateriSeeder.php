<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\MataPelajaran;
use App\Models\Materi;
use App\Models\User;
use Illuminate\Database\Seeder;

class MateriSeeder extends Seeder
{
    public function run(): void
    {
        $mapelId = MataPelajaran::value('id') ?? 1;
        $kategoriId = Kategori::value('id') ?? 1;
        $userId = User::value('id') ?? 1;

        $items = [
            [
                'judul' => 'Normalisasi Database & Relasi MySQL',
                'deskripsi' => 'Pembahasan konsep 1NF, 2NF, 3NF, primary key, foreign key, serta perancangan relasi antar tabel MySQL.',
                'file_materi' => 'materi/01-normalisasi-database-relasi-mysql-materi.md',
            ],
            [
                'judul' => 'Contoh Skrip SQL Normalisasi & Relasi',
                'deskripsi' => 'Contoh implementasi perintah DDL/DML MySQL untuk tabel berelasi dan pengujian query.',
                'file_materi' => 'materi/01-normalisasi-database-relasi-mysql-contoh.sql',
            ],
            [
                'judul' => 'Arsitektur MVC & Routing Laravel',
                'deskripsi' => 'Alur kerja Model, View, Controller, pendaftaran route di routes/web.php, dan pengiriman data ke Blade.',
                'file_materi' => 'materi/02-arsitektur-mvc-routing-laravel-materi.md',
            ],
            [
                'judul' => 'Praktikum CRUD, Upload File & DomPDF',
                'deskripsi' => 'Panduan membuat fitur tambah, ubah, hapus data, unggah berkas ke storage, serta ekspor dokumen PDF.',
                'file_materi' => 'materi/03-praktikum-crud-upload-file-dompdf-materi.md',
            ],
            [
                'judul' => 'Contoh Kode MahasiswaController (CRUD & PDF)',
                'deskripsi' => 'Referensi implementasi controller Laravel untuk operasi CRUD, validasi, dan pembuatan PDF.',
                'file_materi' => 'materi/03-praktikum-crud-upload-file-dompdf-MahasiswaController.php',
            ],
            [
                'judul' => 'Relasi Tabel & Migration MySQL',
                'deskripsi' => 'Pembuatan skema migrasi Laravel, foreignId/constrained, serta relasi Eloquent one-to-many dan many-to-many.',
                'file_materi' => 'materi/04-relasi-tabel-migration-mysql-materi.md',
            ],
        ];

        foreach ($items as $item) {
            Materi::updateOrCreate(
                ['judul' => $item['judul']],
                [
                    'mata_pelajaran_id' => $mapelId,
                    'kategori_id' => $kategoriId,
                    'user_id' => $userId,
                    'deskripsi' => $item['deskripsi'],
                    'file_materi' => $item['file_materi'],
                ]
            );
        }
    }
}