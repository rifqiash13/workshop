<?php

use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\Public\BookingTrackController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (No Authentication Required)
|--------------------------------------------------------------------------
*/

// Landing Page
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/services', [HomeController::class, 'services'])->name('services');

// Booking Tracking (public)
Route::get('/tracking', [BookingTrackController::class, 'search'])->name('booking.track.search');
Route::post('/tracking', [BookingTrackController::class, 'submit'])->name('booking.track.submit');
Route::get('/tracking/{bookingCode}', [BookingTrackController::class, 'show'])->name('booking.track');

// Contact Form
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Booking Invoice Print (public or shared)
Route::get('/bookings/{bookingCode}/invoice', [BookingTrackController::class, 'printInvoice'])->name('bookings.invoice');

