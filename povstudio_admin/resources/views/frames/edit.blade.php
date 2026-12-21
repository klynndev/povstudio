@extends('layouts.admin')

@section('title', 'Edit Frame - PovStudio')

@section('content')
<div style="padding:24px 28px 40px;max-width:860px;margin:auto">
    <a href="{{ route('frames.index') }}" style="display:inline-block;margin-bottom:14px;color:#701c63;text-decoration:none;font-weight:700">← Kembali ke Daftar Frame</a>
    <h1 style="margin:0 0 18px">Edit Frame</h1>

    @if ($errors->any())
        <div style="padding:12px 16px;margin-bottom:16px;background:#fde8e8;border-radius:10px;color:#9b1c1c">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('frames.update', $frame) }}" enctype="multipart/form-data" style="background:#fff;padding:22px;border-radius:14px;border:1px solid #f0dce8;display:grid;gap:14px">
        @csrf
        @method('PUT')

        <div>
            <label style="display:block;font-size:12px;font-weight:700;margin-bottom:4px">Nama Frame *</label>
            <input type="text" name="nama" value="{{ old('nama', $frame->nama) }}" required style="width:100%;padding:9px 12px;border:1px solid #e7dce9;border-radius:8px">
        </div>

        <div>
            <label style="display:block;font-size:12px;font-weight:700;margin-bottom:4px">Kategori *</label>
            <input type="text" name="kategori" value="{{ old('kategori', $frame->kategori) }}" required style="width:100%;padding:9px 12px;border:1px solid #e7dce9;border-radius:8px">
        </div>

        <div>
            <label style="display:block;font-size:12px;font-weight:700;margin-bottom:4px">Jumlah Slot / Strip *</label>
            <select name="photo_count" required style="width:100%;padding:9px 12px;border:1px solid #e7dce9;border-radius:8px">
                <option value="1" @selected((string) old('photo_count', $frame->photo_count ?? 1) === '1')>1 Foto (Standar 4R)</option>
                <option value="4" @selected((string) old('photo_count', $frame->photo_count ?? 1) === '4')>4 Strip (Grid 2×2)</option>
                <option value="6" @selected((string) old('photo_count', $frame->photo_count ?? 1) === '6')>6 Strip (Grid 2×3)</option>
                <option value="8" @selected((string) old('photo_count', $frame->photo_count ?? 1) === '8')>8 Strip (Double 2×4)</option>
            </select>
        </div>

        <div>
            <label style="display:block;font-size:12px;font-weight:700;margin-bottom:4px">Gambar Frame (kosongkan jika tidak diganti)</label>
            @if ($frame->gambar)
                <img src="{{ asset('storage/' . $frame->gambar) }}" alt="{{ $frame->nama }}" style="max-height:160px;display:block;margin-bottom:8px;border-radius:8px;border:1px solid #eee">
            @endif
            <input type="file" name="gambar" accept="image/png,image/jpeg">
        </div>

        <div>
            <label style="display:block;font-size:12px;font-weight:700;margin-bottom:4px">Deskripsi</label>
            <textarea name="deskripsi" rows="3" style="width:100%;padding:9px 12px;border:1px solid #e7dce9;border-radius:8px">{{ old('deskripsi', $frame->deskripsi) }}</textarea>
        </div>

        <div>
            <label style="display:block;font-size:12px;font-weight:700;margin-bottom:4px">Tag</label>
            <input type="text" name="tag" value="{{ old('tag', $frame->tag) }}" style="width:100%;padding:9px 12px;border:1px solid #e7dce9;border-radius:8px">
        </div>

        <div>
            <label style="display:block;font-size:12px;font-weight:700;margin-bottom:4px">Status *</label>
            <select name="status" required style="width:100%;padding:9px 12px;border:1px solid #e7dce9;border-radius:8px">
                <option value="1" @selected((string) old('status', $frame->status) === '1')>Aktif</option>
                <option value="0" @selected((string) old('status', $frame->status) === '0')>Nonaktif</option>
            </select>
        </div>

        <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:8px">
            <a href="{{ route('frames.index') }}" style="padding:10px 18px;border:1px solid #ddd;border-radius:8px;text-decoration:none;color:#333">Batal</a>
            <button type="submit" style="padding:10px 20px;background:#d21d63;color:#fff;border:none;border-radius:8px;font-weight:700;cursor:pointer">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
