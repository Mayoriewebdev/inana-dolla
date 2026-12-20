<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReferralController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\TransferController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Onboarding Pages (Preserving Original Inana Screens 01–03)
|--------------------------------------------------------------------------
*/
Route::view('/', 'onboarding.splash')->name('splash');
Route::view('/onboarding', 'onboarding.display')->name('onboarding');
Route::view('/welcome', 'onboarding.welcome')->name('welcome');

/*
|--------------------------------------------------------------------------
| Guest Authentication Routes (Login, Register, Forgot/Reset Password)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->middleware('throttle:10,1');

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);

    Route::get('/forgot-password/intro', [PasswordResetController::class, 'intro'])->name('password.intro');
    Route::get('/forgot-password', [PasswordResetController::class, 'requestForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])
        ->middleware('throttle:6,1')
        ->name('password.email');

    Route::get('/reset-password/{token}', [PasswordResetController::class, 'resetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])
        ->middleware('throttle:6,1')
        ->name('password.update');
});

Route::view('/reset-password-success', 'auth.reset-success')->name('password.success');

/*
|--------------------------------------------------------------------------
| Authenticated Routes (Verification + Logout)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::post('/email/verify', [EmailVerificationController::class, 'verifyCode'])
        ->middleware('throttle:10,1')
        ->name('verification.code');
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])
        ->middleware('throttle:5,1')
        ->name('verification.send');
});

/*
|--------------------------------------------------------------------------
| Protected Verified User Area (Dashboard, Cards, Transfers, Profile)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'active', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile & Account Settings
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Notifications
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');

    // Virtual Dollar Cards
    Route::get('/cards', [CardController::class, 'index'])->name('cards.index');
    Route::get('/cards/create/intro', [CardController::class, 'intro'])->name('cards.intro');
    Route::get('/cards/create/customize', [CardController::class, 'customize'])->name('cards.customize');
    Route::get('/cards/create/fund', [CardController::class, 'fund'])->name('cards.fund');
    Route::post('/cards/{card}/freeze', [CardController::class, 'toggleFreeze'])->name('cards.freeze');
    Route::get('/cards/{card}/details', [CardController::class, 'revealDetails'])->name('cards.details');

    // Simulated NGN Bank Transfer Checkout
    Route::post('/transfers', [TransferController::class, 'store'])->name('transfers.store');
    Route::get('/transfers/{transfer}', [TransferController::class, 'show'])->name('transfers.show');
    Route::post('/transfers/{transfer}/confirm', [TransferController::class, 'confirm'])->name('transfers.confirm');

    // Transactions History & Receipts
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');

    // Referral Program
    Route::get('/referral', [ReferralController::class, 'index'])->name('referral.index');
    Route::post('/referral/payout', [ReferralController::class, 'payout'])->name('referral.payout');
});

/*
|--------------------------------------------------------------------------
| Secure Admin Dashboard (Role-Based Access Control)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'active', 'verified', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/users', [AdminDashboardController::class, 'users'])->name('users');
        Route::post('/users/{user}/toggle-status', [AdminDashboardController::class, 'toggleUserStatus'])->name('users.toggle');
        Route::get('/transactions', [AdminDashboardController::class, 'transactions'])->name('transactions');
        Route::get('/settings', [AdminDashboardController::class, 'settings'])->name('settings');
        Route::put('/settings', [AdminDashboardController::class, 'updateSettings'])->name('settings.update');
    });
