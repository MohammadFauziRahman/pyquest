<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/paket', [SubscriptionController::class, 'index'])->name('paket');
Route::get('/login', fn () => redirect()->route('home'))->name('login');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/belajar', [DashboardController::class, 'belajar'])->name('belajar');
    Route::get('/belajar/{slug}', [DashboardController::class, 'materiDetail'])->name('belajar.detail');
    Route::post('/belajar/{slug}/complete', [DashboardController::class, 'completeSubmaterial'])->name('belajar.complete');
    Route::get('/kuis/{slug}', [DashboardController::class, 'showQuiz'])->name('kuis.show');
    Route::get('/sertifikat/{slug}', [DashboardController::class, 'certificate'])->name('sertifikat.show');
    Route::get('/game', [DashboardController::class, 'game'])->name('game');
    Route::get('/game/{slug}', [DashboardController::class, 'playGame'])->name('game.play');
    Route::post('/game/{slug}/reward', [DashboardController::class, 'rewardGame'])->name('game.reward');
    Route::get('/terminal', [DashboardController::class, 'terminal'])->name('terminal');
    Route::post('/terminal/run', [DashboardController::class, 'runPython'])->name('terminal.run');
    Route::get('/leaderboard', [DashboardController::class, 'leaderboard'])->name('leaderboard');
    Route::get('/profil', [DashboardController::class, 'profil'])->name('profil');
    Route::post('/profil/update', [DashboardController::class, 'updateProfile'])->name('profil.update');
    Route::post('/profil/password', [DashboardController::class, 'updatePassword'])->name('profil.password');
    Route::post('/paket/checkout', [SubscriptionController::class, 'checkout'])->name('paket.checkout');
    Route::post('/paket/payment', [SubscriptionController::class, 'createPayment'])->name('paket.payment');
    Route::get('/paket/payment/{subscription}', [SubscriptionController::class, 'showPayment'])->name('paket.payment.show');
    Route::get('/paket/payment/{subscription}/status', [SubscriptionController::class, 'paymentStatus'])->name('paket.payment.status');
    Route::post('/paket/cancel/{subscription?}', [SubscriptionController::class, 'cancel'])->name('paket.cancel');
});

Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
