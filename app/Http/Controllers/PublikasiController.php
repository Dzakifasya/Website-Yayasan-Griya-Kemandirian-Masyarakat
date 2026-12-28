<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Galeri;

class PublikasiController extends Controller
{
    public function index()
    {
        $berita = Berita::where('status', 'published')
            ->where(function ($query) {
                $query->whereNull('tanggal_publikasi')
                    ->orWhereDate('tanggal_publikasi', '<=', now()->toDateString());
            })
            ->orderByDesc('tanggal_publikasi')
            ->paginate(6, ['*'], 'berita_page');

        $galeri = Galeri::where('status', 'published')
            ->where(function ($query) {
                $query->whereNull('tanggal_kegiatan')
                    ->orWhereDate('tanggal_kegiatan', '<=', now()->toDateString());
            })
            ->orderByDesc('tanggal_kegiatan')
            ->paginate(9, ['*'], 'galeri_page');

        return view('publikasi.index', compact(
            'berita',
            'galeri'
        ));
    }

    public function showBerita(string $slug)
    {
        $berita = Berita::where('status', 'published')
            ->whereDate('tanggal_publikasi', '<=', now()->toDateString())
            ->where('slug', $slug)
            ->firstOrFail();

        return view('publikasi.berita-detail', compact('berita'));
    }
}
