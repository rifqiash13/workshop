<?php

use App\Http\Controllers\Admin\Finance\ExpenseController;
use Illuminate\Support\Facades\Route;

Route::get('/finance/expenses',          [ExpenseController::class, 'index'])->name('finance.expenses.index');
Route::post('/finance/expenses',         [ExpenseController::class, 'store'])->name('finance.expenses.store');
Route::put('/finance/expenses/{expense}',[ExpenseController::class, 'update'])->name('finance.expenses.update');
Route::patch('/finance/expenses/{expense}/status',[ExpenseController::class, 'updateStatus'])->name('finance.expenses.status');
Route::delete('/finance/expenses/{expense}', [ExpenseController::class, 'destroy'])->name('finance.expenses.destroy');
