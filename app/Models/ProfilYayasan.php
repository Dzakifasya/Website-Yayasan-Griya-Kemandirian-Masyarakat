<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilYayasan extends Model
{
    protected $table = 'profil_yayasan';

    protected $fillable = [
        'nama_yayasan',
        'deskripsi',
        'sejarah',
        'visi',
        'misi',
        'foto',
    ];
}
