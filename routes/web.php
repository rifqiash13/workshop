<?php

use Illuminate\Support\Facades\Route;

// Admin controllers
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;

// User controllers
use App\Http\Controllers\User\DashboardController as UserDashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Routes are split across dedicated files by area of concern:
|   routes/public.php  → Public / guest routes
|   routes/settings.php→ Fortify / settings auth routes
|--------------------------------------------------------------------------
*/

require __DIR__ . '/public.php';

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

// ── Shared Dashboard Route ───────────────────────────────────────────
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\MainDashboardController::class, 'index'])->name('dashboard');
    
    Route::get('/dashboard/{page}', [\App\Http\Controllers\MainDashboardController::class, 'page'])
        ->where('page', 'profile|security|help|attendances|services|sops|settings|bookings|messages|rewards|vehicles|logs')
        ->name('dashboard.page');
});

// ── Mechanic Routes ───────────────────────────────────────────
use App\Http\Controllers\Mechanic\DashboardController as MechanicDashboardController;
use App\Http\Controllers\Mechanic\ProfileController as MechanicProfileController;

Route::prefix('dashboard/mechanic')->name('mechanic.')->middleware(['auth', 'role:mechanic'])->group(function () {
    Route::get('/profile/setup', [MechanicProfileController::class, 'setup'])->name('profile.setup');
    Route::post('/profile/setup', [MechanicProfileController::class, 'storeSetup'])->name('profile.store');
    
    
        
    Route::post('/settings/profile', [MechanicDashboardController::class, 'updateProfile'])->name('settings.profile.update');
    Route::delete('/settings/avatar', [MechanicDashboardController::class, 'deleteAvatar'])->name('settings.avatar.delete');
});

// ── Employee Onboarding ─────────────────────────────────────────────
Route::middleware(['auth'])->group(function () {
    Route::get('/employee/onboarding', [\App\Http\Controllers\EmployeeOnboardingController::class, 'show'])->name('employee.onboarding');
    Route::post('/employee/onboarding', [\App\Http\Controllers\EmployeeOnboardingController::class, 'store'])->name('employee.onboarding.store');
});

// ── Admin Auth (public, but path is obscured via env) ─────────────
$adminLoginPath = config('app.admin_login_path', 'sys-entry');
Route::prefix($adminLoginPath)->name('admin.')->group(function () {
    Route::get('/login',  [AdminLoginController::class, 'show'])->name('login');
    Route::post('/login', [AdminLoginController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AdminLoginController::class, 'logout'])->name('logout');
});

// ── Authenticated User Phone Verification (No phone.filled middleware) ──
Route::middleware(['auth', 'verified'])->name('user.')->group(function () {
    Route::get('/verify-phone', [\App\Http\Controllers\User\PhoneVerificationController::class, 'show'])->name('verify-phone');
    Route::post('/verify-phone', [\App\Http\Controllers\User\PhoneVerificationController::class, 'store'])->name('verify-phone.store');
});

// ── Authenticated User/Customer Routes ─────────────────────────────
Route::middleware(['auth', 'verified', 'phone.filled'])->name('user.')->group(function () {
    // Menu Utama
    require __DIR__ . '/user/menuutama.php';

    // Aktivitas Saya
    require __DIR__ . '/user/aktivitassaya/garasi.php';
    require __DIR__ . '/user/aktivitassaya/bookingsaya.php';
    require __DIR__ . '/user/aktivitassaya/pesansaya.php';
    require __DIR__ . '/user/aktivitassaya/poinreward.php';

    // Akun
    require __DIR__ . '/user/akun/pengaturan.php';
});

// ── Admin Protected Routes ─────────────────────────────────────────
Route::middleware(['admin'])->prefix('dashboard/admin')->name('admin.')->group(function () {

    // Profile
    Route::post('/profile/update', [AdminDashboardController::class, 'updateProfile'])->name('profile.update');

    // Global Search
    Route::get('/global-search', [\App\Http\Controllers\Admin\GlobalSearchController::class, 'search'])->name('global_search');

    // ── Manajemen ──────────────────────────────────────────────────
    require __DIR__ . '/admin/manajemen/pengguna.php';
    require __DIR__ . '/admin/manajemen/permissions.php';
    require __DIR__ . '/admin/manajemen/profilbengkel.php';
    require __DIR__ . '/admin/manajemen/pengaturan.php';
    require __DIR__ . '/admin/manajemen/integrasi.php';
    require __DIR__ . '/admin/manajemen/ownernotes.php';
    require __DIR__ . '/admin/manajemen/komisi.php';
    require __DIR__ . '/admin/manajemen/sop.php';

    // ── Master Data ────────────────────────────────────────────────
    require __DIR__ . '/admin/masterdata/layanan.php';
    require __DIR__ . '/admin/masterdata/kategorilayanan.php';
    require __DIR__ . '/admin/masterdata/kendaraan.php';

    // ── Inventory & Gudang ─────────────────────────────────────────
    require __DIR__ . '/admin/inventory/sparepart.php';
    require __DIR__ . '/admin/inventory/rakgudang.php';
    require __DIR__ . '/admin/inventory/margin.php';
    require __DIR__ . '/admin/inventory/index.php';

    // ── Transaksi ──────────────────────────────────────────────────
    require __DIR__ . '/admin/transaksi/booking.php';
    require __DIR__ . '/admin/transaksi/pesanmasuk.php';
    require __DIR__ . '/admin/transaksi/klaimreward.php';
    require __DIR__ . '/admin/transaksi/pos.php';

    // ── CRM ────────────────────────────────────────────────────────
    require __DIR__ . '/admin/crm/customers.php';
    require __DIR__ . '/admin/crm/broadcast.php';
    require __DIR__ . '/admin/crm/feedback.php';

    // ── HRM & Penggajian ───────────────────────────────────────────
    require __DIR__ . '/admin/hrm/mechanics.php';
    require __DIR__ . '/admin/hrm/payroll.php';

    // ── Keuangan ───────────────────────────────────────────────────
    require __DIR__ . '/admin/finance/transactions.php';
    require __DIR__ . '/admin/finance/expenses.php';
    require __DIR__ . '/admin/finance/reports.php';

});

require __DIR__ . '/settings.php';
