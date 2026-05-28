<?php

use App\Http\Controllers\Admin\Management\SopController;
use Illuminate\Support\Facades\Route;

Route::prefix('management/sops')->name('management.sops.')->group(function () {
    Route::get('/', [SopController::class, 'index'])->name('index');
    Route::post('/', [SopController::class, 'store'])->name('store');
    Route::put('/{sop}', [SopController::class, 'update'])->name('update');
    Route::delete('/{sop}', [SopController::class, 'destroy'])->name('destroy');
});
