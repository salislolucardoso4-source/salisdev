<?php

use App\Http\Controllers\Api\ChatController;
use App\Http\Controllers\Api\LeadController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Salisdev Public AI, Lead Capture & Analytics API Routes
|--------------------------------------------------------------------------
| Protected with web session/CSRF verification and rate limiting.
*/
Route::middleware(['web', 'throttle:20,1'])->group(function () {
    Route::post('/chat', [ChatController::class, 'chat'])->name('api.chat');
    Route::post('/leads', [LeadController::class, 'store'])->name('api.leads.store');
    Route::post('/portfolios/{portfolio}/view', [ChatController::class, 'trackPortfolioView'])->name('api.portfolios.view');
});
