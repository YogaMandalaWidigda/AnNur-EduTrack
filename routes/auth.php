<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('masuk', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('masuk', [AuthenticatedSessionController::class, 'store']);

    Route::post('otp/kirim', [AuthenticatedSessionController::class, 'sendOtp'])
        ->name('otp.send');
    Route::post('otp/masuk', [AuthenticatedSessionController::class, 'loginWithOtp'])
        ->name('otp.login');
});

Route::middleware('auth')->group(function () {

    Route::post('keluar', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});
