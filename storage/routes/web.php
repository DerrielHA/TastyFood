<?php

use App\Http\Controllers\AdminLoginController;
use App\Http\Controllers\AdminRegisterController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\PesanKontakController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TentangController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WebsiteSettingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/home', [HomeController::class, 'index']);
Route::get('/tentang', [TentangController::class, 'tentang'])->name('tentang');
Route::get('/berita', [BeritaController::class, 'berita'])->name('berita');
Route::get('/berita/{berita}', [BeritaController::class, 'detail'])->name('berita.detail');
Route::get('/galeri', [GaleriController::class, 'galeri'])->name('galeri');
Route::get('/kontak', [KontakController::class, 'kontak'])->name('kontak');
Route::post('/kontak/kirim', [ContactController::class, 'send'])->name('kontak.kirim');

Route::get('/admin/login', [AdminLoginController::class, 'index'])->name('admin.login');
Route::post('/admin/login', [AdminLoginController::class, 'login'])->name('admin.login.proses');
Route::get('/admin/register', [AdminRegisterController::class, 'index'])->name('admin.register');
Route::post('/admin/register', [AdminRegisterController::class, 'store'])->name('admin.register.proses');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::redirect('/', '/admin/dashboard')->name('home');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AdminLoginController::class, 'logout'])->name('logout');

    Route::get('/tentang', [TentangController::class, 'index'])->name('tentang.index');
    Route::put('/tentang', [TentangController::class, 'update'])->name('tentang.update');
    Route::resource('berita', BeritaController::class)
        ->parameters(['berita' => 'berita']);
    Route::resource('galeri', GaleriController::class);
    Route::get('/kontak', [KontakController::class, 'index'])->name('kontak.index');
    Route::put('/kontak', [KontakController::class, 'update'])->name('kontak.update');
    Route::resource('pesan', PesanKontakController::class)->only(['index', 'show', 'destroy']);
    Route::resource('users', UserController::class)->only(['index', 'edit', 'update', 'destroy']);
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/setting-website', [WebsiteSettingController::class, 'edit'])->name('setting-website.edit');
    Route::put('/setting-website', [WebsiteSettingController::class, 'update'])->name('setting-website.update');
});
