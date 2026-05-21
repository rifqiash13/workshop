<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\CustomerVehicleController;

Route::post('/vehicles', [CustomerVehicleController::class, 'store'])->name('vehicles.store');
Route::put('/vehicles/{vehicle}', [CustomerVehicleController::class, 'update'])->name('vehicles.update');
Route::delete('/vehicles/{vehicle}', [CustomerVehicleController::class, 'destroy'])->name('vehicles.destroy');
