@extends('layouts.admin')

@section('title', 'Booking Sesi Foto - PovStudio')

@section('content')
<div style="padding:28px 30px 40px;max-width:1100px;margin:auto">
    <h1>Booking sesi foto</h1>
    <p>Pesanan yang dibuat melalui aplikasi mobile tampil di sini.</p>
    @if (session('success'))
        <div style="padding:12px 16px;margin:16px 0;background:#e8f7ed;border-radius:10px">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div style="padding:12px 16px;margin:16px 0;background:#fde8e8;border-radius:10px">{{ $errors->first() }}</div>
    @endif
    @forelse ($bookings as $booking)
        <section style="background:white;padding:18px;border-radius:14px;margin:14px 0;display:flex;justify-content:space-between;gap:20px;align-items:center;flex-wrap:wrap">
            <div>
                <strong>{{ $booking->booking_code }}</strong> · {{ $booking->package_name ?? 'Paket diarsipkan' }}<br>
                <span>{{ $booking->schedule_date ?? 'Tanggal belum tersedia' }} {{ $booking->schedule_time ? substr($booking->schedule_time, 0, 5) : '' }} · {{ $booking->people_count }} orang</span><br>
                <span>Rp{{ number_format($booking->price_snapshot, 0, ',', '.') }} · {{ $booking->user_name ?: $booking->guest_name ?: $booking->guest_email ?: 'Pelanggan mobile' }}@if($booking->user_phone || $booking->guest_phone) ({{ $booking->user_phone ?: $booking->guest_phone }})@endif</span>
            </div>
            <form method="POST" action="{{ route('photo-bookings.update', $booking->id) }}" style="display:flex;gap:8px;align-items:center">
                @csrf @method('PATCH')
                <select name="status" aria-label="Status booking">
                    @foreach (['pending' => 'Menunggu', 'confirmed' => 'Dikonfirmasi', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $value => $label)
                        <option value="{{ $value }}" @selected($booking->status === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" style="padding:9px 14px">Perbarui</button>
            </form>
        </section>
    @empty
        <p>Belum ada booking dari aplikasi mobile.</p>
    @endforelse
</div>
@endsection
