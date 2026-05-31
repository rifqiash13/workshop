<?php

use App\Http\Controllers\Admin\Finance\TransactionController;
use App\Http\Controllers\Admin\Finance\ExpenseController;
use App\Http\Controllers\Admin\Finance\ReportController;
use App\Http\Controllers\Admin\Finance\CashFlowController;
use App\Http\Controllers\Admin\Finance\FinanceDashboardController;
use Illuminate\Support\Facades\Route;

// ── Finance Dashboard (Owner Overview) ─────────────────────────────────────
Route::get('/finance/dashboard', [FinanceDashboardController::class, 'index'])->name('finance.dashboard.index');

// ── Buku Kas & Transaksi ────────────────────────────────────────────────────
Route::get('/finance/transactions',           [TransactionController::class, 'index'])->name('finance.transactions.index');
Route::post('/finance/transactions',          [TransactionController::class, 'store'])->name('finance.transactions.store');
Route::post('/finance/transactions/{transaction}/void', [TransactionController::class, 'void'])->name('finance.transactions.void');

// ── Biaya Operasional ───────────────────────────────────────────────────────
Route::get('/finance/expenses',                         [ExpenseController::class, 'index'])->name('finance.expenses.index');
Route::post('/finance/expenses',                        [ExpenseController::class, 'store'])->name('finance.expenses.store');
Route::put('/finance/expenses/{expense}',               [ExpenseController::class, 'update'])->name('finance.expenses.update');
Route::patch('/finance/expenses/{expense}/status',      [ExpenseController::class, 'updateStatus'])->name('finance.expenses.status');
Route::delete('/finance/expenses/{expense}',            [ExpenseController::class, 'destroy'])->name('finance.expenses.destroy');

// ── Laba Rugi & Analisis ────────────────────────────────────────────────────
Route::get('/finance/reports', [ReportController::class, 'index'])->name('finance.reports.index');

// ── Cash Flow ───────────────────────────────────────────────────────────────
Route::get('/finance/cashflow', [CashFlowController::class, 'index'])->name('finance.cashflow.index');
