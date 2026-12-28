<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthWisatawanController;
use App\Http\Controllers\BookingPenginapanController;
use App\Http\Controllers\BookingTourGuideController;
use App\Http\Controllers\PenginapanController;
use App\Http\Controllers\TourGuideController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\WisataController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Portal Web SIPGAR — Khusus Pengelola & Admin
|--------------------------------------------------------------------------
| Fitur wisatawan (eksplorasi, keranjang, checkout, booking guide, e-tiket,
| dan ulasan) dilayani melalui REST API (/api/*) dan aplikasi Flutter.
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

// ================= VERIFIKASI E-TIKET (QR PUBLIC SIGNED) =================

Route::get('/verifikasi-tiket/{detail}', [TransaksiController::class, 'verifikasiTiket'])
    ->middleware('signed')
    ->name('transaksi.verifikasi-tiket');

// ================= AUTH PORTAL PENGELOLA & ADMIN =================

Route::get('/login', [AuthWisatawanController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthWisatawanController::class, 'login'])->name('login.proses');
Route::get('/register', [AuthWisatawanController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthWisatawanController::class, 'register'])->name('register.proses');
Route::post('/logout', [AuthWisatawanController::class, 'logout'])->name('logout');

// ================= ADMIN =================

Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/transaksi', [TransaksiController::class, 'adminIndex'])->name('transaksi.index');
    Route::post('/transaksi/{id}/konfirmasi', [TransaksiController::class, 'konfirmasi'])->name('transaksi.konfirmasi');

    Route::post('/konfirmasi-tour-guide/{id}', [AdminController::class, 'konfirmasiTourGuide'])->name('tour-guide.konfirmasi');
    Route::post('/konfirmasi/{id}', [AdminController::class, 'konfirmasi'])->name('konfirmasi');
    Route::post('/konfirmasi-penginapan/{id}', [AdminController::class, 'konfirmasiPenginapan'])->name('penginapan.konfirmasi');
});

// ================= PEMILIK WISATA (& ADMIN) =================

Route::middleware(['role:pemilik_wisata,admin'])->prefix('pemilik-wisata')->group(function () {
    Route::get('/', [WisataController::class, 'dashboard'])->name('pemilik-wisata.dashboard');
    Route::get('/tambah', fn () => view('role.tambah-wisata'))->name('wisata.create');
    Route::post('/store', [WisataController::class, 'store'])->name('wisata.store');
    Route::get('/edit/{id}', [WisataController::class, 'edit'])->name('wisata.edit');
    Route::put('/update/{id}', [WisataController::class, 'update'])->name('wisata.update');
    Route::delete('/delete/{id}', [WisataController::class, 'delete'])->name('wisata.delete');
});

// ================= PEMILIK PENGINAPAN (& ADMIN) =================

Route::middleware(['role:pemilik_penginapan,admin'])->prefix('pemilik-penginapan')->group(function () {
    Route::get('/', [PenginapanController::class, 'dashboard'])->name('pemilik-penginapan.dashboard');
    Route::get('/tambah', fn () => view('role.tambah-penginapan'))->name('penginapan.create');
    Route::post('/store', [PenginapanController::class, 'store'])->name('penginapan.store');
    Route::get('/edit/{id}', [PenginapanController::class, 'edit'])->name('penginapan.edit');
    Route::put('/update/{id}', [PenginapanController::class, 'update'])->name('penginapan.update');
    Route::delete('/delete/{id}', [PenginapanController::class, 'delete'])->name('penginapan.delete');
});

// ================= TOUR GUIDE =================

Route::middleware(['role:tour_guide'])->prefix('tour-guide-dashboard')->group(function () {
    Route::get('/', [TourGuideController::class, 'dashboard'])->name('tour-guide.dashboard');
    Route::post('/booking/{id}/selesai', [TourGuideController::class, 'completeBooking'])->name('tour-guide.booking.complete');

    Route::get('/tambah', fn () => view('role.tambah-tour-guide'))->name('tour-guide.create');
    Route::post('/store', [TourGuideController::class, 'store'])->name('tour-guide.store');
    Route::get('/edit/{id}', [TourGuideController::class, 'edit'])->name('tour-guide.edit');
    Route::put('/update/{id}', [TourGuideController::class, 'update'])->name('tourguide.update');
    Route::delete('/delete/{id}', [TourGuideController::class, 'delete'])->name('tourguide.delete');
});

// Bukti booking untuk pengelola/admin
Route::middleware(['role:tour_guide,admin'])->group(function () {
    Route::get('/bukti-booking-penginapan/{id}', [BookingPenginapanController::class, 'bukti'])->name('booking.penginapan.bukti');
    Route::get('/bukti-booking-guide/{id}', [BookingTourGuideController::class, 'bukti'])->name('booking.guide.bukti');
});

Route::get('/rekomendasi-penginapan', [\App\Http\Controllers\RekomendasiPenginapanController::class, 'index'])
    ->name('penginapan.rekomendasi');
