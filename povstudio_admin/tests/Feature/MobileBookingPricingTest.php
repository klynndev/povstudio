<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MobileBookingPricingTest extends TestCase
{
    use RefreshDatabase;

    public function test_portrait_signature_charges_5000_per_person_over_three(): void
    {
        $packageId = DB::table('photography_packages')->insertGetId([
            'name' => 'Portrait Signature',
            'slug' => 'portrait-signature',
            'description' => 'Sesi portrait',
            'price' => 15000,
            'duration_minutes' => 15,
            'photo_count' => 8,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $schedule1 = DB::table('booking_schedules')->insertGetId([
            'date' => now()->addDay()->toDateString(),
            'starts_at' => '10:00:00',
            'ends_at' => '10:15:00',
            'capacity' => 1,
            'is_closed' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $schedule2 = DB::table('booking_schedules')->insertGetId([
            'date' => now()->addDay()->toDateString(),
            'starts_at' => '10:15:00',
            'ends_at' => '10:30:00',
            'capacity' => 1,
            'is_closed' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->getJson('/api/v1/packages')
            ->assertOk()
            ->assertJsonPath('data.0.max_included_people', 3)
            ->assertJsonPath('data.0.extra_person_fee', 5000);

        $this->postJson('/api/v1/guest/bookings', [
            'package_id' => $packageId,
            'schedule_id' => $schedule1,
            'people_count' => 3,
        ])->assertCreated()->assertJsonPath('data.price_snapshot', 15000);

        $this->postJson('/api/v1/guest/bookings', [
            'package_id' => $packageId,
            'schedule_id' => $schedule2,
            'people_count' => 5,
        ])->assertCreated()->assertJsonPath('data.price_snapshot', 25000);
    }

    public function test_family_heritage_charges_5000_per_person_over_six(): void
    {
        $packageId = DB::table('photography_packages')->insertGetId([
            'name' => 'Family Heritage',
            'slug' => 'family-heritage',
            'description' => 'Potret keluarga',
            'price' => 15000,
            'duration_minutes' => 15,
            'photo_count' => 20,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $schedule1 = DB::table('booking_schedules')->insertGetId([
            'date' => now()->addDay()->toDateString(),
            'starts_at' => '11:00:00',
            'ends_at' => '11:15:00',
            'capacity' => 1,
            'is_closed' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $schedule2 = DB::table('booking_schedules')->insertGetId([
            'date' => now()->addDay()->toDateString(),
            'starts_at' => '11:15:00',
            'ends_at' => '11:30:00',
            'capacity' => 1,
            'is_closed' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->postJson('/api/v1/guest/bookings', [
            'package_id' => $packageId,
            'schedule_id' => $schedule1,
            'people_count' => 6,
        ])->assertCreated()->assertJsonPath('data.price_snapshot', 15000);

        $this->postJson('/api/v1/guest/bookings', [
            'package_id' => $packageId,
            'schedule_id' => $schedule2,
            'people_count' => 8,
        ])->assertCreated()->assertJsonPath('data.price_snapshot', 25000);
    }
}
