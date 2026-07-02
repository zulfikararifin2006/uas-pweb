<?php

use App\Http\Controllers\PelangganController;
use App\Http\Controllers\LapanganController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// 2. RUTE UNTUK GUEST (Belum Login)
Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'processLogin'])->name('login.auth');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'storeRegister'])->name('register.store');
});

// 3. RUTE PROTEKSI (Wajib Login)
Route::middleware(['auth'])->group(function () {
    // Aksi Keluar Aplikasi (Ubah ke POST untuk keamanan)
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Cukup Tulis Satu Kali Di Sini Agar Terproteksi Total
    Route::resource('pelanggan', PelangganController::class);
    Route::resource('lapangan', LapanganController::class);
    Route::resource('booking', BookingController::class);
});
