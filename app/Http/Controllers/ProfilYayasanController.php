<?php

namespace App\Http\Controllers;

use App\Models\ProfilYayasan;

class ProfilYayasanController extends Controller
{
    public function index()
    {
        $profil = ProfilYayasan::first();

        return view('profil.index', compact('profil'));
    }
}
