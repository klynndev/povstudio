<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PhotographyPackageSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['Portrait Signature', 'Sesi portrait premium dengan arahan pose personal.', 15000, 15, 8, ['Makeup touch-up', '8 foto retouch']],
            ['Couple Story', 'Cerita berdua dalam satu sesi editorial.', 15000, 15, 14, ['2 outfit', '14 foto retouch']],
            ['Family Heritage', 'Potret keluarga hangat untuk disimpan selamanya.', 15000, 15, 20, ['20 foto retouch']],
        ] as [$name, $description, $price, $duration, $photoCount, $features]) {
            $slug = Str::slug($name);
            if (! DB::table('photography_packages')->where('slug', $slug)->exists()) {
                DB::table('photography_packages')->insert([
                    'slug' => $slug,
                    'name' => $name,
                    'description' => $description,
                    'price' => $price,
                    'duration_minutes' => $duration,
                    'photo_count' => $photoCount,
                    'features' => json_encode($features),
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                    'deleted_at' => null,
                ]);
            }
        }
    }
}
