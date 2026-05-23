<?php

use App\Http\Controllers\Admin\Management\IntegrationSettingController;
use Illuminate\Support\Facades\Route;

Route::get('/integrations',           [IntegrationSettingController::class, 'index'])->name('integrations.index');
Route::post('/integrations',          [IntegrationSettingController::class, 'store'])->name('integrations.store');
Route::post('/integrations/test-mail', [IntegrationSettingController::class, 'testEmail'])->name('integrations.test_mail');
Route::post('/integrations/test-wa',   [IntegrationSettingController::class, 'testWhatsApp'])->name('integrations.test_wa');

Route::get('/attendance-device', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->defaults('page', 'attendance-device')->name('attendance-device.index');
