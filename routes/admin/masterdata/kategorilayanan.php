<?php
use App\Http\Controllers\Admin\MasterData\ServiceCategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/service-categories',              [ServiceCategoryController::class, 'index'])->name('service-categories.index');
Route::get('/service-categories/create',       [ServiceCategoryController::class, 'create'])->name('service-categories.create');
Route::post('/service-categories',             [ServiceCategoryController::class, 'store'])->name('service-categories.store');
Route::get('/service-categories/{category}/edit', [ServiceCategoryController::class, 'edit'])->name('service-categories.edit');
Route::put('/service-categories/{category}',   [ServiceCategoryController::class, 'update'])->name('service-categories.update');
Route::delete('/service-categories/{category}',[ServiceCategoryController::class, 'destroy'])->name('service-categories.destroy');
