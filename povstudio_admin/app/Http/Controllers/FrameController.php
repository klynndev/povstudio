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


    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'gambar' => 'required|image|mimes:png,jpg,jpeg|max:5120',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'tag' => 'nullable|string|max:255',
            'status' => 'required|boolean',
        ]);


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
            'photo_count' => 1,
            'output_width_px' => 1200,
            'output_height_px' => 1800,
            'dpi' => 300,
            'print_size' => '4r',
            'is_active' => true,
        ]);

        FrameSlot::create([
            'frame_id' => $frame->id,
            'slot_index' => 0,
            'x' => 96,
            'y' => 108,
            'width' => 1008,
            'height' => 1440,
            'rotation' => 0,
        ]);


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
            'deskripsi' => 'nullable|string',
            'tag' => 'nullable|string|max:255',
            'status' => 'required|boolean',
        ]);


        $data = [
            'nama' => $request->nama,
            'kategori' => $request->kategori,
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

        if ($frame->slots()->count() === 0) {
            FrameSlot::create([
                'frame_id' => $frame->id,
                'slot_index' => 0,
                'x' => 96,
                'y' => 108,
                'width' => 1008,
                'height' => 1440,
                'rotation' => 0,
            ]);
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