<?php

use App\Http\Controllers\Admin\CRM\CustomerController;
use Illuminate\Support\Facades\Route;

Route::get('/crm/customers', [CustomerController::class, 'index'])->name('crm.customers.index');
Route::post('/crm/customers/{user}/suspend', [CustomerController::class, 'toggleSuspend'])->name('crm.customers.suspend');
Route::delete('/crm/customers/{user}', [CustomerController::class, 'destroy'])->name('crm.customers.destroy');
Route::post('/crm/customers/{user}/points/add', [CustomerController::class, 'addPoints'])->name('crm.customers.points.add');
Route::post('/crm/customers/{user}/points/deduct', [CustomerController::class, 'deductPoints'])->name('crm.customers.points.deduct');
