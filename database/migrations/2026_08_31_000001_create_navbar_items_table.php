<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('navbar_items', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('url');
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();
        });

        $now = now();
        DB::table('navbar_items')->insert([
            ['nama' => 'HOME', 'url' => '/home', 'urutan' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'TENTANG', 'url' => '/tentang', 'urutan' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'BERITA', 'url' => '/berita', 'urutan' => 3, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'GALERI', 'url' => '/galeri', 'urutan' => 4, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'KONTAK', 'url' => '/kontak', 'urutan' => 5, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('navbar_items');
    }
};
