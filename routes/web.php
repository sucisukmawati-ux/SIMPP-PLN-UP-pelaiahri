<?php

use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PelangganController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('login');

Route::middleware('guest')->group(function () {
    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');

    Route::get('/forgot-password', [PasswordResetController::class, 'create'])
        ->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'store'])
        ->middleware('throttle:password-reset')
        ->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'edit'])
        ->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])
        ->middleware('throttle:password-reset')
        ->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])
        ->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'send'])
        ->middleware('throttle:verification-notification')
        ->name('verification.send');

    Route::get('/dashboard', DashboardController::class)
        ->middleware('verified')
        ->name('dashboard');

    Route::get('/pelanggan', [PelangganController::class, 'display'])
        ->middleware('verified')
        ->name('pelanggan.index');
    Route::post('/pelanggan/{pelanggan}/status-pembayaran', [PelangganController::class, 'updatePaymentStatus'])
        ->middleware('verified')
        ->name('pelanggan.payment-status');
    Route::delete('/pelanggan/{pelanggan}', [PelangganController::class, 'destroy'])
        ->middleware('verified')
        ->name('pelanggan.destroy');

    Route::get('/pelanggan/import', [PelangganController::class, 'importForm'])
        ->middleware('verified')
        ->name('pelanggan.import.form');
    Route::post('/pelanggan/import', [PelangganController::class, 'import'])
        ->middleware('verified')
        ->name('pelanggan.import');

    Route::view('/laporan', 'laporan')
        ->middleware('verified')
        ->name('laporan');

    Route::get('/pengaturan', [PelangganController::class, 'settings'])
        ->middleware('verified')
        ->name('pengaturan.index');
    Route::put('/pengaturan/profil', [PelangganController::class, 'updateProfile'])
        ->middleware('verified')
        ->name('pengaturan.profile.update');
    Route::put('/pengaturan/profil/foto', [PelangganController::class, 'updateProfilePhoto'])
        ->middleware('verified')
        ->name('pengaturan.profile.photo.update');
    Route::delete('/pengaturan/profil/foto', [PelangganController::class, 'destroyProfilePhoto'])
        ->middleware('verified')
        ->name('pengaturan.profile.photo.destroy');
    Route::delete('/pengaturan/pelanggan', [PelangganController::class, 'destroyByIdPelanggan'])
        ->middleware('verified')
        ->name('pengaturan.pelanggan.destroy');
});
