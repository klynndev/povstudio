<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('kiosk_sessions')->cascadeOnDelete();
            $table->unsignedTinyInteger('slot_index');
            $table->string('file_path');
            $table->boolean('is_selected')->default(true);
            $table->unsignedTinyInteger('attempt_number')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('photos');
    }
};
