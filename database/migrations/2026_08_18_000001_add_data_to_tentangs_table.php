<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tentangs', function (Blueprint $table) {
            $table->string('section');
            $table->string('judul');
            $table->text('deskripsi');
            $table->string('gambar1');
            $table->string('gambar2')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('tentangs', function (Blueprint $table) {
            $table->dropColumn(['section', 'judul', 'deskripsi', 'gambar1', 'gambar2']);
        });
    }
};
