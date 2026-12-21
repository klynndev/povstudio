@extends('layouts.admin')

@section('title', 'Dashboard - PovStudio')

@section('content')

<style>
    .dashboard-page {
        padding: 28px 30px 40px;
    }

    /* =========================
       WELCOME BANNER
    ========================= */

    .welcome-banner {
        background: linear-gradient(100deg, #fde8f3, #f4e8ff);
        border-radius: 18px;
        padding: 22px 28px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
        min-height: 115px;
        overflow: hidden;
    }

    .welcome-text h1 {
        font-size: 28px;
        margin-bottom: 6px;
        color: #211b35;
    }

    .welcome-text p {
        color: #71677f;
        font-size: 13px;
        margin-bottom: 4px;
    }

    .welcome-decoration {
        text-align: center;
        color: #ed5eaa;
        font-size: 14px;
        font-weight: bold;
        font-style: italic;
        line-height: 1.3;
        margin-right: 20px;
    }

    /* =========================
       STAT CARD
    ========================= */

    .dashboard-stats {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 12px;
        margin-bottom: 18px;
    }

    .dashboard-stat {
        background: white;
        border: 1px solid #f2e4ed;
        border-radius: 15px;
        padding: 15px;
        min-height: 92px;
        box-shadow: 0 3px 12px rgba(180, 100, 150, .05);
    }

    .stat-top {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .stat-icon {
        width: 35px;
        height: 35px;
        border-radius: 10px;
        background: #fff0f7;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #e72b76;
        font-size: 17px;
        flex-shrink: 0;
    }

    .dashboard-stat small {
        color: #746a82;
        font-size: 11px;
    }

    .dashboard-stat h2 {
        margin-top: 6px;
        font-size: 22px;
        color: #201a34;
    }

    .stat-sub {
        color: #9b8fa5;
        font-size: 10px;
        font-weight: 500;
        margin-left: 6px;
    }

    /* =========================
       DASHBOARD GRID
    ========================= */

    .dashboard-grid {
        display: grid;
        grid-template-columns: 1.55fr 1fr;
        gap: 15px;
        margin-bottom: 15px;
    }

    .dashboard-card {
        background: white;
        border: 1px solid #f0e2eb;
        border-radius: 15px;
        padding: 16px;
        box-shadow: 0 3px 12px rgba(180, 100, 150, .04);
    }

    .dashboard-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .dashboard-card-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: bold;
        font-size: 13px;
    }

    .title-icon {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        background: #fff0f7;
        color: #df2671;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .period {
        display: flex;
        gap: 5px;
    }

    .period a {
        padding: 7px 11px;
        border-radius: 10px;
        background: #faf5fa;
        color: #8a7f94;
        font-size: 10px;
        font-weight: 600;
        text-decoration: none;
        transition: .18s;
    }

    .period a:hover {
        background: #fff0f6;
        color: #d52a68;
    }

    .period a.active {
        background: #d52a68;
        color: white;
    }

    /* =========================
       BAR CHART
    ========================= */

    .chart {
        height: 165px;
        display: flex;
        align-items: flex-end;
        justify-content: space-around;
        padding: 12px 5px 0;
        border-bottom: 1px solid #eee5ec;
        position: relative;
    }

    .bar-wrapper {
        height: 100%;
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        align-items: center;
        gap: 5px;
    }

    .bar-count {
        font-size: 9px;
        font-weight: 700;
        color: #857891;
    }

    .bar {
        width: 65%;
        max-width: 34px;
        min-height: 6px;
        background: linear-gradient(to top, #efa1c9, #f6c4dc);
        border-radius: 7px 7px 0 0;
    }

    .bar.zero {
        background: #f1e6ee;
    }

    .bar.highlight {
        background: linear-gradient(to top, #8d6be8, #b79bf4);
    }

    .bar-label {
        font-size: 9px;
        color: #8f8498;
        white-space: nowrap;
        padding-bottom: 4px;
    }

    /* =========================
       DONUT
    ========================= */

    .favorite-content {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 24px;
        min-height: 165px;
    }

    .donut {
        width: 128px;
        height: 128px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .donut-center {
        width: 74px;
        height: 74px;
        background: white;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
    }

    .donut-center strong {
        font-size: 17px;
        color: #201a34;
    }

    .donut-center span {
        font-size: 9px;
        color: #888;
    }

    .legend {
        display: flex;
        flex-direction: column;
        gap: 9px;
        min-width: 120px;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 7px;
        font-size: 10px;
        color: #665b73;
    }

    .legend-dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .legend-percent {
        margin-left: auto;
        font-weight: bold;
        color: #55466e;
    }

    /* =========================
       BOTTOM
    ========================= */

    .bottom-grid {
        display: grid;
        grid-template-columns: .9fr 1.1fr;
        gap: 15px;
    }

    /* AKTIVITAS */

    .activity-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .activity {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .activity-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #f6d8e8;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 14px;
        flex-shrink: 0;
    }

    .activity-info {
        flex: 1;
        min-width: 0;
    }

    .activity-info strong {
        display: block;
        font-size: 11px;
        color: #383044;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .activity-info span {
        display: block;
        font-size: 9px;
        color: #9a8fa1;
        margin-top: 2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .activity-time {
        font-size: 9px;
        color: #a095a5;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .see-all {
        color: #d72869;
        font-size: 10px;
        font-weight: 600;
        text-decoration: none;
    }

    /* FRAME TERBARU */

    .recent-frames {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 9px;
    }

    .recent-frame {
        text-align: center;
    }

    .recent-frame-image {
        width: 100%;
        height: 95px;
        background: #faf6f9;
        border-radius: 9px;
        object-fit: contain;
        border: 1px solid #f1e6ed;
    }

    .recent-frame strong {
        display: block;
        margin-top: 6px;
        font-size: 9px;
        color: #403649;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .recent-frame span {
        font-size: 8px;
        color: #9a8fa1;
    }

    .empty-note {
        color: #9a8fa1;
        font-size: 11px;
        text-align: center;
        padding: 26px 12px;
    }

    /* RESPONSIVE */

    @media(max-width: 1200px) {
        .dashboard-stats {
            grid-template-columns: repeat(3, 1fr);
        }

        .recent-frames {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media(max-width: 900px) {
        .dashboard-grid,
        .bottom-grid {
            grid-template-columns: 1fr;
        }

        .dashboard-stats {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>


<div class="dashboard-page">

    {{-- WELCOME --}}
    <div class="welcome-banner">
        <div class="welcome-text">
            <h1>Halo, {{ auth()->user()->name ?? 'Admin' }}! 👋</h1>
            <p>Kelola studio photobooth PovStudio dengan mudah.</p>
            <p>Semua angka dan aktivitas di bawah diambil langsung dari database.</p>
        </div>

        <div class="welcome-decoration">
            Capture<br>
            Create<br>
            Happiest Moments<br>
            Together! ♡
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="dashboard-stats">
        <div class="dashboard-stat">
            <div class="stat-top">
                <div class="stat-icon">📷</div>
                <small>Total Foto Hari Ini</small>
            </div>
            <h2>{{ number_format($totalPhotosToday ?? 0) }}<span class="stat-sub">dari {{ number_format($totalPhotos ?? 0) }}</span></h2>
        </div>

        <div class="dashboard-stat">
            <div class="stat-top">
                <div class="stat-icon">👤</div>
                <small>Total Pengguna</small>
            </div>
            <h2>{{ number_format($totalUsers ?? 0) }}</h2>
        </div>

        <div class="dashboard-stat">
            <div class="stat-top">
                <div class="stat-icon">▦</div>
                <small>Total Frame</small>
            </div>
            <h2>{{ number_format($totalFrames ?? 0) }}</h2>
        </div>

        <div class="dashboard-stat">
            <div class="stat-top">
                <div class="stat-icon">☺</div>
                <small>Total Stiker</small>
            </div>
            <h2>{{ number_format($totalStickers ?? 0) }}</h2>
        </div>

        <div class="dashboard-stat">
            <div class="stat-top">
                <div class="stat-icon">⭐</div>
                <small>Frame Aktif</small>
            </div>
            <h2>{{ number_format($activeFrames ?? 0) }}<span class="stat-sub">{{ number_format($totalBookings ?? 0) }} booking</span></h2>
        </div>
    </div>

    {{-- CHART + FAVORIT --}}
    <div class="dashboard-grid">

        {{-- Statistik Penggunaan --}}
        <div class="dashboard-card">
            <div class="dashboard-card-header">
                <div class="dashboard-card-title">
                    <div class="title-icon">▥</div>
                    Statistik Penggunaan
                </div>

                <div class="period">
                    <a href="{{ route('dashboard', ['period' => '7d']) }}" class="{{ ($period ?? '7d') === '7d' ? 'active' : '' }}">7 Hari</a>
                    <a href="{{ route('dashboard', ['period' => '30d']) }}" class="{{ ($period ?? '7d') === '30d' ? 'active' : '' }}">30 Hari</a>
                    <a href="{{ route('dashboard', ['period' => '12m']) }}" class="{{ ($period ?? '7d') === '12m' ? 'active' : '' }}">12 Bulan</a>
                </div>
            </div>

            <div class="chart">
                @foreach(($chartBars ?? []) as $bar)
                    <div class="bar-wrapper" title="{{ $bar['label'] }}: {{ $bar['count'] }} aktivitas">
                        <span class="bar-count">{{ $bar['count'] }}</span>
                        <div
                            class="bar {{ $bar['count'] === 0 ? 'zero' : '' }} {{ $bar['highlight'] ? 'highlight' : '' }}"
                            style="height: {{ $bar['height'] }}%;">
                        </div>
                        <span class="bar-label">{{ $bar['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Mode Foto Favorit --}}
        <div class="dashboard-card">
            <div class="dashboard-card-header">
                <div class="dashboard-card-title">
                    <div class="title-icon">◕</div>
                    Mode Foto Favorit
                </div>
            </div>

            <div class="favorite-content">
                <div class="donut" style="background: {{ $donutGradient ?? 'conic-gradient(#f0e5ec 0% 100%)' }};">
                    <div class="donut-center">
                        <strong>{{ number_format($modeTotal ?? 0) }}</strong>
                        <span>Sesi</span>
                    </div>
                </div>

                <div class="legend">
                    @forelse(($modeStats ?? []) as $mode)
                        <div class="legend-item">
                            <span class="legend-dot" style="background: {{ $mode['color'] }};"></span>
                            <span>{{ $mode['label'] }}</span>
                            <span class="legend-percent">{{ $mode['percent'] }}%</span>
                        </div>
                    @empty
                        <div class="empty-note" style="padding: 8px 0; text-align: left;">
                            Belum ada sesi foto.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

    {{-- AKTIVITAS + FRAME --}}
    <div class="bottom-grid">

        {{-- Aktivitas Terbaru --}}
        <div class="dashboard-card">
            <div class="dashboard-card-header">
                <div class="dashboard-card-title">
                    <div class="title-icon">◷</div>
                    Aktivitas Terbaru
                </div>

                <a href="{{ route('photo-bookings.index') }}" class="see-all">
                    Lihat Semua
                </a>
            </div>

            <div class="activity-list">
                @forelse(($recentActivities ?? []) as $activity)
                    <div class="activity">
                        <div class="activity-avatar">{{ $activity['icon'] }}</div>

                        <div class="activity-info">
                            <strong>{{ $activity['title'] }}</strong>
                            <span>{{ $activity['detail'] }}</span>
                        </div>

                        <div class="activity-time">
                            {{ $activity['time_label'] }}
                        </div>
                    </div>
                @empty
                    <div class="empty-note">Belum ada aktivitas terbaru.</div>
                @endforelse
            </div>
        </div>

        {{-- Frame Terbaru --}}
        <div class="dashboard-card">
            <div class="dashboard-card-header">
                <div class="dashboard-card-title">
                    <div class="title-icon">▦</div>
                    Frame Terbaru
                </div>

                <a href="{{ route('frames.index') }}" class="see-all">
                    Lihat Semua
                </a>
            </div>

            <div class="recent-frames">
                @forelse(($recentFrames ?? []) as $frame)
                    <div class="recent-frame">
                        @if($frame->gambar)
                            <img
                                src="{{ asset('storage/' . $frame->gambar) }}"
                                class="recent-frame-image"
                                alt="{{ $frame->nama }}">
                        @else
                            <div class="recent-frame-image"></div>
                        @endif

                        <strong title="{{ $frame->nama }}">{{ $frame->nama }}</strong>
                        <span>{{ $frame->created_at?->format('d M Y') }}</span>
                    </div>
                @empty
                    <div class="empty-note" style="grid-column: 1 / -1;">
                        Belum ada frame terbaru.
                    </div>
                @endforelse
            </div>
        </div>

    </div>

</div>

@endsection
