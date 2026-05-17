<?php
use App\Http\Controllers\Admin\MasterData\SparepartController;
use Illuminate\Support\Facades\Route;

Route::get('/spareparts',               [SparepartController::class, 'index'])->name('spareparts.index');
Route::get('/spareparts/create',        [SparepartController::class, 'create'])->name('spareparts.create');
Route::post('/spareparts',              [SparepartController::class, 'store'])->name('spareparts.store');
Route::get('/spareparts/{sparepart}/edit', [SparepartController::class, 'edit'])->name('spareparts.edit');
Route::put('/spareparts/{sparepart}',   [SparepartController::class, 'update'])->name('spareparts.update');
Route::delete('/spareparts/{sparepart}',[SparepartController::class, 'destroy'])->name('spareparts.destroy');
Route::post('/spareparts/quick-update',  [SparepartController::class, 'quickStockUpdate'])->name('spareparts.quick_update');
