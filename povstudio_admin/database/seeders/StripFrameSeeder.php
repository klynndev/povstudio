<?php

namespace Database\Seeders;

use App\Http\Controllers\FrameController;
use App\Models\Frame;
use App\Models\FrameSlot;
use Illuminate\Database\Seeder;

class StripFrameSeeder extends Seeder
{
    public function run(): void
    {
        $frames = [
            [
                'nama' => 'Coquette Pink 4-Strip',
                'kategori' => 'Valentine',
                'photo_count' => 4,
                'file' => 'frames/frame_4strip_coquette.png',
                'deskripsi' => 'Frame 4R grid 2×2 nuansa coquette pastel pink dengan aksen pita dan mutiara.',
                'tag' => '4-strip, coquette, pink, cute',
            ],
            [
                'nama' => 'Editorial Cream 6-Strip',
                'kategori' => 'Classic',
                'photo_count' => 6,
                'file' => 'frames/frame_6strip_editorial.png',
                'deskripsi' => 'Frame 4R grid 2×3 bernuansa ivory editorial minimalis dengan aksen emas.',
                'tag' => '6-strip, classic, editorial, cream',
            ],
            [
                'nama' => 'Y2K Lavender 8-Strip',
                'kategori' => 'Y2K',
                'photo_count' => 8,
                'file' => 'frames/frame_8strip_y2k.png',
                'deskripsi' => 'Frame double photostrip 2×4 (8 foto) tema Y2K lavender pink dengan garis potong.',
                'tag' => '8-strip, y2k, lavender, double',
            ],
            [
                'nama' => 'Film Noir 8-Strip',
                'kategori' => 'Film',
                'photo_count' => 8,
                'file' => 'frames/frame_8strip_film.png',
                'deskripsi' => 'Frame double photostrip 2×4 (8 foto) ala rol film 35mm hitam elegan dengan garis potong.',
                'tag' => '8-strip, film, retro, black',
            ],
        ];

        foreach ($frames as $item) {
            $frame = Frame::updateOrCreate(
                ['nama' => $item['nama']],
                [
                    'gambar' => $item['file'],
                    'overlay_path' => $item['file'],
                    'thumbnail_path' => $item['file'],
                    'kategori' => $item['kategori'],
                    'deskripsi' => $item['deskripsi'],
                    'tag' => $item['tag'],
                    'photo_count' => $item['photo_count'],
                    'output_width_px' => 1200,
                    'output_height_px' => 1800,
                    'dpi' => 300,
                    'print_size' => '4r',
                    'is_active' => true,
                    'status' => 1,
                ]
            );

            $frame->slots()->delete();
            foreach (FrameController::slotPresets($item['photo_count']) as $slot) {
                FrameSlot::create([
                    'frame_id' => $frame->id,
                    ...$slot,
                ]);
            }
        }
    }
}
