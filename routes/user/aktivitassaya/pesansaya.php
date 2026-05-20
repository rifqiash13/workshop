<?php

use App\Http\Controllers\User\BookingController;
use App\Http\Controllers\User\DashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Pesan Saya Routes
|--------------------------------------------------------------------------
*/

Route::get('/dashboard/messages', [DashboardController::class, 'index'])
    ->defaults('page', 'messages')
    ->name('page.messages');

Route::post('/dashboard/bookings/{booking}/messages', [BookingController::class, 'sendMessage'])->name('booking.send_message');

// Notifications for messages
Route::post('/dashboard/notifications/mark-message-read/{id}', [DashboardController::class, 'markMessageRead'])->name('notifications.mark_message_read');
