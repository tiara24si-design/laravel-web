<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\LoginController;

// Halaman Login
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Proses Login
Route::post('/login', [LoginController::class, 'authenticate'])
    ->name('login.process');

// Halaman Dashboard
Route::get('/dashboard', function () {
    return view('auth.dashboard');
})->middleware('auth')->name('dashboard');

// Halaman Reservasi
Route::get('/reservasi', [ReservasiController::class, 'create'])
    ->name('reservasi.create');

Route::post('/reservasi', [ReservasiController::class, 'store'])
    ->name('reservasi.store');

// Riwayat Reservasi
Route::get('/riwayat-reservasi', [ReservasiController::class, 'riwayat'])
    ->name('reservasi.riwayat');
