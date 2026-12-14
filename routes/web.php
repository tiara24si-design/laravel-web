
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LabController;
use App\Http\Controllers\AuthController;

// Halaman Login
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard Mahasiswa
Route::get('/mahasiswa/dashboard', [LabController::class, 'dashboard'])
    ->name('mahasiswa.dashboard');

// Dashboard Utama
Route::get('/dashboard', [LabController::class, 'dashboard'])
    ->name('dashboard');

// Halaman Laboratorium
Route::get('/laboratorium', [LabController::class, 'laboratorium'])
    ->name('laboratorium');

Route::get('/laboratorium/{id}', [LabController::class, 'detailLaboratorium'])
    ->name('laboratorium.detail');

// Reservasi
Route::get('/reservasi', [LabController::class, 'reservasi'])
    ->name('reservasi');

Route::post('/reservasi', [LabController::class, 'storeReservasi'])
    ->name('reservasi.store');

// Riwayat
Route::get('/riwayat-reservasi', [LabController::class, 'riwayat'])
    ->name('riwayat');
