<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InformasiKemitraan extends Model
{
    protected $table = 'informasi_kemitraan';

    protected $fillable = [
        'judul',
        'deskripsi',
        'gambar',
        'status',
    ];
}
