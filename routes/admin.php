<?php

use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MessageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
| Admin login uses a non-obvious route path to reduce automated scanning.
| The actual path is configured via ADMIN_LOGIN_PATH in .env.
|--------------------------------------------------------------------------
*/

// ── Admin Auth (public, but path is obscured via env) ─────────────
$adminLoginPath = config('app.admin_login_path', 'sys-entry');

Route::prefix($adminLoginPath)->name('admin.')->group(function () {
    Route::get('/login',  [AdminLoginController::class, 'show'])->name('login');
    Route::post('/login', [AdminLoginController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AdminLoginController::class, 'logout'])->name('logout');
});

// ── Google OAuth (for customers only) ─────────────────────────────
Route::prefix('auth/google')->name('auth.google.')->group(function () {
    Route::get('/redirect', [GoogleAuthController::class, 'redirect'])->name('redirect');
    Route::get('/callback', [GoogleAuthController::class, 'callback'])->name('callback');
});

// ── Google OAuth (for admins/management) ───────────────────────────
Route::prefix('admin/auth/google')->name('admin.auth.google.')->group(function () {
    Route::get('/redirect', [GoogleAuthController::class, 'adminRedirect'])->name('redirect');
    Route::get('/callback', [GoogleAuthController::class, 'adminCallback'])->name('callback');
});

// ── Admin Protected Routes ─────────────────────────────────────────
Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard pages
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/{page}', [DashboardController::class, 'index'])
        ->where('page', 'dashboard|profile|security|help')
        ->name('page');

    // Profile
    Route::post('/profile/update', [DashboardController::class, 'updateProfile'])->name('profile.update');

    // ── Manajemen ──────────────────────────────────────────────────
    require __DIR__ . '/admin/manajemen/keuangan.php';
    require __DIR__ . '/admin/manajemen/pengguna.php';
    require __DIR__ . '/admin/manajemen/permissions.php';
    require __DIR__ . '/admin/manajemen/profilbengkel.php';
    require __DIR__ . '/admin/manajemen/pengaturan.php';

    // ── Master Data ────────────────────────────────────────────────
    require __DIR__ . '/admin/masterdata/layanan.php';
    require __DIR__ . '/admin/masterdata/kategorilayanan.php';
    require __DIR__ . '/admin/masterdata/kendaraan.php';
    require __DIR__ . '/admin/masterdata/sparepart.php';
    require __DIR__ . '/admin/masterdata/rakgudang.php';
    require __DIR__ . '/admin/masterdata/daftarmontir.php';

    // ── Transaksi & Interaksi ──────────────────────────────────────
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

    Route::get('/messages',          [MessageController::class, 'index'])->name('messages');
    Route::post('/messages/reply',   [MessageController::class, 'reply'])->name('messages.reply');

    // ── Reward & Point Redemptions ──────────────────────────────────
    Route::get('/rewards',                  [BookingController::class, 'rewardsIndex'])->name('rewards');
    Route::post('/rewards/{id}/claim',      [BookingController::class, 'claimReward'])->name('rewards.claim');
    Route::post('/rewards/catalog',         [BookingController::class, 'storeRewardCatalog'])->name('rewards.catalog.store');
    Route::post('/rewards/catalog/{id}',    [BookingController::class, 'updateRewardCatalog'])->name('rewards.catalog.update');
    Route::delete('/rewards/catalog/{id}',  [BookingController::class, 'destroyRewardCatalog'])->name('rewards.catalog.destroy');

    Route::post('/notifications/mark-booking-read/{id}', [DashboardController::class, 'markBookingRead'])->name('notifications.mark_booking_read');
    Route::post('/notifications/mark-message-read/{id}', [DashboardController::class, 'markMessageRead'])->name('notifications.mark_message_read');
    Route::post('/notifications/mark-booking-chat-read/{id}', [DashboardController::class, 'markBookingChatRead'])->name('notifications.mark_booking_chat_read');
    Route::post('/notifications/mark-user-read/{id}', [DashboardController::class, 'markUserRead'])->name('notifications.mark_user_read');
    Route::post('/notifications/mark-all-read', [DashboardController::class, 'markAllRead'])->name('notifications.mark_all_read');
});
