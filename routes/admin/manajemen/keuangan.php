<?php
use App\Http\Controllers\Admin\Management\FinancialController;
use Illuminate\Support\Facades\Route;

Route::get('/financials', [FinancialController::class, 'index'])->name('financials.index');
