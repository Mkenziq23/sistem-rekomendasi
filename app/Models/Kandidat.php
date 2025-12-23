<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kandidat extends Model
{
    use HasFactory;

    protected $table = 'kandidats';

    protected $fillable = [
        'nama',
        'keahlian',
        'pendidikan',
        'pengalaman',
        'lokasi'
    ];

    protected $casts = [
        'keahlian' => 'array'
    ];
}
