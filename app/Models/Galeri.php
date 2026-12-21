<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    protected $table = 'galeri';

    protected $fillable = [
        'judul',
        'deskripsi',
        'gambar',
        'tanggal_kegiatan',
        'status',
    ];

    protected $casts = [
        'tanggal_kegiatan' => 'date',
    ];
}
