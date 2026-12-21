<?php

use App\Http\Controllers\Api\ChatController;
use App\Http\Controllers\Api\ConfigController;
use App\Http\Controllers\Api\FrameController;
use App\Http\Controllers\Api\StickerController;
use App\Http\Controllers\Api\MobileCustomerController;
use App\Http\Controllers\Kiosk\OutputController;
use App\Http\Controllers\Kiosk\PhotoController;
use App\Http\Controllers\Kiosk\PrintController;
use App\Http\Controllers\Kiosk\SessionController;
use App\Http\Controllers\Kiosk\ShareController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::get('/packages', [MobileCustomerController::class, 'packages']);
    Route::get('/studio', [MobileCustomerController::class, 'studio']);
    Route::get('/schedules', [MobileCustomerController::class, 'schedules'])->middleware('throttle:120,1');
    Route::post('/auth/register', [MobileCustomerController::class, 'register'])->middleware('throttle:20,1');
    Route::post('/auth/login', [MobileCustomerController::class, 'login'])->middleware('throttle:20,1');
    Route::post('/guest/bookings', [MobileCustomerController::class, 'guestBooking'])->middleware('throttle:60,1');
    Route::middleware('mobile-customer')->group(function (): void {
        Route::get('/me', [MobileCustomerController::class, 'me']);
        Route::patch('/me', [MobileCustomerController::class, 'updateMe']);
        Route::post('/auth/logout', [MobileCustomerController::class, 'logout']);
        Route::get('/bookings', [MobileCustomerController::class, 'bookings']);
        Route::post('/bookings', [MobileCustomerController::class, 'authenticatedBooking']);
        Route::get('/notifications', fn () => response()->json(['data' => []]));
        Route::patch('/notifications/{notification}/read', fn () => response()->json(['message' => 'OK']));
    });
});

Route::middleware('throttle:chat')->prefix('chat')->group(function () {
    Route::get('/', [ChatController::class, 'show']);
    Route::post('/messages', [ChatController::class, 'store']);
    Route::post('/reset', [ChatController::class, 'reset']);
});

Route::middleware('throttle:kiosk')->prefix('kiosk')->group(function () {
    Route::get('/config', [ConfigController::class, 'index']);
    Route::get('/frames', [FrameController::class, 'index']);
    Route::get('/frames/{frame}', [FrameController::class, 'show']);

    Route::get('/stickers', [StickerController::class, 'index']);
    Route::get('/stickers/{sticker}', [StickerController::class, 'show']);

    Route::post('/sessions', [SessionController::class, 'store'])
        ->middleware('throttle:kiosk-heavy');
    Route::patch('/sessions/{session}/status', [SessionController::class, 'updateStatus']);
    Route::post('/sessions/{session}/photos', [PhotoController::class, 'store']);
    Route::get('/sessions/{session}/photos', [PhotoController::class, 'index']);
    Route::post('/sessions/{session}/photos/{photo}/retake', [PhotoController::class, 'retake']);
    Route::put('/sessions/{session}/stickers', [StickerController::class, 'storePlacements']);

    Route::post('/sessions/{session}/render', [OutputController::class, 'render'])
        ->middleware('throttle:kiosk-heavy');
    Route::get('/sessions/{session}/outputs', [OutputController::class, 'index']);

    Route::post('/sessions/{session}/print', [PrintController::class, 'store'])
        ->middleware('throttle:kiosk-heavy');
    Route::patch('/print-jobs/{printLog}', [PrintController::class, 'update']);
    Route::post('/sessions/{session}/share', [ShareController::class, 'store']);

    Route::post('/sessions/{session}/complete', [SessionController::class, 'complete']);
});
