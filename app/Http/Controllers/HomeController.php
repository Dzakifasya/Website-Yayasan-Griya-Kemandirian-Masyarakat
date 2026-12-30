<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\Galeri;

class HomeController extends Controller
{
    public function index()
    {
        // Beranda hanya menampilkan 3 program unggulan dan 6 galeri terbaru.
        $programs = Program::select('id', 'nama_program', 'slug', 'deskripsi', 'gambar', 'urutan')
            ->where('status', 'published')
            ->orderBy('urutan')
            ->take(3)
            ->get();

        $galeri = Galeri::select('id', 'judul', 'gambar', 'created_at')
            ->where('status', 'published')
            ->latest()
            ->take(6)
            ->get();

        return view('home', compact(
            'programs',
            'galeri'
        ));
    }
}
