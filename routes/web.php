<?php

use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\MateriController;
use App\Models\Kategori;
use App\Models\MataPelajaran;
use App\Models\Materi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// Rute Login OAuth GitHub (harus bisa diakses sebelum login)
Route::get('/auth/github', function () {
    return Socialite::driver('github')->redirect();
})->name('auth.github');

Route::get('/auth/github/callback', function () {
    try {
        $githubUser = Socialite::driver('github')->user();

        if (! $githubUser->getEmail()) {
            return redirect()->route('login')->withErrors([
                'email' => 'Akun GitHub tidak menyediakan alamat email publik/terverifikasi.',
            ]);
        }

        $existingUser = User::where('email', $githubUser->getEmail())->first();

        $user = User::updateOrCreate(
            ['email' => $githubUser->getEmail()],
            [
                'name' => $githubUser->getName() ?: $githubUser->getNickname(),
                'role' => $existingUser?->role ?? 'siswa',
                'password' => bcrypt(str()->random(24)),
            ]
        );

        Auth::login($user, true);
        request()->session()->regenerate();

        $redirectRoute = $user->role === 'guru' ? route('materi.index') : route('dashboard');

        return redirect()->intended($redirectRoute);
    } catch (\Throwable $e) {
        return redirect()->route('login')->withErrors([
            'email' => 'Gagal login menggunakan GitHub. Silakan coba lagi.',
        ]);
    }
});

// Rute pengalihan otomatis setelah login standar
Route::get('/redirect-by-role', function (Request $request) {
    $role = $request->user()?->role;

    if ($role === 'guru') {
        return redirect()->route('materi.index');
    }

    if ($role === 'admin') {
        return redirect()->route('dashboard');
    }

    return redirect()->route('dashboard');
})->middleware(['auth'])->name('role.redirect');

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
    Route::get('/materi/{materi}/file', [MateriController::class, 'bukaFile'])->name('materi.file');
    Route::resource('materi', MateriController::class);
    Route::resource('mapel', MataPelajaranController::class);

    // Rute menu tambahan di sidebar sesuai tampilan E-Materi
    Route::view('/tugas-kuis', 'fitur.tugas')->name('fitur.tugas');
    Route::view('/sertifikat', 'fitur.sertifikat')->name('fitur.sertifikat');
    Route::view('/jadwal', 'fitur.jadwal')->name('fitur.jadwal');
});

require __DIR__ . '/auth.php';