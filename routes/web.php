<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// Hanya untuk yang BELUM login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showPassword'])->name('login');
    Route::post('/login', [AuthController::class, 'verifyPassword'])->name('login.verify');

    Route::get('/login/otp', [AuthController::class, 'showOtp'])->name('otp.show');
    Route::post('/login/otp', [AuthController::class, 'verifyOtp'])->name('otp.verify');
    Route::post('/login/otp/resend', [AuthController::class, 'resendOtp'])->name('otp.resend');
});

// Hanya untuk yang SUDAH login
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
