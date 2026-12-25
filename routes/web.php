<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;
use App\Models\Lapangan;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Web\BookingController;
use App\Http\Controllers\Web\PaymentController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'formLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:login');
    Route::get('register', [AuthController::class, 'formDaftar'])->name('register');
    Route::post('register', [AuthController::class, 'daftar'])->middleware('throttle:login');
});

Route::middleware('auth')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Booking khusus customer
    Route::post('booking', [BookingController::class, 'store'])->middleware('role:customer')->name('booking.store');

    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/payment/{id}', [PaymentController::class, 'show'])->middleware('role:customer')->name('payment.show');

    Route::post('/payment/{id}/upload', [PaymentController::class, 'upload'])->middleware('role:customer')->name('payment.upload');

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

    // Kelola pembayaran
    Route::get('pembayaran', [AdminPaymentController::class, 'index'])
        ->name('pembayaran.index');
});