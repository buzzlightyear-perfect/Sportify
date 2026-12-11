<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\LapanganController;
use App\Http\Controllers\Api\OlahragaController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register'])->middleware('throttle:login');
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:login');

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
    });
});

Route::get('olahraga', [OlahragaController::class, 'index']);
Route::get('lapangan', [LapanganController::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('dashboard', DashboardController::class);
});
