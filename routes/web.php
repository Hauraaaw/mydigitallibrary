<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\AuthController;

// Rute Login
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rute yang dilindungi middleware
Route::middleware(['auth.custom'])->group(function () {

    // Halaman Utama → langsung ke MyDigitalLibrary
    Route::get('/', [BukuController::class, 'index']);

    // Rute untuk Buku
    Route::resource('buku', BukuController::class);

    // Rute untuk Anggota
    Route::resource('anggota', AnggotaController::class);

    // Rute untuk Peminjaman
    Route::resource('peminjaman', PeminjamanController::class);

    Route::get('peminjaman/{id}/kembali', [PeminjamanController::class, 'kembali'])
        ->name('peminjaman.kembali');

    Route::get('laporan/peminjaman', [PeminjamanController::class, 'laporan'])
        ->name('peminjaman.laporan');
});