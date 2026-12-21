<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InformasiKontak extends Model
{
    protected $table = 'informasi_kontak';

    protected $fillable = [
        'nomor_telepon',
        'whatsapp',
        'email',
        'alamat',
        'media_sosial',
        'link_google_maps',
    ];

    protected $casts = [
        'media_sosial' => 'array',
    ];
}
