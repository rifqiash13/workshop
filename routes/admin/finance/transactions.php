<?php

use App\Http\Controllers\Admin\Finance\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/finance/transactions', [TransactionController::class, 'index'])->name('finance.transactions.index');
