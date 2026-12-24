
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\ProfilYayasanController;
use App\Http\Controllers\PublikasiController;
use App\Http\Controllers\Auth\PengelolaLoginController;
use App\Http\Controllers\PengelolaKontenController;

/*
|--------------------------------------------------------------------------
| Halaman Pengunjung Yayasan GKM
|--------------------------------------------------------------------------
*/

// Beranda
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// Profil Yayasan
Route::get('/profil', [ProfilYayasanController::class, 'index'])
    ->name('profil.index');

// Katalog Program
Route::get('/program', [ProgramController::class, 'index'])
    ->name('program.index');

// Detail Program
Route::get('/program/{slug}', [ProgramController::class, 'show'])
    ->name('program.show');

// Publikasi GKM
Route::get('/publikasi', [PublikasiController::class, 'index'])
    ->name('publikasi.index');

// Kemitraan
Route::get('/kemitraan', function () {
    return view('kemitraan.index');
})->name('kemitraan.index');

// Formulir Pengajuan Kerja Sama
Route::get('/kemitraan/ajukan', function () {
    return view('kemitraan.ajukan');
})->name('kemitraan.ajukan');

// Halaman Kontak
Route::get('/kontak', function () {
    return view('kontak.index');
})->name('kontak.index');

// Detail Berita
Route::get('/publikasi/berita/{slug}', [PublikasiController::class, 'showBerita'])
    ->name('publikasi.berita.show');



// ==========================================
// LOGIN DAN DASHBOARD PENGELOLA
// ==========================================

Route::get('/pengelola/login', [PengelolaLoginController::class, 'showLogin'])
    ->name('pengelola.login');

Route::post('/pengelola/login', [PengelolaLoginController::class, 'login'])
    ->name('pengelola.login.process');

Route::middleware('auth')->prefix('pengelola')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('pengelola.dashboard');
    })->name('pengelola.dashboard');

    // Daftar konten
    Route::get('/konten', [PengelolaKontenController::class, 'index'])
        ->name('pengelola.konten.index');

    // Form tambah konten
    Route::get('/konten/tambah', [PengelolaKontenController::class, 'create'])
        ->name('pengelola.konten.create');

    // Simpan konten baru
    Route::post('/konten', [PengelolaKontenController::class, 'store'])
        ->name('pengelola.konten.store');

    // Form edit konten
    Route::get('/konten/{jenis}/{id}/edit', [PengelolaKontenController::class, 'edit'])
        ->name('pengelola.konten.edit');

    // Simpan perubahan
    Route::put('/konten/{jenis}/{id}', [PengelolaKontenController::class, 'update'])
        ->name('pengelola.konten.update');

    // Hapus konten
    Route::delete('/konten/{jenis}/{id}', [PengelolaKontenController::class, 'destroy'])
        ->name('pengelola.konten.destroy');

    // Logout
    Route::post('/logout', [PengelolaLoginController::class, 'logout'])
        ->name('pengelola.logout');

});
