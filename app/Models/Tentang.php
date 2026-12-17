<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tentang extends Model
{
    protected $fillable = [
        'section',
        'judul',
        'deskripsi',
        'gambar1',
        'gambar2',
    ];
}
