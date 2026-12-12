<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KnowledgeBaseController;
use App\Http\Controllers\Admin\LeadManagementController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Public Portfolio, Blog & Localization
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/lang/{locale}', [HomeController::class, 'switchLocale'])->name('locale.switch');
Route::post('/contact', [HomeController::class, 'storeContact'])
    ->middleware('throttle:10,1')
    ->name('contact.store');

// Admin Authentication
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.submit');

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('portfolios', PortfolioController::class)->except(['show']);
        Route::resource('blog-categories', BlogCategoryController::class)->except(['show']);
        Route::resource('blog-posts', BlogPostController::class)->except(['show']);
        Route::resource('knowledge', KnowledgeBaseController::class)->except(['show']);

        Route::get('/leads', [LeadManagementController::class, 'leads'])->name('leads.index');
        Route::patch('/leads/{lead}/status', [LeadManagementController::class, 'updateLeadStatus'])->name('leads.status');
        Route::delete('/leads/{lead}', [LeadManagementController::class, 'destroyLead'])->name('leads.destroy');

        Route::get('/messages', [LeadManagementController::class, 'messages'])->name('messages.index');
        Route::patch('/messages/{message}/toggle-read', [LeadManagementController::class, 'toggleMessageRead'])->name('messages.toggle');
        Route::delete('/messages/{message}', [LeadManagementController::class, 'destroyMessage'])->name('messages.destroy');
    });
});
