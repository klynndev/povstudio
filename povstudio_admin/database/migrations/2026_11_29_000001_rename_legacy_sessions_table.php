<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('kiosk_sessions')) {
            return;
        }

        if (Schema::hasTable('sessions') && Schema::hasColumn('sessions', 'session_code')) {
            Schema::rename('sessions', 'kiosk_sessions');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('kiosk_sessions') && ! Schema::hasTable('sessions')) {
            Schema::rename('kiosk_sessions', 'sessions');
        }
    }
};
