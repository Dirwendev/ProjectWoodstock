<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\KayuController;
use Illuminate\Support\Facades\Route;

// Web service untuk aplikasi Android. Semua alamat diawali /api dan menjawab JSON.
Route::name('api.')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login');
    Route::post('/daftar', [AuthController::class, 'daftar'])->middleware('throttle:daftar')->name('daftar');

    // Wajib mengirim header "Authorization: Bearer <token>".
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [KayuController::class, 'dashboard'])->name('dashboard');
        Route::get('/jenis', [KayuController::class, 'jenis'])->name('jenis');
        Route::apiResource('kayu', KayuController::class)
            ->parameters(['kayu' => 'kayu'])
            ->whereNumber('kayu')
            ->middlewareFor(['store', 'update', 'destroy'], 'throttle:ubah-data');
    });
});
