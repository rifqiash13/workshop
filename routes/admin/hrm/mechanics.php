<?php

use App\Http\Controllers\Admin\HRM\MechanicController;
use Illuminate\Support\Facades\Route;

Route::get('/hrm/mechanics',               [MechanicController::class, 'index'])->name('hrm.mechanics.index');
Route::get('/hrm/mechanics/create',        [MechanicController::class, 'create'])->name('hrm.mechanics.create');
Route::post('/hrm/mechanics',              [MechanicController::class, 'store'])->name('hrm.mechanics.store');
Route::get('/hrm/mechanics/{mechanic}/edit', [MechanicController::class, 'edit'])->name('hrm.mechanics.edit');
Route::put('/hrm/mechanics/{mechanic}',    [MechanicController::class, 'update'])->name('hrm.mechanics.update');
Route::post('/hrm/mechanics/{mechanic}/toggle', [MechanicController::class, 'toggleActive'])->name('hrm.mechanics.toggle');
Route::delete('/hrm/mechanics/{mechanic}', [MechanicController::class, 'destroy'])->name('hrm.mechanics.destroy');

use App\Http\Controllers\Admin\HRM\AttendanceController;
Route::get('/hrm/attendance', [AttendanceController::class, 'index'])->name('hrm.attendance.index');
Route::post('/hrm/attendance', [AttendanceController::class, 'store'])->name('hrm.attendance.store');
