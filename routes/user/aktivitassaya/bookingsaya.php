<?php

use App\Http\Controllers\User\BookingController;
use App\Http\Controllers\User\DashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Booking Saya Routes
|--------------------------------------------------------------------------
*/

Route::get('/dashboard/bookings', [DashboardController::class, 'index'])
    ->defaults('page', 'bookings')
    ->name('page.bookings');

Route::get('/dashboard/bookings/create', [BookingController::class, 'create'])->name('booking.create');
Route::post('/dashboard/bookings',       [BookingController::class, 'store'])->name('booking.store');
Route::get('/dashboard/bookings/{bookingCode}/track', [BookingController::class, 'track'])->name('booking.track');
Route::post('/dashboard/bookings/{booking}/cancel',   [BookingController::class, 'cancel'])->name('booking.cancel');

// Notifications for bookings
Route::post('/dashboard/notifications/mark-booking-read/{id}', [DashboardController::class, 'markBookingRead'])->name('notifications.mark_booking_read');
Route::post('/dashboard/notifications/mark-all-read', [DashboardController::class, 'markAllRead'])->name('notifications.mark_all_read');

// Feedback (Ulasan) Routes
Route::get('/dashboard/bookings/{bookingCode}/feedback', [BookingController::class, 'createFeedback'])->name('booking.feedback.create');
Route::post('/dashboard/bookings/{bookingCode}/feedback', [BookingController::class, 'storeFeedback'])->name('booking.feedback.store');
