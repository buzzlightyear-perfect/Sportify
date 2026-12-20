<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;
use App\Models\Lapangan;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'formLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:login');
    Route::get('register', [AuthController::class, 'formDaftar'])->name('register');
    Route::post('register', [AuthController::class, 'daftar'])->middleware('throttle:login');
});

Route::middleware('auth')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('lapangan/{lapangan}', fn (Lapangan $lapangan) => view('modules.home.detail', [
        'lapangan' => $lapangan->load([
            'olahraga',
            'tempatOlahraga.fotoTempat',
            'tempatOlahraga.fasilitas',
            'tempatOlahraga.jamOperasional',
        ]),
    ]))->name('lapangan.detail');
});

// Admin routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
});
