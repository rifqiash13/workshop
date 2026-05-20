<?php

use App\Http\Controllers\Admin\CRM\CustomerController;
use Illuminate\Support\Facades\Route;

Route::get('/crm/customers', [CustomerController::class, 'index'])->name('crm.customers.index');
