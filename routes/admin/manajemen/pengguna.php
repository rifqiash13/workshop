<?php
use App\Http\Controllers\Admin\Management\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/users', [UserController::class, 'index'])->name('users.index');
Route::post('/users', [UserController::class, 'store'])->name('users.store');
Route::put('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.update_role');
Route::post('/users/{user}/suspend', [UserController::class, 'toggleSuspend'])->name('users.suspend');
Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
