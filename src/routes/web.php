<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SeoProjectController;
use App\Http\Controllers\SeoProjectAjaxController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BonusController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AdminBonusController;
use App\Http\Controllers\Admin\BonusParserController;
use App\Http\Controllers\Admin\AffiliateController;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AuthController::class, 'login'])->name('login');
    Route::post('login', [AuthController::class, 'authenticate'])->name('authenticate');
    Route::get('logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('admin')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('moderation', [AdminBonusController::class, 'moderation'])->name('moderation');
        Route::post('bonuses/{bonus}/approve', [AdminBonusController::class, 'approve'])->name('bonuses.approve');
        Route::post('bonuses/{bonus}/reject', [AdminBonusController::class, 'reject'])->name('bonuses.reject');
        Route::post('bonuses/{bonus}/toggle-featured', [AdminBonusController::class, 'toggleFeatured'])->name('bonuses.toggle-featured');
        Route::delete('bonuses/{bonus}', [AdminBonusController::class, 'destroy'])->name('bonuses.destroy');
        Route::get('parser', function () { return view('admin.parser'); })->name('parser');
        Route::post('parser', [BonusParserController::class, 'parse'])->name('parse');
        Route::get('affiliate', [AffiliateController::class, 'index'])->name('affiliate');
        Route::post('affiliate/fetch', [AffiliateController::class, 'fetch'])->name('affiliate.fetch');
    });
});

// Bonuses
Route::prefix('bonuses')->name('bonuses.')->group(function () {
    Route::get('/', [BonusController::class, 'index'])->name('index');
    Route::get('{bonus:slug}', [BonusController::class, 'show'])->name('show');
});

// Brands
Route::prefix('brands')->name('brands.')->group(function () {
    Route::get('/', [BrandController::class, 'index'])->name('index');
    Route::get('{brand:slug}', [BrandController::class, 'show'])->name('show');
});

// SEO Tool
Route::prefix('seo-tool')->name('seo-tool.')->group(function () {
    Route::get('/', [SeoProjectController::class, 'index'])->name('index');
    Route::post('/', [SeoProjectController::class, 'store'])->name('store');
    Route::get('{project}', [SeoProjectController::class, 'show'])->name('show');
    Route::delete('{project}', [SeoProjectController::class, 'destroy'])->name('destroy');
});

Route::prefix('ajax/seo-tool')->name('ajax.seo-tool.')->group(function () {
    Route::post('{project}/scrape', [SeoProjectAjaxController::class, 'scrape'])->name('scrape');
    Route::post('{project}/generate-structure', [SeoProjectAjaxController::class, 'generateStructure'])->name('generate-structure');
    Route::post('{project}/generate-content', [SeoProjectAjaxController::class, 'generateContent'])->name('generate-content');
    Route::post('{project}/generate-linkbuilding', [SeoProjectAjaxController::class, 'generateLinkbuilding'])->name('generate-linkbuilding');
    Route::post('{project}/generate-rewrite', [SeoProjectAjaxController::class, 'generateRewrite'])->name('generate-rewrite');
    Route::get('{project}/status', [SeoProjectAjaxController::class, 'status'])->name('status');
});