<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Galeri;

class PublikasiController extends Controller
{
    public function index()
    {
        $tab = request('tab', 'berita');

        // Hanya query data tab yang sedang dibuka.
        if ($tab === 'galeri') {
            $berita = collect();
            $galeri = Galeri::select('id', 'judul', 'deskripsi', 'gambar', 'tanggal_kegiatan')
                ->where('status', 'published')
                ->where(function ($query) {
                    $query->whereNull('tanggal_kegiatan')
                        ->orWhereDate('tanggal_kegiatan', '<=', now()->toDateString());
                })
                ->orderByDesc('tanggal_kegiatan')
                ->paginate(9, ['*'], 'galeri_page');
        } else {
            $berita = Berita::select('id', 'judul', 'slug', 'ringkasan', 'gambar', 'tanggal_publikasi')
                ->where('status', 'published')
                ->where(function ($query) {
                    $query->whereNull('tanggal_publikasi')
                        ->orWhereDate('tanggal_publikasi', '<=', now()->toDateString());
                })
                ->orderByDesc('tanggal_publikasi')
                ->paginate(6, ['*'], 'berita_page');
            $galeri = collect();
        }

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
