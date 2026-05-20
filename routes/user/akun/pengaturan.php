<?php

use App\Http\Controllers\User\DashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Pengaturan Akun Routes
|--------------------------------------------------------------------------
*/

Route::get('/dashboard/settings', [DashboardController::class, 'index'])
    ->defaults('page', 'settings')
    ->name('page.settings');

Route::post('/dashboard/settings/profile', [DashboardController::class, 'updateProfile'])->name('settings.profile.update');
Route::delete('/dashboard/settings/avatar', [DashboardController::class, 'deleteAvatar'])->name('settings.avatar.delete');
