<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KayuController;
use App\Http\Controllers\LupaSandiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Hanya untuk yang belum login.
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'formLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
    Route::get('/daftar', [AuthController::class, 'formDaftar'])->name('daftar');
    Route::post('/daftar', [AuthController::class, 'daftar'])->middleware('throttle:daftar');
    Route::get('/lupa-sandi', [LupaSandiController::class, 'formLupa'])->name('password.request');
    Route::post('/lupa-sandi', [LupaSandiController::class, 'kirim'])->middleware('throttle:lupa-sandi')->name('password.email');
    Route::get('/reset-sandi/{token}', [LupaSandiController::class, 'formReset'])->name('password.reset');
    Route::post('/reset-sandi', [LupaSandiController::class, 'reset'])->middleware('throttle:lupa-sandi')->name('password.update');
});

// Wajib login; selain itu dialihkan ke halaman login.
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('kayu', KayuController::class)
        ->parameters(['kayu' => 'kayu'])
        ->except('show')
        ->whereNumber('kayu')
        ->middlewareFor(['store', 'update', 'destroy'], 'throttle:ubah-data');
});
