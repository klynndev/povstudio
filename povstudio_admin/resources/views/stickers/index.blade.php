@extends('layouts.admin')

@section('title', 'Kelola Stiker - PovStudio')

@section('content')

<style>
.sticker-page * {
    box-sizing: border-box;
}

.sticker-page {
    padding: 20px 16px 34px;
    background: #fff8fc;
    min-height: calc(100vh - 72px);
    color: #211a34;
}

.sticker-alert {
    margin-bottom: 14px;
    padding: 11px 14px;
    border-radius: 12px;
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
    color: #065f46;
    font-size: 12px;
    font-weight: 600;
}

/* ================= HEADER ================= */

.sticker-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 17px;
}

.sticker-title h1 {
    margin: 0;
    font-size: 27px;
    line-height: 1.1;
    color: #171326;
    font-weight: 700;
}

.sticker-title p {
    margin: 5px 0 0;
    color: #8c8198;
    font-size: 12px;
}

.add-sticker {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-width: 151px;
    height: 38px;
    padding: 0 20px;
    background: linear-gradient(90deg, #c91e61, #df3976);
    color: #ffffff;
    text-decoration: none;
    border-radius: 22px;
    font-size: 11px;
    font-weight: 700;
    box-shadow: 0 6px 16px rgba(210, 35, 100, .18);
    transition: .2s;
    flex-shrink: 0;
}

.add-sticker:hover {
    opacity: .95;
    transform: translateY(-2px);
}

/* ================= STAT CARDS ================= */

.sticker-statistics {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 14px;
}

.sticker-stat {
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

.sticker-stat-top {
    display: flex;
    align-items: center;
    gap: 9px;
}

.stat-icon {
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

.stat-title {
    color: #777080;
    font-size: 10px;
    font-weight: 500;
}

.stat-number {
    margin: 4px 0 0 41px;
    color: #211a34;
    font-size: 21px;
    line-height: 1.15;
    font-weight: 700;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.stat-number.is-text {
    font-size: 16px;
}

.stat-subtitle {
    margin: 2px 0 0 41px;
    font-size: 10px;
    color: #a096a7;
}

/* ================= FILTER ================= */

.filter-area {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 12px;
    gap: 10px;
}

.filter-buttons {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
}

.filter-button {
    border: 1px solid #eee5ed;
    background: #ffffff;
    color: #62576d;
    padding: 7px 13px;
    border-radius: 18px;
    font-family: inherit;
    font-size: 10px;
    font-weight: 500;
    cursor: pointer;
    transition: .2s;
}

.filter-button:hover {
    border-color: #d52969;
    color: #d52969;
}

.filter-button.active {
    background: #d52969;
    border-color: #d52969;
    color: #ffffff;
}

.sort-box {
    height: 30px;
    padding: 0 12px;
    background: #ffffff;
    border: 1px solid #eee5ed;
    border-radius: 18px;
    color: #665b70;
    font-family: inherit;
    font-size: 10px;
    outline: none;
    cursor: pointer;
}

/* ================= CONTENT ================= */

.sticker-content {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 240px;
    gap: 12px;
    align-items: start;
}

.sticker-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
}

/* ================= CHECKERBOARD ================= */

.checker-bg {
    background-color: #fafafa;
    background-image:
        linear-gradient(45deg, #ece8ef 25%, transparent 25%),
        linear-gradient(-45deg, #ece8ef 25%, transparent 25%),
        linear-gradient(45deg, transparent 75%, #ece8ef 75%),
        linear-gradient(-45deg, transparent 75%, #ece8ef 75%);
    background-size: 16px 16px;
    background-position: 0 0, 0 8px, 8px -8px, -8px 0;
}

/* ================= STICKER CARD ================= */

.sticker-card {
    background: #ffffff;
    border: 1.5px solid #f0e3eb;
    border-radius: 14px;
    padding: 10px;
    cursor: pointer;
    transition: border-color .18s, box-shadow .18s, transform .18s;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.sticker-card:hover {
    border-color: #e69bbb;
    box-shadow: 0 6px 18px rgba(201, 30, 97, .08);
    transform: translateY(-1px);
}

.sticker-card.selected {
    border-color: #d52969;
    box-shadow: 0 6px 20px rgba(213, 41, 105, .14);
}

.sticker-thumb {
    width: 100%;
    aspect-ratio: 1 / 1;
    border-radius: 10px;
    border: 1px solid #f1e8ee;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 10px;
    overflow: hidden;
    position: relative;
}

.sticker-thumb img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
    display: block;
}

.sticker-status-dot {
    position: absolute;
    top: 7px;
    right: 7px;
    width: 9px;
    height: 9px;
    border-radius: 999px;
    border: 1.5px solid #ffffff;
    background: #10b981;
}

.sticker-status-dot.inactive {
    background: #cbd5e1;
}

.sticker-card-name {
    font-size: 12px;
    font-weight: 700;
    color: #211a34;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.sticker-card-meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 6px;
}

.sticker-pill {
    display: inline-block;
    padding: 3px 8px;
    border-radius: 999px;
    background: #fff0f7;
    color: #c91e61;
    font-size: 9px;
    font-weight: 600;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 100px;
}

.sticker-usage {
    font-size: 9px;
    color: #8c8198;
    white-space: nowrap;
}

.sticker-card-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-top: 6px;
    border-top: 1px solid #f6edf2;
}

.toggle-label {
    font-size: 9px;
    font-weight: 600;
    color: #777080;
}

.toggle-switch {
    position: relative;
    width: 34px;
    height: 19px;
    border: none;
    border-radius: 999px;
    background: #dcd5df;
    padding: 0;
    cursor: pointer;
    transition: background .2s;
    flex-shrink: 0;
}

.toggle-switch.is-on {
    background: #d52969;
}

.toggle-switch::after {
    content: "";
    position: absolute;
    top: 2px;
    left: 2px;
    width: 15px;
    height: 15px;
    border-radius: 50%;
    background: #ffffff;
    box-shadow: 0 1px 3px rgba(0, 0, 0, .18);
    transition: transform .2s;
}

.toggle-switch.is-on::after {
    transform: translateX(15px);
}

/* ================= EMPTY STATE ================= */

.sticker-empty {
    grid-column: 1 / -1;
    background: #ffffff;
    border: 1px dashed #ead5e2;
    border-radius: 14px;
    min-height: 290px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    padding: 24px;
}

.empty-icon {
    width: 58px;
    height: 58px;
    border-radius: 16px;
    background: #fff0f7;
    color: #d92368;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 27px;
    margin-bottom: 12px;
}

.empty-title {
    font-size: 15px;
    font-weight: 700;
    color: #282038;
    margin-bottom: 5px;
}

.empty-text {
    font-size: 11px;
    color: #938895;
}

/* ================= DETAIL PANEL ================= */

.sticker-detail {
    background: #ffffff;
    border: 1px solid #f0e1eb;
    border-radius: 14px;
    padding: 13px;
    position: sticky;
    top: 16px;
    box-shadow: 0 4px 16px rgba(180, 100, 150, .05);
}

.detail-empty {
    color: #998e9d;
    font-size: 11px;
    line-height: 1.5;
    text-align: center;
    padding: 36px 10px;
}

.detail-preview {
    width: 100%;
    aspect-ratio: 1 / 1;
    border-radius: 10px;
    border: 1px solid #f0e6ec;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 14px;
    margin-bottom: 12px;
    overflow: hidden;
}

.detail-preview img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
    display: block;
}

.detail-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 10px;
}

.detail-name {
    margin: 0;
    font-size: 15px;
    font-weight: 700;
    color: #1d1630;
    line-height: 1.25;
    word-break: break-word;
}

.detail-badge {
    display: inline-block;
    padding: 3px 9px;
    border-radius: 999px;
    font-size: 9px;
    font-weight: 700;
    flex-shrink: 0;
    background: #ecfdf5;
    color: #059669;
}

.detail-badge.inactive {
    background: #f1f5f9;
    color: #64748b;
}

.detail-meta {
    display: flex;
    flex-direction: column;
    gap: 7px;
    padding: 10px 0;
    border-top: 1px solid #f4eaf0;
    border-bottom: 1px solid #f4eaf0;
    margin-bottom: 12px;
}

.detail-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 10px;
    font-size: 10px;
}

.detail-row-label {
    color: #8c8198;
    flex-shrink: 0;
}

.detail-row-value {
    color: #211a34;
    font-weight: 600;
    text-align: right;
    word-break: break-word;
}

.detail-actions {
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.btn-detail {
    width: 100%;
    height: 35px;
    border: none;
    border-radius: 18px;
    font-family: inherit;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
    transition: .18s;
}

.btn-detail-toggle {
    background: linear-gradient(90deg, #c91e61, #df3976);
    color: #ffffff;
}

.btn-detail-toggle:hover {
    opacity: .92;
}

.btn-detail-delete {
    background: #fff0f4;
    color: #c91e61;
    border: 1px solid #f5ccd9;
}

.btn-detail-delete:hover {
    background: #ffe3eb;
}

/* ================= RESPONSIVE ================= */

@media (max-width: 1150px) {
    .sticker-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

@media (max-width: 900px) {
    .sticker-statistics {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .sticker-content {
        grid-template-columns: 1fr;
    }

    .sticker-detail {
        position: static;
    }
}

@media (max-width: 600px) {
    .sticker-header {
        flex-direction: column;
        align-items: flex-start;
    }

    .sticker-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .filter-area {
        flex-direction: column;
        align-items: flex-start;
    }

    .sort-box {
        width: 100%;
    }
}
</style>

@php
    $firstSticker = $stickers->first();
    $firstActive = $firstSticker ? in_array((string) $firstSticker->status, ['1', 'Aktif'], true) : false;
    $firstImgUrl = $firstSticker ? asset('storage/' . ltrim((string) $firstSticker->gambar, '/')) : '';
@endphp

<div class="sticker-page">

    @if (session('success'))
        <div class="sticker-alert">{{ session('success') }}</div>
    @endif

    {{-- HEADER --}}
    <div class="sticker-header">
        <div class="sticker-title">
            <h1>Kelola Stiker</h1>
            <p>Tambah, atur status, atau hapus stiker untuk digunakan di studio photobooth PovStudio.</p>
        </div>

        <a href="{{ route('stickers.create') }}" class="add-sticker">
            ＋ &nbsp; Tambah Stiker
        </a>
    </div>

    {{-- STATISTIK --}}
    <div class="sticker-statistics">
        <div class="sticker-stat">
            <div class="sticker-stat-top">
                <div class="stat-icon">🖼️</div>
                <div class="stat-title">Total Stiker</div>
            </div>
            <div class="stat-number">{{ $totalStickers ?? 0 }}</div>
        </div>

        <div class="sticker-stat">
            <div class="sticker-stat-top">
                <div class="stat-icon">📚</div>
                <div class="stat-title">Kategori</div>
            </div>
            <div class="stat-number">{{ $totalCategories ?? 0 }}</div>
        </div>

        <div class="sticker-stat">
            <div class="sticker-stat-top">
                <div class="stat-icon">☆</div>
                <div class="stat-title">Stiker Populer</div>
            </div>
            <div class="stat-number is-text" title="{{ $popularSticker?->nama ?? '-' }}">{{ $popularSticker?->nama ?? '-' }}</div>
            <div class="stat-subtitle">paling banyak digunakan</div>
        </div>

        <div class="sticker-stat">
            <div class="sticker-stat-top">
                <div class="stat-icon">✓</div>
                <div class="stat-title">Stiker Aktif</div>
            </div>
            <div class="stat-number">{{ $activeStickers ?? 0 }}</div>
            <div class="stat-subtitle">dari {{ $totalStickers ?? 0 }} stiker</div>
        </div>
    </div>

    {{-- FILTER --}}
    <div class="filter-area">
        <div class="filter-buttons">
            <button
                type="button"
                class="filter-button active"
                onclick="filterSticker(this, 'all')">
                Semua Stiker
            </button>

            @foreach ($categories as $category)
                <button
                    type="button"
                    class="filter-button"
                    onclick="filterSticker(this, @js($category))">
                    {{ $category }}
                </button>
            @endforeach
        </div>

        <select class="sort-box" id="sortSticker">
            <option value="newest">Urutkan: Terbaru</option>
            <option value="oldest">Urutkan: Terlama</option>
            <option value="popular">Urutkan: Terpopuler</option>
            <option value="name">Urutkan: Nama</option>
        </select>
    </div>

    {{-- CONTENT --}}
    <div class="sticker-content">

        {{-- GRID STIKER --}}
        <div class="sticker-grid" id="stickerGrid">
            @forelse ($stickers as $index => $sticker)
                @php
                    $isActive = in_array((string) $sticker->status, ['1', 'Aktif'], true);
                    $imgUrl = asset('storage/' . ltrim((string) $sticker->gambar, '/'));
                    $createdTs = optional($sticker->created_at)->timestamp ?? 0;
                    $createdLabel = optional($sticker->created_at)->format('d M Y') ?? '-';
                    $usage = (int) ($sticker->penggunaan ?? 0);
                @endphp

                <div
                    class="sticker-card {{ $index === 0 ? 'selected' : '' }}"
                    data-id="{{ $sticker->id }}"
                    data-name="{{ $sticker->nama }}"
                    data-category="{{ $sticker->kategori }}"
                    data-usage="{{ $usage }}"
                    data-created-ts="{{ $createdTs }}"
                    data-created-label="{{ $createdLabel }}"
                    data-status="{{ $isActive ? 'Aktif' : 'Nonaktif' }}"
                    data-active="{{ $isActive ? '1' : '0' }}"
                    data-description="{{ $sticker->deskripsi ?: '-' }}"
                    data-tag="{{ $sticker->tag ?: '-' }}"
                    data-image="{{ $imgUrl }}"
                    data-toggle-url="{{ route('stickers.toggle', $sticker) }}"
                    data-delete-url="{{ route('stickers.destroy', $sticker) }}"
                    onclick="selectSticker(this)">

                    <div class="sticker-thumb checker-bg">
                        <span class="sticker-status-dot {{ $isActive ? '' : 'inactive' }}" title="{{ $isActive ? 'Aktif' : 'Nonaktif' }}"></span>
                        <img src="{{ $imgUrl }}" alt="{{ $sticker->nama }}" loading="lazy">
                    </div>

                    <div class="sticker-card-name" title="{{ $sticker->nama }}">{{ $sticker->nama }}</div>

                    <div class="sticker-card-meta">
                        <span class="sticker-pill" title="{{ $sticker->kategori }}">{{ $sticker->kategori }}</span>
                        <span class="sticker-usage">{{ $usage }} pakai</span>
                    </div>

                    <div class="sticker-card-footer" onclick="event.stopPropagation()">
                        <span class="toggle-label">{{ $isActive ? 'Aktif' : 'Nonaktif' }}</span>
                        <form method="POST" action="{{ route('stickers.toggle', $sticker) }}">
                            @csrf
                            @method('PATCH')
                            <button
                                type="submit"
                                class="toggle-switch {{ $isActive ? 'is-on' : '' }}"
                                aria-label="Ubah status {{ $sticker->nama }}"
                                title="{{ $isActive ? 'Nonaktifkan stiker' : 'Aktifkan stiker' }}">
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="sticker-empty">
                    <div class="empty-icon">🖼️</div>
                    <div class="empty-title">Belum ada stiker</div>
                    <div class="empty-text">Silakan tambahkan stiker pertama untuk photobooth PovStudio.</div>
                </div>
            @endforelse

            <div class="sticker-empty" id="stickerFilterEmpty" style="display: none;">
                <div class="empty-icon">🔎</div>
                <div class="empty-title">Tidak ada stiker di kategori ini</div>
                <div class="empty-text">Pilih kategori lain atau tambahkan stiker baru.</div>
            </div>
        </div>

        {{-- DETAIL KANAN --}}
        <div class="sticker-detail">
            @if ($firstSticker)
                <div class="detail-preview checker-bg">
                    <img id="detailImage" src="{{ $firstImgUrl }}" alt="{{ $firstSticker->nama }}">
                </div>

                <div class="detail-head">
                    <h2 class="detail-name" id="detailName">{{ $firstSticker->nama }}</h2>
                    <span class="detail-badge {{ $firstActive ? '' : 'inactive' }}" id="detailBadge">
                        {{ $firstActive ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>

                <div class="detail-meta">
                    <div class="detail-row">
                        <span class="detail-row-label">Kategori</span>
                        <span class="detail-row-value" id="detailCategory">{{ $firstSticker->kategori }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-row-label">Tanggal Dibuat</span>
                        <span class="detail-row-value" id="detailDate">{{ optional($firstSticker->created_at)->format('d M Y') ?? '-' }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-row-label">Total Penggunaan</span>
                        <span class="detail-row-value" id="detailUsage">{{ (int) ($firstSticker->penggunaan ?? 0) }} kali</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-row-label">Deskripsi</span>
                        <span class="detail-row-value" id="detailDesc">{{ $firstSticker->deskripsi ?: '-' }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-row-label">Tag</span>
                        <span class="detail-row-value" id="detailTag">{{ $firstSticker->tag ?: '-' }}</span>
                    </div>
                </div>

                <div class="detail-actions">
                    <form id="detailToggleForm" method="POST" action="{{ route('stickers.toggle', $firstSticker) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn-detail btn-detail-toggle" id="detailToggleBtn">
                            {{ $firstActive ? 'Nonaktifkan Stiker' : 'Aktifkan Stiker' }}
                        </button>
                    </form>

                    <form
                        id="detailDeleteForm"
                        method="POST"
                        action="{{ route('stickers.destroy', $firstSticker) }}"
                        onsubmit="return confirm('Yakin ingin menghapus stiker ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-detail btn-detail-delete">
                            Hapus Stiker
                        </button>
                    </form>
                </div>
            @else
                <div class="detail-empty">
                    <div style="font-size: 28px; margin-bottom: 7px;">😊</div>
                    Belum ada stiker.
                </div>
            @endif
        </div>

    </div>
</div>

<script>
function selectSticker(card) {
    if (!card) return;

    document.querySelectorAll('.sticker-card').forEach(function (item) {
        item.classList.remove('selected');
    });
    card.classList.add('selected');

    const img = document.getElementById('detailImage');
    const name = document.getElementById('detailName');
    const badge = document.getElementById('detailBadge');
    const category = document.getElementById('detailCategory');
    const date = document.getElementById('detailDate');
    const usage = document.getElementById('detailUsage');
    const desc = document.getElementById('detailDesc');
    const tag = document.getElementById('detailTag');
    const toggleForm = document.getElementById('detailToggleForm');
    const toggleBtn = document.getElementById('detailToggleBtn');
    const deleteForm = document.getElementById('detailDeleteForm');

    if (!img || !name || !badge) return;

    const isActive = card.dataset.active === '1';

    img.src = card.dataset.image || '';
    img.alt = card.dataset.name || 'Stiker';
    name.textContent = card.dataset.name || '-';
    badge.textContent = card.dataset.status || (isActive ? 'Aktif' : 'Nonaktif');
    badge.classList.toggle('inactive', !isActive);

    if (category) category.textContent = card.dataset.category || '-';
    if (date) date.textContent = card.dataset.createdLabel || '-';
    if (usage) usage.textContent = (card.dataset.usage || '0') + ' kali';
    if (desc) desc.textContent = card.dataset.description || '-';
    if (tag) tag.textContent = card.dataset.tag || '-';

    if (toggleForm && card.dataset.toggleUrl) {
        toggleForm.action = card.dataset.toggleUrl;
    }
    if (toggleBtn) {
        toggleBtn.textContent = isActive ? 'Nonaktifkan Stiker' : 'Aktifkan Stiker';
    }
    if (deleteForm && card.dataset.deleteUrl) {
        deleteForm.action = card.dataset.deleteUrl;
    }
}

function filterSticker(button, category) {
    document.querySelectorAll('.filter-button').forEach(function (item) {
        item.classList.remove('active');
    });
    button.classList.add('active');

    const target = (category || 'all').toLowerCase();
    const cards = document.querySelectorAll('.sticker-card');
    let visibleCount = 0;

    cards.forEach(function (card) {
        const cardCat = (card.dataset.category || '').toLowerCase();
        const match = target === 'all' || cardCat === target;
        card.style.display = match ? '' : 'none';
        if (match) visibleCount++;
    });

    const emptyNotice = document.getElementById('stickerFilterEmpty');
    if (emptyNotice) {
        emptyNotice.style.display = cards.length > 0 && visibleCount === 0 ? 'flex' : 'none';
    }
}

const sortSelect = document.getElementById('sortSticker');
if (sortSelect) {
    sortSelect.addEventListener('change', function () {
        const grid = document.getElementById('stickerGrid');
        if (!grid) return;

        const cards = Array.from(grid.querySelectorAll('.sticker-card'));
        const mode = this.value;

        cards.sort(function (a, b) {
            if (mode === 'oldest') {
                return Number(a.dataset.createdTs || 0) - Number(b.dataset.createdTs || 0);
            }
            if (mode === 'popular') {
                return Number(b.dataset.usage || 0) - Number(a.dataset.usage || 0);
            }
            if (mode === 'name') {
                return (a.dataset.name || '').localeCompare(b.dataset.name || '', 'id');
            }
            return Number(b.dataset.createdTs || 0) - Number(a.dataset.createdTs || 0);
        });

        const emptyNotice = document.getElementById('stickerFilterEmpty');
        cards.forEach(function (card) {
            if (emptyNotice) {
                grid.insertBefore(card, emptyNotice);
            } else {
                grid.appendChild(card);
            }
        });
    });
}
</script>

@endsection
