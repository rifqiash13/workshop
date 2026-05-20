<?php

use App\Http\Controllers\Admin\OwnerNoteController;
use Illuminate\Support\Facades\Route;

Route::get('/owner-notes',                 [OwnerNoteController::class, 'index'])->name('owner-notes.index');
Route::post('/owner-notes',                [OwnerNoteController::class, 'store'])->name('owner-notes.store');
Route::put('/owner-notes/{note}',          [OwnerNoteController::class, 'update'])->name('owner-notes.update');
Route::post('/owner-notes/{note}/toggle',  [OwnerNoteController::class, 'togglePin'])->name('owner-notes.toggle-pin');
Route::delete('/owner-notes/{note}',       [OwnerNoteController::class, 'destroy'])->name('owner-notes.destroy');
