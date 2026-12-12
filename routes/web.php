<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\CvController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HeroSliderController;
use App\Http\Controllers\Admin\KnowledgeBaseController;
use App\Http\Controllers\Admin\LeadManagementController;
use App\Http\Controllers\Admin\MediaAuditController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\ServicePillarController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Public Portfolio, Blog, CV Dossier & Localization
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/cv', [HomeController::class, 'cv'])->name('cv');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/lang/{locale}', [HomeController::class, 'switchLocale'])->name('locale.switch');
Route::post('/contact', [HomeController::class, 'storeContact'])
    ->middleware('throttle:10,1')
    ->name('contact.store');

// Admin Authentication & Executive CMS
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.submit');

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('sliders', HeroSliderController::class)->except(['show']);
        Route::patch('/sliders/{slider}/toggle', [HeroSliderController::class, 'toggle'])->name('sliders.toggle');
        Route::patch('/sliders/{slider}/move', [HeroSliderController::class, 'move'])->name('sliders.move');

        Route::redirect('/service', '/admin/services');
        Route::resource('services', ServicePillarController::class)->except(['show']);
        Route::resource('portfolios', PortfolioController::class)->except(['show']);
        Route::resource('blog-categories', BlogCategoryController::class)->except(['show']);
        Route::resource('blog-posts', BlogPostController::class)->except(['show']);
        Route::resource('partners', PartnerController::class)->except(['show']);
        Route::resource('testimonials', TestimonialController::class)->except(['show']);
        Route::post('/cv/profile', [CvController::class, 'updateProfile'])->name('cv.profile.update');
        Route::resource('cv', CvController::class)->except(['show']);
        Route::resource('knowledge', KnowledgeBaseController::class)->except(['show']);

        Route::get('/chat-logs', [MediaAuditController::class, 'chatLogs'])->name('chat-logs.index');

        Route::get('/leads', [LeadManagementController::class, 'leads'])->name('leads.index');
        Route::patch('/leads/{lead}/status', [LeadManagementController::class, 'updateLeadStatus'])->name('leads.status');
        Route::delete('/leads/{lead}', [LeadManagementController::class, 'destroyLead'])->name('leads.destroy');

        Route::get('/messages', [LeadManagementController::class, 'messages'])->name('messages.index');
        Route::patch('/messages/{message}/toggle-read', [LeadManagementController::class, 'toggleMessageRead'])->name('messages.toggle');
        Route::delete('/messages/{message}', [LeadManagementController::class, 'destroyMessage'])->name('messages.destroy');

        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');

        Route::get('/media', [MediaAuditController::class, 'media'])->name('media.index');
        Route::post('/media', [MediaAuditController::class, 'uploadMedia'])->name('media.upload');
        Route::delete('/media', [MediaAuditController::class, 'deleteMedia'])->name('media.delete');

        Route::get('/audit-logs', [MediaAuditController::class, 'auditLogs'])->name('audit-logs.index');
    });
});
