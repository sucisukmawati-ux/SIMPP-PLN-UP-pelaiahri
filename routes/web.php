<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\NotifikasiKirimController;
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

    Route::get('/dashboard', DashboardController::class)
        ->name('dashboard');

    Route::get('/pelanggan', [PelangganController::class, 'display'])
        ->name('pelanggan.index');
    Route::post('/pelanggan/{pelanggan}/status-pembayaran', [PelangganController::class, 'updatePaymentStatus'])
        ->name('pelanggan.payment-status');
    Route::delete('/pelanggan/{pelanggan}', [PelangganController::class, 'destroy'])
        ->name('pelanggan.destroy');

    Route::get('/pelanggan/import', [PelangganController::class, 'importForm'])
        ->name('pelanggan.import.form');
    Route::post('/pelanggan/import', [PelangganController::class, 'import'])
        ->name('pelanggan.import');

    Route::view('/laporan', 'laporan')
        ->name('laporan');

    Route::get('/notifikasi', [NotifikasiController::class, 'index'])
        ->name('notifikasi.index');

    Route::get('/notifikasi/template', [NotifikasiController::class, 'template'])
        ->name('notifikasi.template');
    Route::post('/notifikasi/template', [NotifikasiController::class, 'templateStore'])
        ->name('notifikasi.template.store');
    Route::put('/notifikasi/template/{templateNotifikasi}', [NotifikasiController::class, 'templateUpdate'])
        ->name('notifikasi.template.update');
    Route::delete('/notifikasi/template/{templateNotifikasi}', [NotifikasiController::class, 'templateDestroy'])
        ->name('notifikasi.template.destroy');

    Route::post('/notifikasi/kirim', [NotifikasiKirimController::class, 'store'])
        ->name('notifikasi.kirim');
    Route::get('/notifikasi/kirim/{batch}/progres', [NotifikasiKirimController::class, 'progress'])
        ->name('notifikasi.kirim.progress');
    Route::post('/notifikasi/kirim/{batch}/kirim-ulang-gagal', [NotifikasiKirimController::class, 'retryFailed'])
        ->name('notifikasi.kirim.retry');

    Route::get('/pengaturan', [PelangganController::class, 'settings'])
        ->name('pengaturan.index');
    Route::put('/pengaturan/profil', [PelangganController::class, 'updateProfile'])
        ->name('pengaturan.profile.update');
    Route::put('/pengaturan/profil/foto', [PelangganController::class, 'updateProfilePhoto'])
        ->name('pengaturan.profile.photo.update');
    Route::delete('/pengaturan/profil/foto', [PelangganController::class, 'destroyProfilePhoto'])
        ->name('pengaturan.profile.photo.destroy');
    Route::delete('/pengaturan/pelanggan', [PelangganController::class, 'destroyByIdPelanggan'])
        ->name('pengaturan.pelanggan.destroy');
});
