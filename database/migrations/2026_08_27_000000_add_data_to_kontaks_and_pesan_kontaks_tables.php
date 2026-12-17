<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kontaks', function (Blueprint $table) {
            $table->text('alamat')->after('id');
            $table->string('email')->after('alamat');
            $table->string('phone')->after('email');
            $table->text('maps')->after('phone');
        });

        Schema::table('pesan_kontaks', function (Blueprint $table) {
            $table->string('subject')->after('id');
            $table->string('nama')->after('subject');
            $table->string('email')->after('nama');
            $table->text('isi')->after('email');
        });
    }

    public function down(): void
    {
        Schema::table('pesan_kontaks', function (Blueprint $table) {
            $table->dropColumn(['subject', 'nama', 'email', 'isi']);
        });

        Schema::table('kontaks', function (Blueprint $table) {
            $table->dropColumn(['alamat', 'email', 'phone', 'maps']);
        });
    }
};
