<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\MataPelajaran;
use App\Models\Materi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'muhammadibrahim13k@gmail.com'],
            [
                'name' => 'Muhammad Ibrahim',
                'password' => Hash::make('gacikgilo891'),
            ]
        );

        $teori = Kategori::firstOrCreate(['nama_kategori' => 'Teori']);
        $praktikum = Kategori::firstOrCreate(['nama_kategori' => 'Praktikum']);
        $tugas = Kategori::firstOrCreate(['nama_kategori' => 'Tugas']);

        $mapel1 = MataPelajaran::firstOrCreate(
            ['kode_mapel' => 'PTIK501'],
            [
                'nama_mapel' => 'Bahasa Pemrograman III (PHP/MySQL)',
                'dosen_pengajar' => 'Ahmad Zaki, M.Kom',
            ]
        );

        $mapel2 = MataPelajaran::firstOrCreate(
            ['kode_mapel' => 'PTIK502'],
            [
                'nama_mapel' => 'Basis Data & Pengembangan Web',
                'dosen_pengajar' => 'Ahmad Zaki, M.Kom',
            ]
        );

        $daftarMateri = [
            [
                'mata_pelajaran_id' => $mapel1->id,
                'kategori_id' => $teori->id,
                'judul' => 'Pengenalan Arsitektur MVC & Routing Laravel',
                'deskripsi' => 'Materi konsep Model, View, Controller, serta pengaturan rute dan middleware.',
                'filename' => 'materi/mvc-routing-laravel.pdf',
                'content' => "%PDF-1.4\n1 0 obj << /Type /Catalog >> endobj\n%%EOF\nModul Teori: MVC & Routing Laravel",
            ],
            [
                'mata_pelajaran_id' => $mapel1->id,
                'kategori_id' => $praktikum->id,
                'judul' => 'Modul Praktikum CRUD, Upload File & DomPDF',
                'deskripsi' => 'Panduan praktik membuat CRUD, validasi upload dokumen, dan cetak laporan PDF.',
                'filename' => 'materi/modul-crud-dompdf.pdf',
                'content' => "%PDF-1.4\n1 0 obj << /Type /Catalog >> endobj\n%%EOF\nModul Praktikum: CRUD & DomPDF",
            ],
            [
                'mata_pelajaran_id' => $mapel2->id,
                'kategori_id' => $teori->id,
                'judul' => 'Relasi Tabel Database & Migration MySQL',
                'deskripsi' => 'Pembahasan foreign key, relasi one-to-many, dan seeder data awal.',
                'filename' => 'materi/relasi-database-mysql.pdf',
                'content' => "%PDF-1.4\n1 0 obj << /Type /Catalog >> endobj\n%%EOF\nModul Teori: Relasi Database MySQL",
            ],
            [
                'mata_pelajaran_id' => $mapel2->id,
                'kategori_id' => $tugas->id,
                'judul' => 'Panduan Proyek UAS Sistem E-Materi',
                'deskripsi' => 'Ketentuan fitur minimal, upload GitHub, hosting online, dan poster satu lembar.',
                'filename' => 'materi/panduan-uas-emateri.pdf',
                'content' => "%PDF-1.4\n1 0 obj << /Type /Catalog >> endobj\n%%EOF\nPanduan Proyek UAS E-Materi",
            ],
        ];

        foreach ($daftarMateri as $item) {
            Storage::disk('public')->put($item['filename'], $item['content']);

            Materi::firstOrCreate(
                ['judul' => $item['judul']],
                [
                    'mata_pelajaran_id' => $item['mata_pelajaran_id'],
                    'kategori_id' => $item['kategori_id'],
                    'user_id' => $user->id,
                    'deskripsi' => $item['deskripsi'],
                    'file_materi' => $item['filename'],
                ]
            );
        }
    }
}