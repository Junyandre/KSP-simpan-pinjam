<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\SimpananController;
use App\Http\Controllers\PinjamanController;
use App\Http\Controllers\AngsuranController;
use App\Http\Controllers\LaporanController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    // Halaman Form Login Admin/Petugas
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    // Proses Validasi Authentikasi Login
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::middleware('auth')->group(function () {
    
    // Proses Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard Utama (Menampilkan Ringkasan Total Data)
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD Resource Modul Utama (Otomatis handle URL index, create, store, edit, update, destroy)
    Route::resource('anggota', AnggotaController::class)->parameters([
    'anggota' => 'anggota'
    ]);
    Route::resource('simpanan', SimpananController::class);
    Route::resource('pinjaman', PinjamanController::class);
    Route::resource('angsuran', AngsuranController::class);

    // Fitur Cetak / Cetak Ringkasan Laporan
    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/anggota', [LaporanController::class, 'anggota'])->name('anggota');
        Route::get('/simpanan', [LaporanController::class, 'simpanan'])->name('simpanan');
        Route::get('/pinjaman', [LaporanController::class, 'pinjaman'])->name('pinjaman');
        Route::get('/angsuran', [LaporanController::class, 'angsuran'])->name('angsuran');
    });
    
});
