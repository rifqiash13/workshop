<?php

use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Pesan Masuk Routes
|--------------------------------------------------------------------------
*/

Route::get('/messages',          [MessageController::class, 'index'])->name('messages');
Route::post('/messages/reply',   [MessageController::class, 'reply'])->name('messages.reply');

// Notifications
Route::post('/notifications/mark-message-read/{id}', [DashboardController::class, 'markMessageRead'])->name('notifications.mark_message_read');
