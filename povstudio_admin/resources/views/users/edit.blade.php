@extends('layouts.admin')

@section('title', 'Edit Pengguna - PovStudio')

@section('content')
<div style="padding:24px 28px 40px;max-width:860px;margin:auto">
    <a href="{{ route('users.index') }}" style="display:inline-block;margin-bottom:14px;color:#701c63;text-decoration:none;font-weight:700">← Kembali ke Daftar Pengguna</a>
    <h1 style="margin:0 0 18px">Edit Pengguna</h1>

    @if ($errors->any())
        <div style="padding:12px 16px;margin-bottom:16px;background:#fde8e8;border-radius:10px;color:#9b1c1c">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('users.update', $user) }}" style="background:#fff;padding:22px;border-radius:14px;border:1px solid #f0dce8;display:grid;grid-template-columns:1fr 1fr;gap:14px">
        @csrf
        @method('PUT')

        <div>
            <label style="display:block;font-size:12px;font-weight:700;margin-bottom:4px">Nama Lengkap *</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required style="width:100%;padding:9px 12px;border:1px solid #e7dce9;border-radius:8px">
        </div>

        <div>
            <label style="display:block;font-size:12px;font-weight:700;margin-bottom:4px">Username *</label>
            <input type="text" name="username" value="{{ old('username', $user->username) }}" required style="width:100%;padding:9px 12px;border:1px solid #e7dce9;border-radius:8px">
        </div>

        <div>
            <label style="display:block;font-size:12px;font-weight:700;margin-bottom:4px">Email *</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required style="width:100%;padding:9px 12px;border:1px solid #e7dce9;border-radius:8px">
        </div>

        <div>
            <label style="display:block;font-size:12px;font-weight:700;margin-bottom:4px">Password Baru (kosongkan jika tetap)</label>
            <input type="password" name="password" minlength="8" style="width:100%;padding:9px 12px;border:1px solid #e7dce9;border-radius:8px">
        </div>

        <div>
            <label style="display:block;font-size:12px;font-weight:700;margin-bottom:4px">Nomor HP</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" style="width:100%;padding:9px 12px;border:1px solid #e7dce9;border-radius:8px">
        </div>

        <div>
            <label style="display:block;font-size:12px;font-weight:700;margin-bottom:4px">Role *</label>
            <select name="role" required style="width:100%;padding:9px 12px;border:1px solid #e7dce9;border-radius:8px">
                <option value="user" @selected(old('role', $user->role) === 'user')>User</option>
                <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
            </select>
        </div>

        <div>
            <label style="display:block;font-size:12px;font-weight:700;margin-bottom:4px">Tanggal Lahir</label>
            <input type="date" name="birth_date" value="{{ old('birth_date', optional($user->birth_date)->format('Y-m-d')) }}" style="width:100%;padding:9px 12px;border:1px solid #e7dce9;border-radius:8px">
        </div>

        <div>
            <label style="display:block;font-size:12px;font-weight:700;margin-bottom:4px">Jenis Kelamin</label>
            <select name="gender" style="width:100%;padding:9px 12px;border:1px solid #e7dce9;border-radius:8px">
                <option value="">-</option>
                <option value="Laki-laki" @selected(old('gender', $user->gender) === 'Laki-laki')>Laki-laki</option>
                <option value="Perempuan" @selected(old('gender', $user->gender) === 'Perempuan')>Perempuan</option>
            </select>
        </div>

        <div style="grid-column:1 / -1">
            <label style="display:block;font-size:12px;font-weight:700;margin-bottom:4px">Alamat</label>
            <input type="text" name="address" value="{{ old('address', $user->address) }}" style="width:100%;padding:9px 12px;border:1px solid #e7dce9;border-radius:8px">
        </div>

        <div style="grid-column:1 / -1;display:flex;align-items:center;gap:8px">
            <input type="checkbox" id="status" name="status" value="1" @checked(old('status', $user->status === 'aktif')) style="width:auto">
            <label for="status" style="font-size:13px;font-weight:600">Akun Aktif</label>
        </div>

        <div style="grid-column:1 / -1;display:flex;gap:10px;justify-content:flex-end;margin-top:8px">
            <a href="{{ route('users.index') }}" style="padding:10px 18px;border:1px solid #ddd;border-radius:8px;text-decoration:none;color:#333">Batal</a>
            <button type="submit" style="padding:10px 20px;background:#d21d63;color:#fff;border:none;border-radius:8px;font-weight:700;cursor:pointer">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
