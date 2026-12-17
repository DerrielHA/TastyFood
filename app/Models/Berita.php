<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
   protected $fillable = [
    'judul',
    'status',
    'isi',
    'thumbnail',
    'slug',
];
}
