<?php

use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\MateriController;
use App\Models\Kategori;
use App\Models\MataPelajaran;
use App\Models\Materi;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        $totalMapel = MataPelajaran::count();
        $totalMateri = Materi::count();
        $totalKategori = Kategori::count();
        $materiTerbaru = Materi::with(['mataPelajaran', 'kategori'])->latest()->take(3)->get();

        $statistikMapel = MataPelajaran::withCount('materis')->get();

        return view('dashboard', compact(
            'totalMapel',
            'totalMateri',
            'totalKategori',
            'materiTerbaru',
            'statistikMapel'
        ));
    })->name('dashboard');

    Route::get('/materi/export-pdf', [MateriController::class, 'exportPdf'])->name('materi.pdf');
    Route::resource('materi', MateriController::class);
    Route::resource('mapel', MataPelajaranController::class);

    // Rute menu tambahan di sidebar sesuai tampilan E-Materi
    Route::view('/tugas-kuis', 'fitur.tugas')->name('fitur.tugas');
    Route::view('/sertifikat', 'fitur.sertifikat')->name('fitur.sertifikat');
    Route::view('/jadwal', 'fitur.jadwal')->name('fitur.jadwal');
});

require __DIR__ . '/auth.php';