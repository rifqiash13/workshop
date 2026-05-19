<?php
use App\Http\Controllers\Admin\Management\PermissionController;
use Illuminate\Support\Facades\Route;

Route::get('/permissions', [PermissionController::class, 'index'])->name('permissions.index');
Route::put('/permissions/{user}', [PermissionController::class, 'update'])->name('permissions.update');
