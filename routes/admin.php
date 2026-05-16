<?php

use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MechanicController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\SettingsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes (Requires auth + admin role)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard pages
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/{page}', [DashboardController::class, 'index'])
        ->where('page', 'dashboard|users|profile|security|help')
        ->name('page');

    // Profile
    Route::post('/profile/update', [DashboardController::class, 'updateProfile'])->name('profile.update');

    // ── Services CRUD ─────────────────────────────────────────
    Route::post('/services',             [DashboardController::class, 'storeService'])->name('services.store');
    Route::put('/services/{service}',    [DashboardController::class, 'updateService'])->name('services.update');
    Route::delete('/services/{service}', [DashboardController::class, 'destroyService'])->name('services.destroy');

    // ── Spareparts CRUD ───────────────────────────────────────
    Route::post('/spareparts',               [DashboardController::class, 'storeSparepart'])->name('spareparts.store');
    Route::put('/spareparts/{sparepart}',    [DashboardController::class, 'updateSparepart'])->name('spareparts.update');
    Route::delete('/spareparts/{sparepart}', [DashboardController::class, 'destroySparepart'])->name('spareparts.destroy');
    Route::post('/spareparts/quick-update',  [DashboardController::class, 'quickStockUpdate'])->name('spareparts.quick_update');

    // ── Racks CRUD ────────────────────────────────────────────
    Route::post('/racks',           [DashboardController::class, 'storeRack'])->name('racks.store');
    Route::put('/racks/{rack}',     [DashboardController::class, 'updateRack'])->name('racks.update');
    Route::get('/racks/{rack}',     [DashboardController::class, 'showRack'])->name('racks.show');
    Route::delete('/racks/{rack}',  [DashboardController::class, 'destroyRack'])->name('racks.destroy');

    // ── Bookings ──────────────────────────────────────────────
    Route::get('/bookings',                           [BookingController::class, 'index'])->name('bookings');
    Route::get('/bookings/{booking}',                 [BookingController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{booking}/confirm',        [BookingController::class, 'confirm'])->name('bookings.confirm');
    Route::post('/bookings/{booking}/assign-mechanic',[BookingController::class, 'assignMechanic'])->name('bookings.assign_mechanic');
    Route::post('/bookings/{booking}/update-status',  [BookingController::class, 'updateStatus'])->name('bookings.update_status');
    Route::post('/bookings/{booking}/add-sparepart',  [BookingController::class, 'addSparepart'])->name('bookings.add_sparepart');
    Route::post('/bookings/{booking}/complete',       [BookingController::class, 'complete'])->name('bookings.complete');
    Route::post('/bookings/{booking}/cancel',         [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::post('/bookings/{booking}/messages',       [BookingController::class, 'sendMessage'])->name('bookings.send_message');
    Route::get('/bookings/{booking}/messages',        [BookingController::class, 'getMessages'])->name('bookings.get_messages');

    // ── Mechanics CRUD ────────────────────────────────────────
    Route::get('/mechanics',              [DashboardController::class, 'index'])->defaults('page', 'mechanics')->name('mechanics');
    Route::post('/mechanics',             [MechanicController::class, 'store'])->name('mechanics.store');
    Route::put('/mechanics/{mechanic}',   [MechanicController::class, 'update'])->name('mechanics.update');
    Route::delete('/mechanics/{mechanic}',[MechanicController::class, 'destroy'])->name('mechanics.destroy');

    // ── Messages (Booking Chats) ──────────────────────────────
    Route::get('/messages',                    [MessageController::class, 'index'])->name('messages');
    Route::post('/messages/{booking}/reply',   [MessageController::class, 'reply'])->name('messages.reply');

    // ── Settings ──────────────────────────────────────────────
    Route::get('/settings',  [SettingsController::class, 'index'])->name('settings');
    Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');

    // ── Financials ────────────────────────────────────────────
    Route::get('/financials', [DashboardController::class, 'index'])->defaults('page', 'financials')->name('financials');

    // ── Services & Spareparts pages ───────────────────────────
    Route::get('/services',   [DashboardController::class, 'index'])->defaults('page', 'services')->name('services');
    Route::get('/spareparts', [DashboardController::class, 'index'])->defaults('page', 'spareparts')->name('spareparts');
    Route::get('/racks',      [DashboardController::class, 'index'])->defaults('page', 'racks')->name('racks');
    Route::get('/users',      [DashboardController::class, 'index'])->defaults('page', 'users')->name('users');

});
