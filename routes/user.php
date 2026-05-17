<?php

use App\Http\Controllers\User\BookingController;
use App\Http\Controllers\User\DashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| User Routes (Requires auth + regular user role)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->name('user.')->group(function () {

    // User Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/{page}', [DashboardController::class, 'index'])
        ->where('page', 'dashboard|bookings|messages|settings')
        ->name('page');
        
    // Settings
    Route::post('/dashboard/settings/profile', [DashboardController::class, 'updateProfile'])->name('settings.profile.update');
    Route::delete('/dashboard/settings/avatar', [DashboardController::class, 'deleteAvatar'])->name('settings.avatar.delete');

    // Booking (Dashboard)
    Route::get('/dashboard/bookings/create', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/dashboard/bookings',       [BookingController::class, 'store'])->name('booking.store');
    Route::get('/dashboard/bookings/{bookingCode}/track', [BookingController::class, 'track'])->name('booking.track');
    Route::post('/dashboard/bookings/{booking}/messages', [BookingController::class, 'sendMessage'])->name('booking.send_message');

});
