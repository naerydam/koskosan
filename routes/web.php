<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\RegistrasiController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\PenyewaController;
use App\Http\Controllers\TagihanController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\KeluhanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\BerandaPenyewaController;

// ========================================
// HALAMAN UMUM
// ========================================

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/registrasi', [RegistrasiController::class, 'index']);
Route::post('/registrasi', [RegistrasiController::class, 'store']);

Route::get('/login', [LoginController::class, 'index']);
Route::post('/login', [LoginController::class, 'authenticate']);

// Logout hanya untuk pengguna yang sudah login
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('role:admin,penyewa');


// ========================================
// HALAMAN ADMIN
// ========================================

Route::middleware('role:admin')->prefix('admin')->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index']);

    // Data Kamar
    Route::get('/kamar', [KamarController::class, 'index']);
    Route::get('/kamar/create', [KamarController::class, 'create']);
    Route::post('/kamar', [KamarController::class, 'store']);
    Route::get('/kamar/{id}/edit', [KamarController::class, 'edit']);
    Route::put('/kamar/{id}', [KamarController::class, 'update']);
    Route::delete('/kamar/{id}', [KamarController::class, 'destroy']);

    // Data Penyewa
    Route::get('/penyewa', [PenyewaController::class, 'index']);
    Route::get('/penyewa/{id}/edit', [PenyewaController::class, 'edit']);
    Route::put('/penyewa/{id}', [PenyewaController::class, 'update']);
    Route::delete('/penyewa/{id}', [PenyewaController::class, 'destroy']);

    // Data Tagihan
    Route::get('/tagihan', [TagihanController::class, 'index']);
    Route::get('/tagihan/create', [TagihanController::class, 'create']);
    Route::post('/tagihan', [TagihanController::class, 'store']);
    Route::get('/tagihan/{id}/edit', [TagihanController::class, 'edit']);
    Route::put('/tagihan/{id}', [TagihanController::class, 'update']);
    Route::delete('/tagihan/{id}', [TagihanController::class, 'destroy']);

    // Data Pembayaran
    Route::get('/pembayaran', [PembayaranController::class, 'index']);
    Route::post('/pembayaran/{id}/verifikasi', [PembayaranController::class, 'verifikasi']);
    Route::post('/pembayaran/{id}/tolak', [PembayaranController::class, 'tolak']);

    // Data Keluhan
    Route::get('/keluhan', [KeluhanController::class, 'index']);
    Route::get('/keluhan/{id}', [KeluhanController::class, 'show']);
    Route::put('/keluhan/{id}', [KeluhanController::class, 'update']);
    Route::delete('/keluhan/{id}', [KeluhanController::class, 'destroy']);

    // Laporan
    Route::get('/laporan', [LaporanController::class, 'index']);
    Route::get('/laporan/filter', [LaporanController::class, 'filter']);
    Route::get('/laporan/cetak', [LaporanController::class, 'cetak']);
});


// ========================================
// HALAMAN PENYEWA
// ========================================

Route::middleware('role:penyewa')->prefix('penyewa')->group(function () {

    // Beranda
    Route::get('/beranda', [BerandaPenyewaController::class, 'index']);

    // Tagihan
    Route::get('/tagihan', [TagihanController::class, 'penyewa']);

    // Upload Bukti Pembayaran
    Route::get('/upload-bukti', [PembayaranController::class, 'upload']);
    Route::post('/upload-bukti', [PembayaranController::class, 'store']);

    // Keluhan
    Route::get('/keluhan', [KeluhanController::class, 'penyewa']);
    Route::post('/keluhan', [KeluhanController::class, 'store']);

    // Profil
    Route::get('/profil', [ProfilController::class, 'index']);
    Route::put('/profil', [ProfilController::class, 'update']);
    Route::put('/profil/password', [ProfilController::class, 'updatePassword']);
});
