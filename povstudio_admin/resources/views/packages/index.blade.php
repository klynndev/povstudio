@extends('layouts.admin')

@section('title', 'Paket Sesi Foto - PovStudio')

@section('content')
<div style="padding:28px 30px 40px;max-width:1100px;margin:auto">
    <h1>Paket sesi foto</h1>
    <p>Daftar paket ini dibagikan langsung ke aplikasi POVSTUDIO Mobile.</p>

    @if (session('success'))
        <div style="padding:12px 16px;margin:16px 0;background:#e8f7ed;border-radius:10px">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div style="padding:12px 16px;margin:16px 0;background:#fde8e8;border-radius:10px">{{ $errors->first() }}</div>
    @endif

    <section style="background:white;padding:20px;border-radius:14px;margin:20px 0">
        <h2>Tambah paket</h2>
        <form method="POST" action="{{ route('packages.store') }}" style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px">
            @csrf
            <label>Nama paket<input name="name" required maxlength="120" style="display:block;width:100%;padding:10px"></label>
            <label>Harga (rupiah)<input name="price" type="number" min="0" required style="display:block;width:100%;padding:10px"></label>
            <label>Durasi (menit)<input name="duration_minutes" type="number" min="1" value="15" required style="display:block;width:100%;padding:10px"></label>
            <label>Jumlah foto<input name="photo_count" type="number" min="0" value="8" required style="display:block;width:100%;padding:10px"></label>
            <label style="grid-column:1/-1">Deskripsi<textarea name="description" required rows="3" style="display:block;width:100%;padding:10px"></textarea></label>
            <label style="grid-column:1/-1">Fitur (satu fitur per baris)<textarea name="features_text" rows="3" style="display:block;width:100%;padding:10px"></textarea></label>
            <label><input type="checkbox" name="is_active" value="1" checked> Tampilkan di aplikasi mobile</label>
            <button type="submit" style="padding:11px 18px">Simpan paket</button>
        </form>
    </section>

    <h2>Paket terdaftar</h2>
    @forelse ($packages as $package)
        @php($features = json_decode($package->features ?: '[]', true) ?: [])
        <section style="background:white;padding:20px;border-radius:14px;margin:14px 0">
            <form method="POST" action="{{ route('packages.update', $package->id) }}" style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px">
                @csrf @method('PUT')
                <label>Nama<input name="name" value="{{ $package->name }}" required style="display:block;width:100%;padding:10px"></label>
                <label>Harga<input name="price" type="number" min="0" value="{{ $package->price }}" required style="display:block;width:100%;padding:10px"></label>
                <label>Durasi (menit)<input name="duration_minutes" type="number" min="1" value="{{ $package->duration_minutes }}" required style="display:block;width:100%;padding:10px"></label>
                <label>Jumlah foto<input name="photo_count" type="number" min="0" value="{{ $package->photo_count }}" required style="display:block;width:100%;padding:10px"></label>
                <label style="grid-column:1/-1">Deskripsi<textarea name="description" required rows="2" style="display:block;width:100%;padding:10px">{{ $package->description }}</textarea></label>
                <label style="grid-column:1/-1">Fitur<textarea name="features_text" rows="2" style="display:block;width:100%;padding:10px">{{ implode("\n", $features) }}</textarea></label>
                <label><input type="checkbox" name="is_active" value="1" @checked($package->is_active)> Tampilkan di aplikasi mobile</label>
                <button type="submit" style="padding:10px">Simpan perubahan</button>
            </form>
            <form method="POST" action="{{ route('packages.destroy', $package->id) }}" onsubmit="return confirm('Arsipkan paket ini?')" style="margin-top:10px">
                @csrf @method('DELETE')
                <button type="submit">Arsipkan paket</button>
            </form>
        </section>
    @empty
        <p>Belum ada paket. Tambahkan paket di formulir atas agar muncul di aplikasi mobile.</p>
    @endforelse
</div>
@endsection
