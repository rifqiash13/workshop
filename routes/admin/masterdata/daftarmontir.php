<?php
use App\Http\Controllers\Admin\MasterData\MechanicController;
use Illuminate\Support\Facades\Route;

Route::get('/mechanics',               [MechanicController::class, 'index'])->name('mechanics.index');
Route::get('/mechanics/create',        [MechanicController::class, 'create'])->name('mechanics.create');
Route::post('/mechanics',              [MechanicController::class, 'store'])->name('mechanics.store');
Route::get('/mechanics/{mechanic}/edit', [MechanicController::class, 'edit'])->name('mechanics.edit');
Route::put('/mechanics/{mechanic}',    [MechanicController::class, 'update'])->name('mechanics.update');
Route::delete('/mechanics/{mechanic}', [MechanicController::class, 'destroy'])->name('mechanics.destroy');
