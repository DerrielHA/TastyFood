<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Galeri;
use App\Models\PesanKontak;
use App\Models\Tentang;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalTentang = Tentang::count();
        $totalBerita = Berita::count();
        $totalGaleri = Galeri::count();
        $totalPesan = PesanKontak::count();
        $totalUser = User::count();
        $recentMessages = PesanKontak::latest('id')->limit(5)->get();
        $recentNews = Berita::orderByDesc('created_at')->orderByDesc('id')->limit(5)->get();

        return view('admin.dashboard.index', compact(
            'totalTentang',
            'totalBerita',
            'totalGaleri',
            'totalPesan',
            'totalUser', 'recentMessages', 'recentNews'
        ));
    }
}
