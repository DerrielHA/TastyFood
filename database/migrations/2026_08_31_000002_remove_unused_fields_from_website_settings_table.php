<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('website_settings', function (Blueprint $table) {
            $table->dropColumn([
                'menu_home',
                'menu_tentang',
                'menu_berita',
                'menu_galeri',
                'menu_kontak',
                'judul_link_footer',
                'judul_privacy',
                'privacy_1',
                'privacy_2',
                'privacy_3',
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('website_settings', function (Blueprint $table) {
            $table->string('menu_home')->default('HOME');
            $table->string('menu_tentang')->default('TENTANG');
            $table->string('menu_berita')->default('BERITA');
            $table->string('menu_galeri')->default('GALERI');
            $table->string('menu_kontak')->default('KONTAK');
            $table->string('judul_link_footer')->default('Useful Links');
            $table->string('judul_privacy')->default('Privacy');
            $table->string('privacy_1')->default('Acceptable Use Policy');
            $table->string('privacy_2')->default('Terms of Service');
            $table->string('privacy_3')->default('Privacy Policy');
        });
    }
};
