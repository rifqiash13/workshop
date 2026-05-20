<?php

use App\Http\Controllers\Admin\CRM\FeedbackController;
use Illuminate\Support\Facades\Route;

Route::get('/crm/feedback', [FeedbackController::class, 'index'])->name('crm.feedback.index');
Route::post('/crm/feedback/{feedback}/reply', [FeedbackController::class, 'reply'])->name('crm.feedback.reply');
