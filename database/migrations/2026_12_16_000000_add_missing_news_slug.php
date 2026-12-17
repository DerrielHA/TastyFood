<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('beritas', 'slug')) {
            Schema::table('beritas', fn (Blueprint $table) => $table->string('slug')->nullable());
        }

        $used = [];
        foreach (DB::table('beritas')->orderBy('id')->get(['id', 'judul', 'slug']) as $row) {
            $base = $row->slug ?: (Str::slug($row->judul ?: 'berita') ?: 'berita');
            $base = Str::limit($base, 240, '');
            $slug = $base;
            $suffix = 2;
            while (isset($used[$slug])) $slug = $base.'-'.$suffix++;
            $used[$slug] = true;
            if ($row->slug !== $slug) DB::table('beritas')->where('id', $row->id)->update(['slug' => $slug]);
        }
    }

    public function down(): void
    {
        // Preserve article URLs and existing records during rollback.
    }
};
