
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\ProfilYayasanController;
use App\Http\Controllers\PublikasiController;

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