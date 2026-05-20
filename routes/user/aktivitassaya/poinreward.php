<?php

use App\Http\Controllers\User\DashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Poin Reward Routes
|--------------------------------------------------------------------------
*/

Route::get('/dashboard/rewards', [DashboardController::class, 'index'])
    ->defaults('page', 'rewards')
    ->name('page.rewards');

Route::post('/dashboard/rewards/redeem', [DashboardController::class, 'redeemReward'])->name('rewards.redeem');
