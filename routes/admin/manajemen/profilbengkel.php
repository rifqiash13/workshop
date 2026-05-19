<?php
use App\Http\Controllers\Admin\Management\WorkshopProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/workshop',  [WorkshopProfileController::class, 'index'])->name('workshop.index');
Route::post('/workshop', [WorkshopProfileController::class, 'update'])->name('workshop.update');
Route::delete('/workshop/logo', [WorkshopProfileController::class, 'deleteLogo'])->name('workshop.delete-logo');
