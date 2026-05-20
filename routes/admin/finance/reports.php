<?php

use App\Http\Controllers\Admin\Finance\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/finance/reports', [ReportController::class, 'index'])->name('finance.reports.index');
