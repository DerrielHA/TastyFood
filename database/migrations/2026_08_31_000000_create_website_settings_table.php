<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('website_settings', function (Blueprint $table) {
            $table->id();
            $table->string('judul_website')->default('Tasty Food');
            $table->string('menu_home')->default('HOME');
            $table->string('menu_tentang')->default('TENTANG');
            $table->string('menu_berita')->default('BERITA');
            $table->string('menu_galeri')->default('GALERI');
            $table->string('menu_kontak')->default('KONTAK');
            $table->string('judul_footer')->default('Tasty Food');
            $table->text('deskripsi_footer')->nullable();
            $table->string('judul_link_footer')->default('Useful Links');
            $table->string('judul_privacy')->default('Privacy');
            $table->string('privacy_1')->default('Acceptable Use Policy');
            $table->string('privacy_2')->default('Terms of Service');
            $table->string('privacy_3')->default('Privacy Policy');
            $table->string('copyright')->default('Copyright © 2026 Tasty Food. All rights reserved.');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('website_settings');
    }
};
