<?php

use App\Http\Controllers\Admin\POSController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin POS Routes
|--------------------------------------------------------------------------
*/

Route::get('/pos', [POSController::class, 'index'])->name('pos.index');
Route::get('/pos/search-customer', [POSController::class, 'searchCustomer'])->name('pos.search-customer');
Route::get('/pos/customer-vouchers/{id}', [POSController::class, 'getCustomerVouchers'])->name('pos.customer-vouchers');
Route::post('/pos/{booking}/checkout', [POSController::class, 'checkout'])->name('pos.checkout');
Route::post('/pos/walkin', [POSController::class, 'walkIn'])->name('pos.walkin');
