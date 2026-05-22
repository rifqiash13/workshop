<?php

use App\Http\Controllers\Admin\HRM\PayrollController;
use Illuminate\Support\Facades\Route;

Route::get('/hrm/payroll', [PayrollController::class, 'index'])->name('hrm.payroll.index');
Route::post('/hrm/payroll', [PayrollController::class, 'store'])->name('hrm.payroll.store');
Route::post('/hrm/payroll/{salary}/pay', [PayrollController::class, 'pay'])->name('hrm.payroll.pay');
Route::post('/hrm/payroll/commission-rate', [PayrollController::class, 'updateCommissionRate'])->name('hrm.payroll.commission-rate');
