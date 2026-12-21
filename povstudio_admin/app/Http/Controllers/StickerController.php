<?php

namespace App\Http\Controllers;

use App\Models\Sticker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StickerController extends Controller
{
    public function index()
    {
        $stickers = Sticker::latest()->get();

        $totalStickers = Sticker::count();

        $activeStickers = Sticker::whereIn('status', [1, '1', 'Aktif'])->count();

        $totalCategories = Sticker::whereNotNull('kategori')
            ->where('kategori', '!=', '')
            ->distinct('kategori')
            ->count('kategori');

        $popularSticker = Sticker::orderByDesc('penggunaan')
            ->first();

        $defaultCategories = [
            'Umum',
            'Emoji',
            'Teks',
            'Karakter',
            'Dekorasi',
            'Event',
            'Seasonal',
        ];

        $categories = collect($defaultCategories)
            ->merge(
                $stickers->pluck('kategori')
                    ->filter(fn ($value) => is_string($value) && trim($value) !== '')
                    ->map(fn ($value) => trim($value))
            )
            ->unique(fn ($value) => strtolower($value))
            ->values();

        return view('stickers.index', compact(
            'stickers',
            'totalStickers',
            'activeStickers',
            'totalCategories',
            'popularSticker',
            'categories'
        ));
    }

    public function create()
    {
        $categories = [
            'Emoji',
            'Teks',
            'Karakter',
            'Dekorasi',
            'Event',
            'Seasonal'
        ];

        return view('stickers.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'gambar' => 'required|image|mimes:png,jpg,jpeg|max:2048',
            'nama' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'nullable|string|max:200',
            'tag' => 'nullable|string|max:255',
            'status' => 'required|in:Aktif,Nonaktif',
        ]);

        $gambar = $request->file('gambar')
            ->store('stickers', 'public');

        Sticker::create([
            'nama' => $request->nama,
            'gambar' => $gambar,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'tag' => $request->tag,
            'status' => $request->status === 'Aktif' ? 1 : 0,
            'penggunaan' => 0,
        ]);

        return redirect()
            ->route('stickers.index')
            ->with('success', 'Stiker berhasil ditambahkan.');
    }

    public function toggle(Sticker $sticker)
    {
        $isActive = in_array((string) $sticker->status, ['1', 'Aktif'], true);
        $sticker->update([
            'status' => $isActive ? 0 : 1,
        ]);

        return redirect()
            ->route('stickers.index')
            ->with('success', 'Status stiker berhasil diperbarui.');
    }

    public function destroy(Sticker $sticker)
    {
        if ($sticker->gambar && Storage::disk('public')->exists($sticker->gambar)) {
            Storage::disk('public')->delete($sticker->gambar);
        }

        $sticker->delete();

        return redirect()
            ->route('stickers.index')
            ->with('success', 'Stiker berhasil dihapus.');
    }
}