<?php

namespace App\Http\Controllers;

use App\Models\ProfilYayasan;
use App\Models\Program;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\InformasiKemitraan;
use App\Models\InformasiKontak;
use App\Models\InformasiDonasi;

class HomeController extends Controller
{
    public function index()
    {
        $profil = ProfilYayasan::first();

        // Beranda hanya menampilkan 3 program unggulan.
        $programs = Program::where('status', 'published')
            ->orderBy('urutan')
            ->take(3)
            ->get();

        $berita = Berita::where('status', 'published')
            ->orderByDesc('tanggal_publikasi')
            ->take(3)
            ->get();

        $galeri = Galeri::where('status', 'published')
            ->latest()
            ->take(6)
            ->get();

        $kemitraan = InformasiKemitraan::where('status', 'published')
            ->get();

        $kontak = InformasiKontak::first();

        $donasi = InformasiDonasi::where('status', 'published')
            ->get();

        return view('home', compact(
            'profil',
            'programs',
            'berita',
            'galeri',
            'kemitraan',
            'kontak',
            'donasi'
        ));
    }
}
