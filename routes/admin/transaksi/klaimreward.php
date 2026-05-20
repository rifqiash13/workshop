<?php

use App\Http\Controllers\Admin\BookingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Klaim Reward Routes
|--------------------------------------------------------------------------
*/

Route::get('/rewards',                  [BookingController::class, 'rewardsIndex'])->name('rewards');
Route::post('/rewards/{id}/claim',      [BookingController::class, 'claimReward'])->name('rewards.claim');
Route::post('/rewards/catalog',         [BookingController::class, 'storeRewardCatalog'])->name('rewards.catalog.store');
Route::post('/rewards/catalog/{id}',    [BookingController::class, 'updateRewardCatalog'])->name('rewards.catalog.update');
Route::delete('/rewards/catalog/{id}',  [BookingController::class, 'destroyRewardCatalog'])->name('rewards.catalog.destroy');
