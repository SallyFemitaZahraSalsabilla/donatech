<?php

use App\Http\Controllers\Account\DonationHistoryController;
use App\Http\Controllers\Admin\BeneficiaryController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DistributionController;
use App\Http\Controllers\Admin\DonationController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\DonationCheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PublicProgramController;
use App\Http\Controllers\TransparencyController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik
|--------------------------------------------------------------------------
*/
Route::get('/', HomeController::class)->name('home');
Route::get('/program', [PublicProgramController::class, 'index'])->name('programs.index');
Route::get('/program/{program:slug}', [PublicProgramController::class, 'show'])->name('programs.show');
Route::get('/transparansi', TransparencyController::class)->name('transparency');

// Donasi (boleh tanpa login, pembayaran via transfer lalu dikonfirmasi admin)
Route::post('/donasi/{program:slug}', [DonationCheckoutController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('donations.checkout');
Route::get('/donasi/{orderId}', [DonationCheckoutController::class, 'show'])->name('donations.show');

/*
|--------------------------------------------------------------------------
| Autentikasi  [PEKERJAAN KELOMPOK]
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);

    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);

    Route::get('/lupa-password', [ForgotPasswordController::class, 'create'])->name('password.request');
    Route::post('/lupa-password', [ForgotPasswordController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('password.email');

    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'store'])->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    // Riwayat donasi milik donatur yang sedang login
    Route::get('/akun/donasi', DonationHistoryController::class)->name('account.donations');
});

/*
|--------------------------------------------------------------------------
| Panel Admin & Pengelola  (/admin)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin,pengelola'])->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // ---------------------------------------------- Khusus ADMIN
    Route::middleware('role:admin')->group(function () {
        // [ANGGOTA 1] Program Donasi & Kategori
        Route::resource('categories', CategoryController::class)->except('show');
        Route::resource('programs', ProgramController::class);

        // [ANGGOTA 3] Transaksi Donasi
        Route::resource('donations', DonationController::class);
    });

    // ---------------------------------------------- ADMIN & PENGELOLA
    // [ANGGOTA 2] Penerima Bantuan
    Route::resource('beneficiaries', BeneficiaryController::class);

    // [ANGGOTA 4] Penyaluran Bantuan
    Route::resource('distributions', DistributionController::class);
});
