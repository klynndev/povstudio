@extends('layouts.admin')

@section('title', 'Paket Sesi Foto - PovStudio')

@section('content')

<style>
.pkg-page * {
    box-sizing: border-box;
}

.pkg-page {
    padding: 20px 16px 36px;
    background: #fff8fc;
    min-height: calc(100vh - 72px);
    color: #211a34;
}

.pkg-alert {
    margin-bottom: 14px;
    padding: 11px 15px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
}

.pkg-alert-success {
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
    color: #065f46;
}

.pkg-alert-error {
    background: #fff1f2;
    border: 1px solid #fecdd3;
    color: #be123c;
}

/* ================= HEADER ================= */

.pkg-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 17px;
}

.pkg-header-left h1 {
    margin: 0;
    font-size: 27px;
    line-height: 1.1;
    color: #171326;
    font-weight: 700;
}

.pkg-header-left p {
    margin: 5px 0 0;
    color: #8c8198;
    font-size: 12px;
}

.btn-pink-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    height: 38px;
    padding: 0 20px;
    border: none;
    background: linear-gradient(90deg, #c91e61, #df3976);
    color: #ffffff;
    text-decoration: none;
    border-radius: 22px;
    font-family: inherit;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 6px 16px rgba(210, 35, 100, .18);
    transition: .2s;
    flex-shrink: 0;
}

.btn-pink-primary:hover {
    opacity: .94;
    transform: translateY(-1px);
}

.btn-pink-soft {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 33px;
    padding: 0 15px;
    border: 1px solid #f0d7e3;
    background: #fff4f9;
    color: #c91e61;
    border-radius: 18px;
    font-family: inherit;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    transition: .18s;
}

.btn-pink-soft:hover {
    background: #ffe6f1;
    border-color: #e4a9c5;
}

.btn-danger-soft {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 33px;
    padding: 0 15px;
    border: 1px solid #f5ccd9;
    background: #fff0f4;
    color: #be123c;
    border-radius: 18px;
    font-family: inherit;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    transition: .18s;
}

.btn-danger-soft:hover {
    background: #ffe1e9;
}

/* ================= STAT CARDS ================= */

.pkg-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 16px;
}

.pkg-stat {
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

.pkg-stat-top {
    display: flex;
    align-items: center;
    gap: 9px;
}

.pkg-stat-icon {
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

.pkg-stat-label {
    color: #777080;
    font-size: 10px;
    font-weight: 500;
}

.pkg-stat-value {
    margin: 4px 0 0 41px;
    color: #211a34;
    font-size: 20px;
    line-height: 1.15;
    font-weight: 700;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* ================= CREATE PANEL ================= */

.pkg-create-panel {
    background: #ffffff;
    border: 1px solid #f0e1eb;
    border-radius: 16px;
    padding: 20px;
    margin-bottom: 18px;
    box-shadow: 0 5px 18px rgba(180, 100, 150, .05);
}

.pkg-create-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 14px;
    padding-bottom: 11px;
    border-bottom: 1px solid #f5eaf0;
}

.pkg-create-head h2 {
    margin: 0;
    font-size: 16px;
    font-weight: 700;
    color: #1e1730;
}

.pkg-create-head span {
    font-size: 11px;
    color: #8c8198;
}

.pkg-form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
}

.pkg-field {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.pkg-field.full {
    grid-column: 1 / -1;
}

.pkg-field label {
    font-size: 11px;
    font-weight: 600;
    color: #5b4f68;
}

.pkg-input,
.pkg-textarea {
    width: 100%;
    border: 1px solid #e9dbe4;
    background: #fffbfd;
    border-radius: 11px;
    padding: 10px 12px;
    font-family: inherit;
    font-size: 12px;
    color: #211a34;
    outline: none;
    transition: border-color .18s, box-shadow .18s, background .18s;
}

.pkg-input:focus,
.pkg-textarea:focus {
    background: #ffffff;
    border-color: #d52969;
    box-shadow: 0 0 0 3px rgba(213, 41, 105, .1);
}

.pkg-textarea {
    resize: vertical;
    min-height: 70px;
}

.pkg-form-footer {
    grid-column: 1 / -1;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    padding-top: 6px;
}

.pkg-checkbox {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
    font-weight: 500;
    color: #4f445c;
    cursor: pointer;
}

.pkg-checkbox input[type="checkbox"] {
    width: 16px;
    height: 16px;
    accent-color: #d52969;
    cursor: pointer;
}

/* ================= FILTER BAR ================= */

.pkg-filter-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-bottom: 13px;
    flex-wrap: wrap;
}

.pkg-filter-pills {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
}

.pkg-filter-btn {
    border: 1px solid #eee5ed;
    background: #ffffff;
    color: #62576d;
    padding: 7px 14px;
    border-radius: 18px;
    font-family: inherit;
    font-size: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: .18s;
}

.pkg-filter-btn:hover {
    border-color: #d52969;
    color: #d52969;
}

.pkg-filter-btn.active {
    background: #d52969;
    border-color: #d52969;
    color: #ffffff;
}

.pkg-section-title {
    font-size: 11px;
    font-weight: 600;
    color: #8c8198;
}

/* ================= PACKAGE CARDS ================= */

.pkg-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
}

.pkg-card {
    background: #ffffff;
    border: 1px solid #f0e1eb;
    border-radius: 16px;
    padding: 18px;
    box-shadow: 0 4px 14px rgba(180, 100, 150, .04);
    display: flex;
    flex-direction: column;
    gap: 12px;
    transition: border-color .18s, box-shadow .18s;
}

.pkg-card:hover {
    border-color: #e6b4cb;
    box-shadow: 0 8px 22px rgba(201, 30, 97, .07);
}

.pkg-card-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 10px;
}

.pkg-card-title-wrap {
    min-width: 0;
}

.pkg-card-name {
    margin: 0;
    font-size: 17px;
    font-weight: 700;
    color: #1c152e;
    line-height: 1.25;
}

.pkg-price-badge {
    display: inline-block;
    margin-top: 6px;
    padding: 4px 11px;
    border-radius: 999px;
    background: linear-gradient(90deg, #fff0f7, #fce7f3);
    border: 1px solid #f5cde0;
    color: #c91e61;
    font-size: 12px;
    font-weight: 700;
}

.pkg-card-status {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
}

.pkg-status-badge {
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 10px;
    font-weight: 700;
    background: #ecfdf5;
    color: #059669;
}

.pkg-status-badge.inactive {
    background: #f1f5f9;
    color: #64748b;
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

.pkg-meta-pills {
    display: flex;
    align-items: center;
    gap: 7px;
    flex-wrap: wrap;
}

.pkg-meta-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 999px;
    background: #f9f3f7;
    border: 1px solid #f0e3eb;
    color: #5b4f68;
    font-size: 10px;
    font-weight: 600;
}

.pkg-desc {
    margin: 0;
    font-size: 12px;
    line-height: 1.55;
    color: #6c6075;
}

.pkg-features {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}

.pkg-feature-chip {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 999px;
    background: #fff8fb;
    border: 1px dashed #ebd0de;
    color: #7c3558;
    font-size: 10px;
    font-weight: 500;
}

.pkg-card-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
    padding-top: 10px;
    border-top: 1px solid #f6edf2;
    margin-top: auto;
}

.pkg-edit-panel {
    margin-top: 6px;
    padding-top: 14px;
    border-top: 1px dashed #edd9e4;
}

/* ================= EMPTY STATE ================= */

.pkg-empty {
    grid-column: 1 / -1;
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

.pkg-empty-icon {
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

.pkg-empty h3 {
    margin: 0 0 5px;
    font-size: 15px;
    color: #211a34;
}

.pkg-empty p {
    margin: 0;
    font-size: 12px;
    color: #8c8198;
}

/* ================= RESPONSIVE ================= */

@media (max-width: 1050px) {
    .pkg-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 850px) {
    .pkg-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 600px) {
    .pkg-header {
        flex-direction: column;
        align-items: flex-start;
    }

    .pkg-form-grid {
        grid-template-columns: 1fr;
    }
}
</style>

@php
    $totalPackages = $packages->count();
    $activePackages = $packages->where('is_active', true)->count();
    $minPrice = $totalPackages > 0 ? $packages->min('price') : 0;
    $avgPhotos = $totalPackages > 0 ? (int) round($packages->avg('photo_count')) : 0;
    $openCreate = $errors->any() || $packages->isEmpty();
@endphp

<div class="pkg-page">

    @if (session('success'))
        <div class="pkg-alert pkg-alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="pkg-alert pkg-alert-error">{{ $errors->first() }}</div>
    @endif

    {{-- HEADER --}}
    <div class="pkg-header">
        <div class="pkg-header-left">
            <h1>Paket Sesi Foto</h1>
            <p>Daftar paket ini tampil dan dibagikan langsung ke aplikasi POVSTUDIO Mobile.</p>
        </div>

        <button type="button" class="btn-pink-primary" onclick="toggleCreatePackage()">
            ＋ &nbsp; Tambah Paket
        </button>
    </div>

    {{-- STATISTIK --}}
    <div class="pkg-stats">
        <div class="pkg-stat">
            <div class="pkg-stat-top">
                <div class="pkg-stat-icon">📦</div>
                <div class="pkg-stat-label">Total Paket</div>
            </div>
            <div class="pkg-stat-value">{{ $totalPackages }}</div>
        </div>

        <div class="pkg-stat">
            <div class="pkg-stat-top">
                <div class="pkg-stat-icon">✓</div>
                <div class="pkg-stat-label">Paket Aktif</div>
            </div>
            <div class="pkg-stat-value">{{ $activePackages }}</div>
        </div>

        <div class="pkg-stat">
            <div class="pkg-stat-top">
                <div class="pkg-stat-icon">🏷️</div>
                <div class="pkg-stat-label">Harga Mulai</div>
            </div>
            <div class="pkg-stat-value">Rp{{ number_format($minPrice, 0, ',', '.') }}</div>
        </div>

        <div class="pkg-stat">
            <div class="pkg-stat-top">
                <div class="pkg-stat-icon">📷</div>
                <div class="pkg-stat-label">Rata-rata Foto</div>
            </div>
            <div class="pkg-stat-value">{{ $avgPhotos }} foto</div>
        </div>
    </div>

    {{-- PANEL TAMBAH PAKET --}}
    <section class="pkg-create-panel" id="createPackagePanel" style="{{ $openCreate ? '' : 'display: none;' }}">
        <div class="pkg-create-head">
            <div>
                <h2>Tambah Paket Baru</h2>
                <span>Lengkapi detail paket agar langsung muncul di aplikasi mobile.</span>
            </div>
            @if (!$packages->isEmpty())
                <button type="button" class="btn-pink-soft" onclick="toggleCreatePackage()">Tutup</button>
            @endif
        </div>

        <form method="POST" action="{{ route('packages.store') }}" class="pkg-form-grid">
            @csrf

            <div class="pkg-field">
                <label>Nama Paket</label>
                <input class="pkg-input" name="name" value="{{ old('name') }}" placeholder="Contoh: Portrait Signature" required maxlength="120">
            </div>

            <div class="pkg-field">
                <label>Harga (Rupiah)</label>
                <input class="pkg-input" name="price" type="number" min="0" value="{{ old('price') }}" placeholder="Contoh: 15000" required>
            </div>

            <div class="pkg-field">
                <label>Durasi (Menit)</label>
                <input class="pkg-input" name="duration_minutes" type="number" min="1" value="{{ old('duration_minutes', 15) }}" required>
            </div>

            <div class="pkg-field">
                <label>Jumlah Foto</label>
                <input class="pkg-input" name="photo_count" type="number" min="0" value="{{ old('photo_count', 8) }}" required>
            </div>

            <div class="pkg-field full">
                <label>Deskripsi</label>
                <textarea class="pkg-textarea" name="description" rows="2" placeholder="Jelaskan keunggulan paket ini secara singkat..." required>{{ old('description') }}</textarea>
            </div>

            <div class="pkg-field full">
                <label>Fitur (satu fitur per baris)</label>
                <textarea class="pkg-textarea" name="features_text" rows="3" placeholder="Makeup touch-up&#10;8 foto retouch">{{ old('features_text') }}</textarea>
            </div>

            <div class="pkg-form-footer">
                <label class="pkg-checkbox">
                    <input type="checkbox" name="is_active" value="1" checked>
                    Tampilkan di aplikasi mobile
                </label>

                <button type="submit" class="btn-pink-primary">
                    Simpan Paket
                </button>
            </div>
        </form>
    </section>

    {{-- FILTER --}}
    <div class="pkg-filter-bar">
        <div class="pkg-filter-pills">
            <button type="button" class="pkg-filter-btn active" onclick="filterPackages(this, 'all')">
                Semua Paket ({{ $totalPackages }})
            </button>
            <button type="button" class="pkg-filter-btn" onclick="filterPackages(this, '1')">
                Aktif ({{ $activePackages }})
            </button>
            <button type="button" class="pkg-filter-btn" onclick="filterPackages(this, '0')">
                Nonaktif ({{ max(0, $totalPackages - $activePackages) }})
            </button>
        </div>

        <span class="pkg-section-title">Klik "Edit Paket" untuk mengubah detail</span>
    </div>

    {{-- DAFTAR PAKET --}}
    <div class="pkg-grid" id="packageGrid">
        @forelse ($packages as $package)
            @php
                $features = json_decode($package->features ?: '[]', true) ?: [];
                $isActive = (bool) $package->is_active;
            @endphp

            <article class="pkg-card" data-active="{{ $isActive ? '1' : '0' }}">
                <div class="pkg-card-top">
                    <div class="pkg-card-title-wrap">
                        <h3 class="pkg-card-name">{{ $package->name }}</h3>
                        <span class="pkg-price-badge">Rp{{ number_format($package->price, 0, ',', '.') }}</span>
                    </div>

                    <div class="pkg-card-status">
                        <span class="pkg-status-badge {{ $isActive ? '' : 'inactive' }}">
                            {{ $isActive ? 'Aktif' : 'Nonaktif' }}
                        </span>
                        <form method="POST" action="{{ route('packages.toggle', $package->id) }}">
                            @csrf
                            @method('PATCH')
                            <button
                                type="submit"
                                class="toggle-switch {{ $isActive ? 'is-on' : '' }}"
                                aria-label="Ubah status {{ $package->name }}"
                                title="{{ $isActive ? 'Nonaktifkan paket' : 'Aktifkan paket' }}">
                            </button>
                        </form>
                    </div>
                </div>

                <div class="pkg-meta-pills">
                    <span class="pkg-meta-pill">⏱ {{ $package->duration_minutes }} menit</span>
                    <span class="pkg-meta-pill">📸 {{ $package->photo_count }} foto</span>
                </div>

                <p class="pkg-desc">{{ $package->description }}</p>

                @if (count($features) > 0)
                    <div class="pkg-features">
                        @foreach ($features as $feature)
                            <span class="pkg-feature-chip">✦ {{ $feature }}</span>
                        @endforeach
                    </div>
                @endif

                <div class="pkg-card-actions">
                    <button type="button" class="btn-pink-soft" onclick="toggleEditPackage({{ $package->id }})">
                        ✎ &nbsp; Edit Paket
                    </button>

                    <form method="POST" action="{{ route('packages.destroy', $package->id) }}" onsubmit="return confirm('Arsipkan paket ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger-soft">
                            Arsipkan
                        </button>
                    </form>
                </div>

                {{-- FORM EDIT INLINE --}}
                <div class="pkg-edit-panel" id="editPackage-{{ $package->id }}" style="display: none;">
                    <form method="POST" action="{{ route('packages.update', $package->id) }}" class="pkg-form-grid">
                        @csrf
                        @method('PUT')

                        <div class="pkg-field">
                            <label>Nama</label>
                            <input class="pkg-input" name="name" value="{{ $package->name }}" required maxlength="120">
                        </div>

                        <div class="pkg-field">
                            <label>Harga (Rupiah)</label>
                            <input class="pkg-input" name="price" type="number" min="0" value="{{ $package->price }}" required>
                        </div>

                        <div class="pkg-field">
                            <label>Durasi (Menit)</label>
                            <input class="pkg-input" name="duration_minutes" type="number" min="1" value="{{ $package->duration_minutes }}" required>
                        </div>

                        <div class="pkg-field">
                            <label>Jumlah Foto</label>
                            <input class="pkg-input" name="photo_count" type="number" min="0" value="{{ $package->photo_count }}" required>
                        </div>

                        <div class="pkg-field full">
                            <label>Deskripsi</label>
                            <textarea class="pkg-textarea" name="description" rows="2" required>{{ $package->description }}</textarea>
                        </div>

                        <div class="pkg-field full">
                            <label>Fitur (satu fitur per baris)</label>
                            <textarea class="pkg-textarea" name="features_text" rows="2">{{ implode("\n", $features) }}</textarea>
                        </div>

                        <div class="pkg-form-footer">
                            <label class="pkg-checkbox">
                                <input type="checkbox" name="is_active" value="1" @checked($isActive)>
                                Tampilkan di aplikasi mobile
                            </label>

                            <div style="display: flex; gap: 8px;">
                                <button type="button" class="btn-pink-soft" onclick="toggleEditPackage({{ $package->id }})">Batal</button>
                                <button type="submit" class="btn-pink-primary">Simpan Perubahan</button>
                            </div>
                        </div>
                    </form>
                </div>
            </article>
        @empty
            <div class="pkg-empty">
                <div class="pkg-empty-icon">📦</div>
                <h3>Belum ada paket sesi foto</h3>
                <p>Tambahkan paket di formulir atas agar langsung tampil di aplikasi mobile.</p>
            </div>
        @endforelse

        <div class="pkg-empty" id="pkgFilterEmpty" style="display: none;">
            <div class="pkg-empty-icon">🔎</div>
            <h3>Tidak ada paket pada filter ini</h3>
            <p>Pilih tab status lain untuk melihat daftar paket.</p>
        </div>
    </div>

</div>

<script>
function toggleCreatePackage() {
    const panel = document.getElementById('createPackagePanel');
    if (!panel) return;
    const isHidden = panel.style.display === 'none';
    panel.style.display = isHidden ? '' : 'none';
    if (isHidden) {
        panel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
}

function toggleEditPackage(id) {
    const panel = document.getElementById('editPackage-' + id);
    if (!panel) return;
    panel.style.display = panel.style.display === 'none' ? '' : 'none';
}

function filterPackages(button, status) {
    document.querySelectorAll('.pkg-filter-btn').forEach(function (btn) {
        btn.classList.remove('active');
    });
    button.classList.add('active');

    const cards = document.querySelectorAll('.pkg-card');
    let visible = 0;

    cards.forEach(function (card) {
        const match = status === 'all' || card.dataset.active === status;
        card.style.display = match ? '' : 'none';
        if (match) visible++;
    });

    const empty = document.getElementById('pkgFilterEmpty');
    if (empty) {
        empty.style.display = cards.length > 0 && visible === 0 ? 'flex' : 'none';
    }
}
</script>

@endsection
