<?php

namespace App\Http\Controllers;

use App\Models\Frame;
use App\Models\FrameSlot;
use Illuminate\Http\Request;

class FrameController extends Controller
{
    public function index()
    {
        $frames = Frame::latest()->get();

        return view('frames.index', compact('frames'));
    }


    public function create()
    {
        return view('frames.create');
    }


    public static function slotPresets(int $photoCount): array
    {
        return match ($photoCount) {
            4 => [
                ['slot_index' => 0, 'x' => 60, 'y' => 72, 'width' => 522, 'height' => 726, 'rotation' => 0],
                ['slot_index' => 1, 'x' => 618, 'y' => 72, 'width' => 522, 'height' => 726, 'rotation' => 0],
                ['slot_index' => 2, 'x' => 60, 'y' => 834, 'width' => 522, 'height' => 726, 'rotation' => 0],
                ['slot_index' => 3, 'x' => 618, 'y' => 834, 'width' => 522, 'height' => 726, 'rotation' => 0],
            ],
            6 => [
                ['slot_index' => 0, 'x' => 60, 'y' => 64, 'width' => 522, 'height' => 486, 'rotation' => 0],
                ['slot_index' => 1, 'x' => 618, 'y' => 64, 'width' => 522, 'height' => 486, 'rotation' => 0],
                ['slot_index' => 2, 'x' => 60, 'y' => 578, 'width' => 522, 'height' => 486, 'rotation' => 0],
                ['slot_index' => 3, 'x' => 618, 'y' => 578, 'width' => 522, 'height' => 486, 'rotation' => 0],
                ['slot_index' => 4, 'x' => 60, 'y' => 1092, 'width' => 522, 'height' => 486, 'rotation' => 0],
                ['slot_index' => 5, 'x' => 618, 'y' => 1092, 'width' => 522, 'height' => 486, 'rotation' => 0],
            ],
            8 => [
                ['slot_index' => 0, 'x' => 56, 'y' => 56, 'width' => 520, 'height' => 364, 'rotation' => 0],
                ['slot_index' => 1, 'x' => 624, 'y' => 56, 'width' => 520, 'height' => 364, 'rotation' => 0],
                ['slot_index' => 2, 'x' => 56, 'y' => 444, 'width' => 520, 'height' => 364, 'rotation' => 0],
                ['slot_index' => 3, 'x' => 624, 'y' => 444, 'width' => 520, 'height' => 364, 'rotation' => 0],
                ['slot_index' => 4, 'x' => 56, 'y' => 832, 'width' => 520, 'height' => 364, 'rotation' => 0],
                ['slot_index' => 5, 'x' => 624, 'y' => 832, 'width' => 520, 'height' => 364, 'rotation' => 0],
                ['slot_index' => 6, 'x' => 56, 'y' => 1220, 'width' => 520, 'height' => 364, 'rotation' => 0],
                ['slot_index' => 7, 'x' => 624, 'y' => 1220, 'width' => 520, 'height' => 364, 'rotation' => 0],
            ],
            default => [
                ['slot_index' => 0, 'x' => 96, 'y' => 108, 'width' => 1008, 'height' => 1440, 'rotation' => 0],
            ],
        };
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'gambar' => 'required|image|mimes:png,jpg,jpeg|max:5120',
            'kategori' => 'required|string|max:100',
            'photo_count' => 'nullable|integer|in:1,4,6,8',
            'deskripsi' => 'nullable|string',
            'tag' => 'nullable|string|max:255',
            'status' => 'required|boolean',
        ]);

        $photoCount = (int) $request->input('photo_count', 1);

        $gambar = null;

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')
                ->store('frames', 'public');
        }


        $frame = Frame::create([
            'nama' => $request->nama,
            'gambar' => $gambar,
            'overlay_path' => $gambar,
            'thumbnail_path' => $gambar,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'tag' => $request->tag,
            'status' => $request->status,
            'total_penggunaan' => 0,
            'photo_count' => $photoCount,
            'output_width_px' => 1200,
            'output_height_px' => 1800,
            'dpi' => 300,
            'print_size' => '4r',
            'is_active' => true,
        ]);

        foreach (self::slotPresets($photoCount) as $slot) {
            FrameSlot::create([
                'frame_id' => $frame->id,
                ...$slot,
            ]);
        }


        return redirect()
            ->route('frames.index')
            ->with('success', 'Frame berhasil ditambahkan.');
    }


    public function edit(Frame $frame)
    {
        return view('frames.edit', compact('frame'));
    }


    public function update(Request $request, Frame $frame)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:png,jpg,jpeg|max:5120',
            'kategori' => 'required|string|max:100',
            'photo_count' => 'nullable|integer|in:1,4,6,8',
            'deskripsi' => 'nullable|string',
            'tag' => 'nullable|string|max:255',
            'status' => 'required|boolean',
        ]);

        $previousCount = (int) ($frame->photo_count ?: 1);
        $photoCount = $request->filled('photo_count')
            ? (int) $request->input('photo_count')
            : $previousCount;

        $data = [
            'nama' => $request->nama,
            'kategori' => $request->kategori,
            'photo_count' => $photoCount,
            'deskripsi' => $request->deskripsi,
            'tag' => $request->tag,
            'status' => $request->status,
        ];


        if ($request->hasFile('gambar')) {

            $gambar = $request->file('gambar')
                ->store('frames', 'public');
            $data['gambar'] = $gambar;
            $data['overlay_path'] = $gambar;
            $data['thumbnail_path'] = $gambar;

        }


        $frame->update($data);

        if ($frame->slots()->count() === 0 || ($request->filled('photo_count') && $photoCount !== $previousCount)) {
            $frame->slots()->delete();
            foreach (self::slotPresets($photoCount) as $slot) {
                FrameSlot::create([
                    'frame_id' => $frame->id,
                    ...$slot,
                ]);
            }
        }


        return redirect()
            ->route('frames.index')
            ->with('success', 'Frame berhasil diperbarui.');
    }


    public function destroy(Frame $frame)
    {
        $frame->delete();

        return redirect()
            ->route('frames.index')
            ->with('success', 'Frame berhasil dihapus.');
    }
}