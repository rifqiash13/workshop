<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Inventory\RestockController;
use App\Http\Controllers\Admin\Inventory\OpnameController;
use App\Http\Controllers\Admin\Inventory\HistoryController;

Route::prefix('inventory')->name('inventory.')->group(function () {
    // Restock
    Route::get('restock', [RestockController::class, 'index'])->name('restock.index');
    Route::get('restock/create', [RestockController::class, 'create'])->name('restock.create');
    Route::post('restock', [RestockController::class, 'store'])->name('restock.store');

    // Opname
    Route::get('opname', [OpnameController::class, 'index'])->name('opname.index');
    Route::get('opname/create', [OpnameController::class, 'create'])->name('opname.create');
    Route::post('opname', [OpnameController::class, 'store'])->name('opname.store');

    // History
    Route::get('history', [HistoryController::class, 'index'])->name('history.index');
});
