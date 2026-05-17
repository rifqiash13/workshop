<?php
use App\Http\Controllers\Admin\Management\SettingController;
use Illuminate\Support\Facades\Route;

Route::get('/settings',           [SettingController::class, 'index'])->name('settings.index');
Route::post('/settings/profile',  [SettingController::class, 'updateProfile'])->name('settings.profile.update');
Route::delete('/settings/avatar', [SettingController::class, 'deleteAvatar'])->name('settings.avatar.delete');
