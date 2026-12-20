<?php

use App\Http\Controllers\Api\PembayaranController;
use App\Http\Controllers\Api\PemesananController;
use App\Http\Controllers\ApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('register', [ApiController::class, 'register'])->middleware('throttle:login');
    Route::post('login', [ApiController::class, 'login'])->middleware('throttle:login');

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('me', [ApiController::class, 'me']);
        Route::post('logout', [ApiController::class, 'logout']);
    });
});

Route::get('olahraga', [ApiController::class, 'olahraga']);
Route::get('lapangan', [ApiController::class, 'lapangan']);
Route::get('dashboard', [ApiController::class, 'dashboard'])->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('pemesanan', [PemesananController::class, 'index']);
    Route::post('pemesanan', [PemesananController::class, 'store']);
    Route::post('pemesanan/{pemesanan}/batal', [PemesananController::class, 'batal']);
    Route::post('pemesanan/{pemesanan}/pembayaran', [PembayaranController::class, 'bayar']);
});
