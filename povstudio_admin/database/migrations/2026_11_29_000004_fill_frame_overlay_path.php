<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('frames')
            ->whereNull('overlay_path')
            ->whereNotNull('gambar')
            ->update(['overlay_path' => DB::raw('gambar')]);
    }

    public function down(): void
    {
        DB::table('frames')
            ->whereColumn('overlay_path', 'gambar')
            ->update(['overlay_path' => null]);
    }
};
