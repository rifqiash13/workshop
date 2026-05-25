<?php

use App\Http\Controllers\Admin\Inventory\MarginController;
use Illuminate\Support\Facades\Route;

Route::prefix('inventory')->name('inventory.')->group(function () {
    Route::get('/margins', [MarginController::class, 'index'])->name('margins.index');
    Route::get('/margins/create', [MarginController::class, 'create'])->name('margins.create');
    Route::post('/margins/update', [MarginController::class, 'updateBulk'])->name('margins.update');
});
