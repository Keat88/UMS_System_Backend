<?php

use App\Http\Controllers\Api\V1\Admin\DashboardController;
use App\Http\Controllers\Api\V1\Auth\AuthController;
use App\Http\Controllers\Api\V1\Auth\OtpPasswordResetController;
use App\Http\Controllers\Api\V1\Auth\SocialController;
use App\Http\Controllers\Api\V1\Settings\SettingController;
use Illuminate\Support\Facades\Route;

// ── Auth & Public Routes ──
Route::get('auth/google/redirect', [SocialController::class, 'redirect'])->defaults('provider', 'google');
Route::get('auth/google/callback', [SocialController::class, 'handleCallback'])->defaults('provider', 'google');
Route::get('auth/github/redirect', [SocialController::class, 'redirect'])->defaults('provider', 'github');
Route::get('auth/github/callback', [SocialController::class, 'handleCallback'])->defaults('provider', 'github');
Route::middleware('throttle:password-reset-limiter')->group(function () {
    Route::post('/forgot-password-senotp', [OtpPasswordResetController::class, 'sendOtp']);
});
Route::middleware('throttle:otp-limiter')->group(function () {
    Route::post('/forgot-password-verify', [OtpPasswordResetController::class, 'verifyOtp']);
    Route::post('/reset-password-reset', [OtpPasswordResetController::class, 'resetPassword']);
    Route::post('/verify-login-otp', [AuthController::class, 'verifyLoginOtp']);
});
Route::middleware('throttle:registration-limiter')->group(function () {
    Route::post('/register', [AuthController::class, 'register'])->name('register');
});
Route::middleware('throttle:login-limiter')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
});

// ── Public Dashboard & Settings Routes ──
Route::get('/public/destination', [DashboardController::class, 'getRatePublic'])->name('public.destination.getRatePublic');
Route::get('/settings', [SettingController::class, 'index']);
