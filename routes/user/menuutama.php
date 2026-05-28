<?php

use App\Http\Controllers\User\DashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Menu Utama Routes
|--------------------------------------------------------------------------
*/





// Reward Redemption
use App\Http\Controllers\User\RewardController;
Route::post('/dashboard/rewards/redeem', [RewardController::class, 'redeem'])->name('rewards.redeem');

// Catch-all dynamic page routing for backward compatibility

