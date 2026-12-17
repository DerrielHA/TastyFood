<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Tentang;

class HomeController extends Controller
{
    public function index()
    {
        $profil = Tentang::where('section', 'profil')->latest()->first();
        $latestNews = Berita::orderByDesc('created_at')->orderByDesc('id')->limit(5)->get();
        $beritaBesar = $latestNews->first();
        $beritaKecil = $latestNews->skip(1);
        $galeri = Galeri::latest()->take(8)->get();

        return view('User.home', compact('profil', 'beritaBesar', 'beritaKecil', 'galeri'));
    }
}
