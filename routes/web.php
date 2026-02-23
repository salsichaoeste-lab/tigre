<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LiveController;
use App\Http\Controllers\CasinoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WalletController;

Route::get('/', [HomeController::class, 'index'])->name('home');
// Public pages
Route::get('/live', [LiveController::class, 'index'])->name('live.index');

// Protected pages (require authentication)
Route::middleware('auth')->group(function () {
	Route::get('/casino', [CasinoController::class, 'index'])->name('casino.index');
	Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
	Route::get('/wallet', [WalletController::class, 'index'])->name('wallet.index');

	// API-like routes (placeholders)
	Route::post('/wallet/deposit', [WalletController::class, 'deposit'])->name('wallet.deposit');
	Route::post('/bet/place', [WalletController::class, 'placeBet'])->name('bet.place');

	// Orders / Payments
	Route::post('/orders', [\App\Http\Controllers\OrderController::class, 'store'])->name('orders.store');
	Route::post('/payments/confirm', [\App\Http\Controllers\OrderController::class, 'confirm'])->name('payments.confirm');

	// Payment gateway return (user-facing) callback page
	Route::get('/payments/callback', [\App\Http\Controllers\OrderController::class, 'callback'])->name('payments.callback');

	// Game launch
	Route::post('/games/launch', [\App\Http\Controllers\GameController::class, 'launch'])->name('games.launch');
});

// (Removed) Proxy endpoint for external odds API

// Include PlayFivers webhook routes
if (file_exists(base_path('routes/api_playfivers.php'))) {
	require base_path('routes/api_playfivers.php');
}

// PlayFivers public API proxy for listing games
Route::get('/api/playfivers/games', [\App\Http\Controllers\PlayFiversController::class, 'games'])->name('playfivers.games');

// DB-driven Bicho API
Route::get('/api/bicho/animals', [\App\Http\Controllers\Api\BichoController::class, 'animals'])->name('bicho.animals');

// Authentication routes
Route::get('/login', [\App\Http\Controllers\AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login'])->name('login.post');
Route::get('/register', [\App\Http\Controllers\AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [\App\Http\Controllers\AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

Route::get('/forgot-password', [\App\Http\Controllers\AuthController::class, 'showForgot'])->name('password.request');
Route::post('/forgot-password', [\App\Http\Controllers\AuthController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [\App\Http\Controllers\AuthController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [\App\Http\Controllers\AuthController::class, 'reset'])->name('password.update');

// Admin area (protected)
Route::middleware(['auth','admin'])->prefix('admin')->group(function () {
	Route::get('/', [\App\Http\Controllers\AdminController::class, 'index'])->name('admin.dashboard');
	// future admin routes go here
});

