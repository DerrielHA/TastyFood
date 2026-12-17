<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebsiteSetting extends Model
{
    protected $fillable = [
        'judul_website',
        'judul_footer',
        'deskripsi_footer',
        'copyright',
    ];
}
