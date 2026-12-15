<?php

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
