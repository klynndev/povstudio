<?php

namespace Database\Seeders;

use App\Models\Frame;
use App\Models\FrameSlot;
use App\Models\Sticker;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator',
                'email' => 'admin@povstudio.local',
                'password' => Hash::make('admin123'),
                'email_verified_at' => now(),
                'role' => 'admin',
                'status' => 'aktif',
            ]
        );

        $frame = Frame::firstOrCreate(
            ['nama' => 'Frame Standar 4R'],
            [
                'gambar' => 'frames/JgvejHaq3wYtKZvVRRU24Vn5cM9SxImK1KvIl6bN.png',
                'overlay_path' => 'frames/JgvejHaq3wYtKZvVRRU24Vn5cM9SxImK1KvIl6bN.png',
                'thumbnail_path' => 'frames/JgvejHaq3wYtKZvVRRU24Vn5cM9SxImK1KvIl6bN.png',
                'kategori' => 'Standar',
                'photo_count' => 1,
                'output_width_px' => 1200,
                'output_height_px' => 1800,
                'dpi' => 300,
                'print_size' => '4r',
                'is_active' => true,
                'status' => 1,
                'total_penggunaan' => 0,
            ]
        );

        if (! $frame->overlay_path) {
            $frame->update(['overlay_path' => $frame->gambar]);
        }

        FrameSlot::firstOrCreate(
            ['frame_id' => $frame->id, 'slot_index' => 0],
            ['x' => 96, 'y' => 108, 'width' => 1008, 'height' => 1440, 'rotation' => 0]
        );

        foreach (['sticker1.png', 'sticker2.png', 'sticker3.png'] as $index => $file) {
            Sticker::firstOrCreate(
                ['nama' => 'Stiker '.($index + 1)],
                [
                    'gambar' => 'stickers/'.$file,
                    'kategori' => 'Umum',
                    'status' => 1,
                    'penggunaan' => 0,
                ]
            );
        }

        $this->call(PhotographyPackageSeeder::class);
    }
}
