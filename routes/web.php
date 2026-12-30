<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeploymentController;
use App\Http\Controllers\DomainController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;


Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showPassword'])->name('login');
    Route::post('/login', [AuthController::class, 'verifyPassword'])->name('login.verify');

    Route::get('/login/otp', [AuthController::class, 'showOtp'])->name('otp.show');
    Route::post('/login/otp', [AuthController::class, 'verifyOtp'])->name('otp.verify');
    Route::post('/login/otp/resend', [AuthController::class, 'resendOtp'])->name('otp.resend');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');

    Route::post('/projects/{project}/deployments', [DeploymentController::class, 'store'])->name('deployments.store');
    Route::get('/deployments/{deployment}', [DeploymentController::class, 'show'])->name('deployments.show');
    Route::post('/deployments/{deployment}/reset', [DeploymentController::class, 'reset'])->name('deployments.reset');

    Route::post('/projects/{project}/domains', [DomainController::class, 'store'])->name('domains.store');
    Route::delete('/domains/{domain}', [DomainController::class, 'destroy'])->name('domains.destroy');
});
