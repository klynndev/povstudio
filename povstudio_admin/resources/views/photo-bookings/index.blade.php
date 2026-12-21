@extends('layouts.admin')

@section('title', 'Booking Sesi Foto - PovStudio')

@section('content')

<style>
.bk-page * {
    box-sizing: border-box;
}

.bk-page {
    padding: 20px 16px 36px;
    background: #fff8fc;
    min-height: calc(100vh - 72px);
    color: #211a34;
}

.bk-alert {
    margin-bottom: 14px;
    padding: 11px 15px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
}

.bk-alert-success {
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
    color: #065f46;
}

.bk-alert-error {
    background: #fff1f2;
    border: 1px solid #fecdd3;
    color: #be123c;
}

/* ================= HEADER ================= */

.bk-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 17px;
    flex-wrap: wrap;
}

.bk-header-left h1 {
    margin: 0;
    font-size: 27px;
    line-height: 1.1;
    color: #171326;
    font-weight: 700;
}

.bk-header-left p {
    margin: 5px 0 0;
    color: #8c8198;
    font-size: 12px;
}

.bk-total-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 16px;
    border-radius: 22px;
    background: #ffffff;
    border: 1px solid #f0d7e3;
    box-shadow: 0 3px 12px rgba(180, 100, 150, .06);
    font-size: 11px;
    color: #777080;
}

.bk-total-pill strong {
    color: #c91e61;
    font-size: 13px;
}

/* ================= STAT CARDS ================= */

.bk-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 15px;
}

.bk-stat {
    background: #ffffff;
    border: 1px solid #f1e3eb;
    border-radius: 13px;
    min-height: 76px;
    padding: 12px 14px;
    box-shadow: 0 3px 12px rgba(180, 100, 150, .04);
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.bk-stat-top {
    display: flex;
    align-items: center;
    gap: 9px;
}

.bk-stat-icon {
    width: 32px;
    height: 32px;
    flex-shrink: 0;
    border-radius: 9px;
    background: #fff0f7;
    color: #df286f;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
}

.bk-stat-icon.amber {
    background: #fffbeb;
    color: #d97706;
}

.bk-stat-icon.blue {
    background: #eff6ff;
    color: #2563eb;
}

.bk-stat-icon.green {
    background: #ecfdf5;
    color: #059669;
}

.bk-stat-label {
    color: #777080;
    font-size: 10px;
    font-weight: 500;
}

.bk-stat-value {
    margin: 4px 0 0 41px;
    color: #211a34;
    font-size: 21px;
    line-height: 1;
    font-weight: 700;
}

/* ================= FILTER & SEARCH ================= */

.bk-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-bottom: 13px;
    flex-wrap: wrap;
}

.bk-filter-pills {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
}

.bk-filter-btn {
    border: 1px solid #eee5ed;
    background: #ffffff;
    color: #62576d;
    padding: 7px 13px;
    border-radius: 18px;
    font-family: inherit;
    font-size: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: .18s;
}

.bk-filter-btn:hover {
    border-color: #d52969;
    color: #d52969;
}

.bk-filter-btn.active {
    background: #d52969;
    border-color: #d52969;
    color: #ffffff;
}

.bk-search {
    height: 34px;
    min-width: 240px;
    padding: 0 14px;
    border: 1px solid #eadbe4;
    background: #ffffff;
    border-radius: 18px;
    font-family: inherit;
    font-size: 11px;
    color: #211a34;
    outline: none;
    transition: border-color .18s, box-shadow .18s;
}

.bk-search:focus {
    border-color: #d52969;
    box-shadow: 0 0 0 3px rgba(213, 41, 105, .1);
}

/* ================= BOOKING CARDS ================= */

.bk-list {
    display: flex;
    flex-direction: column;
    gap: 11px;
}

.bk-card {
    background: #ffffff;
    border: 1px solid #f0e1eb;
    border-left: 4px solid #cbd5e1;
    border-radius: 14px;
    padding: 15px 18px;
    box-shadow: 0 3px 12px rgba(180, 100, 150, .04);
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
    transition: border-color .18s, box-shadow .18s;
}

.bk-card:hover {
    box-shadow: 0 6px 18px rgba(201, 30, 97, .07);
}

.bk-card.status-pending {
    border-left-color: #f59e0b;
}

.bk-card.status-confirmed {
    border-left-color: #3b82f6;
}

.bk-card.status-completed {
    border-left-color: #10b981;
}

.bk-card.status-cancelled {
    border-left-color: #94a3b8;
}

.bk-main {
    display: flex;
    flex-direction: column;
    gap: 9px;
    min-width: 0;
    flex: 1 1 320px;
}

.bk-top-row {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.bk-code {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 8px;
    background: #fff0f7;
    border: 1px solid #f5cde0;
    color: #c91e61;
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .3px;
}

.bk-package {
    font-size: 14px;
    font-weight: 700;
    color: #1d1630;
}

.bk-status-pill {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 999px;
    font-size: 10px;
    font-weight: 700;
}

.bk-status-pill.pending {
    background: #fef3c7;
    color: #b45309;
}

.bk-status-pill.confirmed {
    background: #dbeafe;
    color: #1d4ed8;
}

.bk-status-pill.completed {
    background: #d1fae5;
    color: #047857;
}

.bk-status-pill.cancelled {
    background: #f1f5f9;
    color: #64748b;
}

.bk-meta-row {
    display: flex;
    flex-wrap: wrap;
    gap: 7px;
}

.bk-chip {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 999px;
    background: #faf5f8;
    border: 1px solid #f1e5ec;
    color: #5b4f68;
    font-size: 11px;
    font-weight: 500;
}

.bk-chip.price {
    background: #fff5fa;
    border-color: #f3d2e2;
    color: #b81957;
    font-weight: 700;
}

/* ================= ACTION FORM ================= */

.bk-form {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
}

.bk-select {
    height: 35px;
    padding: 0 12px;
    border: 1px solid #e9dbe4;
    background: #fffbfd;
    border-radius: 18px;
    font-family: inherit;
    font-size: 11px;
    font-weight: 600;
    color: #2c233f;
    outline: none;
    cursor: pointer;
    transition: border-color .18s;
}

.bk-select:focus {
    border-color: #d52969;
}

.btn-update {
    height: 35px;
    padding: 0 18px;
    border: none;
    border-radius: 18px;
    background: linear-gradient(90deg, #c91e61, #df3976);
    color: #ffffff;
    font-family: inherit;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(210, 35, 100, .18);
    transition: .18s;
}

.btn-update:hover {
    opacity: .93;
    transform: translateY(-1px);
}

/* ================= EMPTY STATE ================= */

.bk-empty {
    background: #ffffff;
    border: 1px dashed #ead5e2;
    border-radius: 16px;
    min-height: 240px;
    padding: 28px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
}

.bk-empty-icon {
    width: 56px;
    height: 56px;
    border-radius: 16px;
    background: #fff0f7;
    color: #d92368;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 25px;
    margin-bottom: 12px;
}

.bk-empty h3 {
    margin: 0 0 5px;
    font-size: 15px;
    color: #211a34;
}

.bk-empty p {
    margin: 0;
    font-size: 12px;
    color: #8c8198;
}

/* ================= RESPONSIVE ================= */

@media (max-width: 850px) {
    .bk-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 600px) {
    .bk-search {
        width: 100%;
        min-width: 0;
    }

    .bk-form {
        width: 100%;
        justify-content: flex-end;
    }

    .bk-select {
        flex: 1;
    }
}
</style>

@php
    $statusLabels = [
        'pending' => 'Menunggu',
        'confirmed' => 'Dikonfirmasi',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];
    $totalBookings = $bookings->count();
    $pendingCount = $bookings->where('status', 'pending')->count();
    $confirmedCount = $bookings->where('status', 'confirmed')->count();
    $completedCount = $bookings->where('status', 'completed')->count();
    $cancelledCount = $bookings->where('status', 'cancelled')->count();
    $totalValue = $bookings->where('status', '!=', 'cancelled')->sum('price_snapshot');
@endphp

<div class="bk-page">

    @if (session('success'))
        <div class="bk-alert bk-alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="bk-alert bk-alert-error">{{ $errors->first() }}</div>
    @endif

    {{-- HEADER --}}
    <div class="bk-header">
        <div class="bk-header-left">
            <h1>Booking Sesi Foto</h1>
            <p>Kelola dan perbarui status pesanan yang masuk dari aplikasi POVSTUDIO Mobile.</p>
        </div>

        <div class="bk-total-pill">
            <span>Estimasi Pendapatan</span>
            <strong>Rp{{ number_format($totalValue, 0, ',', '.') }}</strong>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="bk-stats">
        <div class="bk-stat">
            <div class="bk-stat-top">
                <div class="bk-stat-icon">📋</div>
                <div class="bk-stat-label">Total Booking</div>
            </div>
            <div class="bk-stat-value">{{ $totalBookings }}</div>
        </div>

        <div class="bk-stat">
            <div class="bk-stat-top">
                <div class="bk-stat-icon amber">⏳</div>
                <div class="bk-stat-label">Menunggu</div>
            </div>
            <div class="bk-stat-value">{{ $pendingCount }}</div>
        </div>

        <div class="bk-stat">
            <div class="bk-stat-top">
                <div class="bk-stat-icon blue">✓</div>
                <div class="bk-stat-label">Dikonfirmasi</div>
            </div>
            <div class="bk-stat-value">{{ $confirmedCount }}</div>
        </div>

        <div class="bk-stat">
            <div class="bk-stat-top">
                <div class="bk-stat-icon green">🎉</div>
                <div class="bk-stat-label">Selesai</div>
            </div>
            <div class="bk-stat-value">{{ $completedCount }}</div>
        </div>
    </div>

    {{-- FILTER & SEARCH --}}
    <div class="bk-toolbar">
        <div class="bk-filter-pills">
            <button type="button" class="bk-filter-btn active" onclick="setBookingStatus(this, 'all')">
                Semua ({{ $totalBookings }})
            </button>
            <button type="button" class="bk-filter-btn" onclick="setBookingStatus(this, 'pending')">
                Menunggu ({{ $pendingCount }})
            </button>
            <button type="button" class="bk-filter-btn" onclick="setBookingStatus(this, 'confirmed')">
                Dikonfirmasi ({{ $confirmedCount }})
            </button>
            <button type="button" class="bk-filter-btn" onclick="setBookingStatus(this, 'completed')">
                Selesai ({{ $completedCount }})
            </button>
            <button type="button" class="bk-filter-btn" onclick="setBookingStatus(this, 'cancelled')">
                Dibatalkan ({{ $cancelledCount }})
            </button>
        </div>

        <input
            type="search"
            id="bookingSearch"
            class="bk-search"
            placeholder="Cari kode, paket, atau pelanggan..."
            oninput="applyBookingFilters()">
    </div>

    {{-- DAFTAR BOOKING --}}
    <div class="bk-list" id="bookingList">
        @forelse ($bookings as $booking)
            @php
                $customerName = $booking->user_name ?: $booking->guest_name ?: $booking->guest_email ?: 'Pelanggan mobile';
                $customerPhone = $booking->user_phone ?: $booking->guest_phone;
                $packageName = $booking->package_name ?? 'Paket diarsipkan';
                $scheduleLabel = ($booking->schedule_date ?? 'Tanggal belum tersedia') . ($booking->schedule_time ? ' ' . substr($booking->schedule_time, 0, 5) : '');
                $statusKey = array_key_exists($booking->status, $statusLabels) ? $booking->status : 'pending';
                $searchBlob = strtolower(implode(' ', array_filter([
                    $booking->booking_code,
                    $packageName,
                    $customerName,
                    $customerPhone,
                    $booking->guest_email,
                    $scheduleLabel,
                ])));
            @endphp

            <section
                class="bk-card status-{{ $statusKey }}"
                data-status="{{ $statusKey }}"
                data-search="{{ $searchBlob }}">

                <div class="bk-main">
                    <div class="bk-top-row">
                        <span class="bk-code">{{ $booking->booking_code }}</span>
                        <span class="bk-package">{{ $packageName }}</span>
                        <span class="bk-status-pill {{ $statusKey }}">{{ $statusLabels[$statusKey] }}</span>
                    </div>

                    <div class="bk-meta-row">
                        <span class="bk-chip">📅 {{ $scheduleLabel }}</span>
                        <span class="bk-chip">👥 {{ $booking->people_count }} orang</span>
                        <span class="bk-chip">👤 {{ $customerName }}@if($customerPhone) ({{ $customerPhone }})@endif</span>
                        <span class="bk-chip price">Rp{{ number_format($booking->price_snapshot, 0, ',', '.') }}</span>
                    </div>
                </div>

                <form method="POST" action="{{ route('photo-bookings.update', $booking->id) }}" class="bk-form">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="bk-select" aria-label="Status booking">
                        @foreach ($statusLabels as $value => $label)
                            <option value="{{ $value }}" @selected($booking->status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn-update">Perbarui</button>
                </form>
            </section>
        @empty
            <div class="bk-empty">
                <div class="bk-empty-icon">📅</div>
                <h3>Belum ada booking masuk</h3>
                <p>Pesanan yang dibuat pelanggan melalui aplikasi mobile akan muncul di sini.</p>
            </div>
        @endforelse

        <div class="bk-empty" id="bookingFilterEmpty" style="display: none;">
            <div class="bk-empty-icon">🔎</div>
            <h3>Tidak ada booking yang cocok</h3>
            <p>Coba ubah filter status atau kata kunci pencarian.</p>
        </div>
    </div>

</div>

<script>
let currentBookingStatus = 'all';

function setBookingStatus(button, status) {
    currentBookingStatus = status;
    document.querySelectorAll('.bk-filter-btn').forEach(function (btn) {
        btn.classList.remove('active');
    });
    button.classList.add('active');
    applyBookingFilters();
}

function applyBookingFilters() {
    const query = (document.getElementById('bookingSearch')?.value || '').trim().toLowerCase();
    const cards = document.querySelectorAll('.bk-card');
    let visible = 0;

    cards.forEach(function (card) {
        const matchStatus = currentBookingStatus === 'all' || card.dataset.status === currentBookingStatus;
        const matchQuery = !query || (card.dataset.search || '').includes(query);
        const show = matchStatus && matchQuery;
        card.style.display = show ? '' : 'none';
        if (show) visible++;
    });

    const empty = document.getElementById('bookingFilterEmpty');
    if (empty) {
        empty.style.display = cards.length > 0 && visible === 0 ? 'flex' : 'none';
    }
}
</script>

@endsection
