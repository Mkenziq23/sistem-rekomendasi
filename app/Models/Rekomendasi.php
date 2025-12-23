<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rekomendasi extends Model
{
    protected $table = 'rekomendasi';

    protected $fillable = [
        'posisi',
        'keahlian_dibutuhkan',
        'pengalaman_minimal',
        'pendidikan_terakhir',
        'lokasi_kerja',
    ];

    protected $casts = [
        'keahlian_dibutuhkan' => 'array',
    ];
}
