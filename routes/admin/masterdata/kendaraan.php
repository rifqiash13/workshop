<?php
use App\Http\Controllers\Admin\MasterData\VehicleBrandController;
use App\Http\Controllers\Admin\MasterData\VehicleTypeController;
use App\Http\Controllers\Admin\MasterData\VehicleModelController;
use Illuminate\Support\Facades\Route;

Route::get('/vehicle-brands',               [VehicleBrandController::class, 'index'])->name('vehicle-brands.index');
Route::get('/vehicle-brands/create',        [VehicleBrandController::class, 'create'])->name('vehicle-brands.create');
Route::post('/vehicle-brands',              [VehicleBrandController::class, 'store'])->name('vehicle-brands.store');
Route::get('/vehicle-brands/{brand}/edit',  [VehicleBrandController::class, 'edit'])->name('vehicle-brands.edit');
Route::put('/vehicle-brands/{brand}',       [VehicleBrandController::class, 'update'])->name('vehicle-brands.update');
Route::delete('/vehicle-brands/{brand}',    [VehicleBrandController::class, 'destroy'])->name('vehicle-brands.destroy');

Route::get('/vehicle-types',                [VehicleTypeController::class, 'index'])->name('vehicle-types.index');
Route::get('/vehicle-types/create',         [VehicleTypeController::class, 'create'])->name('vehicle-types.create');
Route::post('/vehicle-types',               [VehicleTypeController::class, 'store'])->name('vehicle-types.store');
Route::get('/vehicle-types/{type}/edit',    [VehicleTypeController::class, 'edit'])->name('vehicle-types.edit');
Route::put('/vehicle-types/{type}',         [VehicleTypeController::class, 'update'])->name('vehicle-types.update');
Route::delete('/vehicle-types/{type}',      [VehicleTypeController::class, 'destroy'])->name('vehicle-types.destroy');

Route::get('/vehicle-models',               [VehicleModelController::class, 'index'])->name('vehicle-models.index');
Route::get('/vehicle-models/create',        [VehicleModelController::class, 'create'])->name('vehicle-models.create');
Route::post('/vehicle-models',              [VehicleModelController::class, 'store'])->name('vehicle-models.store');
Route::get('/vehicle-models/{model}/edit',  [VehicleModelController::class, 'edit'])->name('vehicle-models.edit');
Route::put('/vehicle-models/{model}',       [VehicleModelController::class, 'update'])->name('vehicle-models.update');
Route::delete('/vehicle-models/{model}',    [VehicleModelController::class, 'destroy'])->name('vehicle-models.destroy');
