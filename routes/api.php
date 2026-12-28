<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookingTourGuideController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\PenginapanController;
use App\Http\Controllers\Api\TourGuideController;
use App\Http\Controllers\Api\TransaksiController;
use App\Http\Controllers\Api\WisataController;
use Illuminate\Support\Facades\Route;

// ================= AUTENTIKASI WISATAWAN =================
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/profile', [AuthController::class, 'profile']);
        Route::put('/profile', [AuthController::class, 'updateProfile']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });
});

// ================= KATALOG PUBLIK =================
Route::get('/wisata', [WisataController::class, 'index']);
Route::get('/wisata/rekomendasi', [WisataController::class, 'rekomendasi']);
Route::get('/wisata/{id}/ulasan', [WisataController::class, 'ulasan'])->whereNumber('id');
Route::get('/wisata/{id}', [WisataController::class, 'show']);

Route::get('/penginapan', [PenginapanController::class, 'index']);
Route::get('/penginapan/rekomendasi', [PenginapanController::class, 'rekomendasi']);
Route::get('/penginapan/{id}/ketersediaan', [PenginapanController::class, 'ketersediaan']);
Route::get('/penginapan/{id}/ulasan', [PenginapanController::class, 'ulasan'])->whereNumber('id');
Route::get('/penginapan/{id}', [PenginapanController::class, 'show']);

Route::get('/tour-guide', [TourGuideController::class, 'index']);
Route::get('/tour-guide/{id}', [TourGuideController::class, 'show']);

// ================= FITUR WISATAWAN (SANCTUM) =================
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/penginapan/{id}/ulasan', [PenginapanController::class, 'simpanUlasan'])->whereNumber('id');
    Route::post('/wisata/{id}/ulasan', [WisataController::class, 'simpanUlasan'])->whereNumber('id');

    // Keranjang tiket & penginapan
    Route::get('/keranjang', [CartController::class, 'index']);
    Route::post('/keranjang', [CartController::class, 'store']);
    Route::put('/keranjang/{id}', [CartController::class, 'update']);
    Route::delete('/keranjang/{id}', [CartController::class, 'destroy']);

    // Checkout & transaksi gabungan
    Route::post('/checkout', [TransaksiController::class, 'checkout']);
    Route::get('/transaksi', [TransaksiController::class, 'index']);
    Route::get('/transaksi/{id}', [TransaksiController::class, 'show']);
    Route::post('/transaksi/{id}/upload-bukti', [TransaksiController::class, 'uploadBukti']);
    Route::get('/transaksi/{id}/e-tiket', [TransaksiController::class, 'eTiket']);

    // Booking & ulasan tour guide
    Route::get('/booking-tour-guide', [BookingTourGuideController::class, 'index']);
    Route::get('/booking-tour-guide/{id}', [BookingTourGuideController::class, 'show']);
    Route::post('/booking-tour-guide', [BookingTourGuideController::class, 'store']);
    Route::post('/booking-tour-guide/{id}/upload-bukti', [BookingTourGuideController::class, 'uploadBukti']);
    Route::post('/booking-tour-guide/{id}/review', [BookingTourGuideController::class, 'storeReview']);
});
