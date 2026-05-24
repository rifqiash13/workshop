<?php

use App\Http\Controllers\User\DashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Menu Utama Routes
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard/menuutama/dashboard', [DashboardController::class, 'index'])->name('menuutama.dashboard');
Route::get('/dashboard/dashboard', [DashboardController::class, 'index'])->name('page.dashboard');

// Reward Redemption
use App\Http\Controllers\User\RewardController;
Route::post('/dashboard/rewards/redeem', [RewardController::class, 'redeem'])->name('rewards.redeem');

// Catch-all dynamic page routing for backward compatibility
Route::get('/dashboard/{page}', [DashboardController::class, 'index'])
    ->where('page', 'dashboard|bookings|messages|settings|rewards|vehicles')
    ->name('page');
