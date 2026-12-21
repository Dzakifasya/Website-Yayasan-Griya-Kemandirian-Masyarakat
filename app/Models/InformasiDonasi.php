<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InformasiDonasi extends Model
{
    protected $table = 'informasi_donasi';

    protected $fillable = [
        'judul',
        'deskripsi',
        'informasi_saluran_resmi',
        'status',
    ];
}
