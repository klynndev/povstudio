<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('photography_packages')) {
            Schema::create('photography_packages', function (Blueprint $table): void {
                $table->id();
                $table->string('name', 120);
                $table->string('slug')->unique();
                $table->text('description');
                $table->unsignedInteger('price');
                $table->unsignedSmallInteger('duration_minutes')->default(15);
                $table->unsignedSmallInteger('photo_count')->default(0);
                $table->json('features')->nullable();
                $table->string('cover_path')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('booking_schedules')) {
            Schema::create('booking_schedules', function (Blueprint $table): void {
                $table->id();
                $table->date('date');
                $table->time('starts_at');
                $table->time('ends_at');
                $table->unsignedSmallInteger('capacity')->default(1);
                $table->boolean('is_closed')->default(false);
                $table->timestamps();
                $table->unique(['date', 'starts_at']);
            });
        }

        if (! Schema::hasTable('bookings')) {
            Schema::create('bookings', function (Blueprint $table): void {
                $table->id();
                $table->string('booking_code', 32)->unique();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->string('guest_name')->nullable();
                $table->string('guest_email')->nullable();
                $table->string('guest_phone', 32)->nullable();
                $table->foreignId('package_id')->constrained('photography_packages')->restrictOnDelete();
                $table->foreignId('schedule_id')->constrained('booking_schedules')->restrictOnDelete();
                $table->unsignedTinyInteger('people_count')->default(1);
                $table->unsignedInteger('price_snapshot');
                $table->string('status')->default('pending');
                $table->string('payment_status')->default('pending');
                $table->string('payment_method')->default('cash');
                $table->string('inspiration_photo_path')->nullable();
                $table->text('customer_note')->nullable();
                $table->text('admin_note')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('mobile_customer_tokens')) {
            Schema::create('mobile_customer_tokens', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->char('token_hash', 64)->unique();
                $table->timestamp('expires_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // Preserve these tables if they predate this migration in a shared studio database.
    }
};
