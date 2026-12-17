<?php

use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\PaymentStatusController;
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

    Route::get('/notifikasi', [NotifikasiController::class, 'index'])
        ->middleware('verified')
        ->name('notifikasi.index');

    Route::get('/notifikasi/template', [NotifikasiController::class, 'template'])
        ->middleware('verified')
        ->name('notifikasi.template');
    Route::post('/notifikasi/template', [NotifikasiController::class, 'templateStore'])
        ->middleware('verified')
        ->name('notifikasi.template.store');
    Route::put('/notifikasi/template/{templateNotifikasi}', [NotifikasiController::class, 'templateUpdate'])
        ->middleware('verified')
        ->name('notifikasi.template.update');
    Route::delete('/notifikasi/template/{templateNotifikasi}', [NotifikasiController::class, 'templateDestroy'])
        ->middleware('verified')
        ->name('notifikasi.template.destroy');

    Route::get('/pengaturan', [PelangganController::class, 'settings'])
        ->middleware('verified')
        ->name('pengaturan.index');
    Route::post('/pengaturan/status-pembayaran', [PaymentStatusController::class, 'store'])
        ->middleware('verified')
        ->name('payment-statuses.store');
    Route::delete('/pengaturan/status-pembayaran/{paymentStatus}', [PaymentStatusController::class, 'destroy'])
        ->middleware('verified')
        ->name('payment-statuses.destroy');
});
