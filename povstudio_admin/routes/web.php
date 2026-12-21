<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrameController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StickerController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicDownloadController;
use App\Http\Controllers\PhotographyPackageController;
use App\Http\Controllers\MobileBookingAdminController;

// ==========================================
// HALAMAN UTAMA
// ==========================================

Route::get('/download/{sessionCode}', [PublicDownloadController::class, 'show'])
    ->name('download.show');

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// ==========================================
// AUTH
// ==========================================

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:login')
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');
// ==========================================
// GOOGLE LOGIN
// ==========================================



// ==========================================
// HALAMAN YANG HARUS LOGIN
// ==========================================

Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('frames', FrameController::class);
    Route::get('/packages', [PhotographyPackageController::class, 'index'])->name('packages.index');
    Route::post('/packages', [PhotographyPackageController::class, 'store'])->name('packages.store');
    Route::put('/packages/{package}', [PhotographyPackageController::class, 'update'])->name('packages.update');
    Route::patch('/packages/{package}/toggle', [PhotographyPackageController::class, 'toggle'])->name('packages.toggle');
    Route::delete('/packages/{package}', [PhotographyPackageController::class, 'destroy'])->name('packages.destroy');
    Route::get('/photo-bookings', [MobileBookingAdminController::class, 'index'])->name('photo-bookings.index');
    Route::patch('/photo-bookings/{booking}', [MobileBookingAdminController::class, 'update'])->name('photo-bookings.update');

    Route::get('/stickers', [StickerController::class, 'index'])
        ->name('stickers.index');

    Route::get('/stickers/create', [StickerController::class, 'create'])
        ->name('stickers.create');

    Route::post('/stickers', [StickerController::class, 'store'])
        ->name('stickers.store');

    Route::patch('/stickers/{sticker}/toggle', [StickerController::class, 'toggle'])
        ->name('stickers.toggle');

    Route::delete('/stickers/{sticker}', [StickerController::class, 'destroy'])
        ->name('stickers.destroy');

    Route::resource('users', UserController::class)->except(['show']);
});
