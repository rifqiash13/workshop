<?php

use App\Http\Controllers\Admin\CRM\BroadcastController;
use Illuminate\Support\Facades\Route;

Route::get('/crm/broadcasts', [BroadcastController::class, 'index'])->name('crm.broadcasts.index');
Route::post('/crm/broadcasts', [BroadcastController::class, 'store'])->name('crm.broadcasts.store');
