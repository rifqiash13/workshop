<?php

use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\BookingChecklistController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Booking Routes
|--------------------------------------------------------------------------
*/

Route::get('/bookings',                            [BookingController::class, 'index'])->name('bookings');
Route::get('/bookings/{booking}',                  [BookingController::class, 'show'])->name('bookings.show');
Route::post('/bookings/{booking}/confirm',         [BookingController::class, 'confirm'])->name('bookings.confirm');
Route::post('/bookings/{booking}/assign-mechanic', [BookingController::class, 'assignMechanic'])->name('bookings.assign_mechanic');
Route::post('/bookings/{booking}/update-status',   [BookingController::class, 'updateStatus'])->name('bookings.update_status');
Route::post('/bookings/{booking}/add-sparepart',   [BookingController::class, 'addSparepart'])->name('bookings.add_sparepart');
Route::post('/bookings/{booking}/complete',        [BookingController::class, 'complete'])->name('bookings.complete');
Route::post('/bookings/{booking}/cancel',          [BookingController::class, 'cancel'])->name('bookings.cancel');
Route::post('/bookings/{booking}/messages',        [BookingController::class, 'sendMessage'])->name('bookings.send_message');
Route::get('/bookings/{booking}/messages',         [BookingController::class, 'getMessages'])->name('bookings.get_messages');
Route::post('/bookings/{booking}/checklist',        [BookingChecklistController::class, 'storeOrUpdate'])->name('bookings.checklist.store');

// Notifications
Route::post('/notifications/mark-booking-read/{id}',      [DashboardController::class, 'markBookingRead'])->name('notifications.mark_booking_read');
Route::post('/notifications/mark-booking-chat-read/{id}', [DashboardController::class, 'markBookingChatRead'])->name('notifications.mark_booking_chat_read');
Route::post('/notifications/mark-user-read/{id}',         [DashboardController::class, 'markUserRead'])->name('notifications.mark_user_read');
Route::post('/notifications/mark-all-read',                [DashboardController::class, 'markAllRead'])->name('notifications.mark_all_read');
