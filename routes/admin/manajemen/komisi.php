<?php

use App\Http\Controllers\Admin\Management\CommissionController;
use Illuminate\Support\Facades\Route;

Route::prefix('management/commissions')->name('management.commissions.')->group(function () {
    Route::get('/', [CommissionController::class, 'index'])->name('index');
    Route::put('/{user}', [CommissionController::class, 'update'])->name('update');
});
