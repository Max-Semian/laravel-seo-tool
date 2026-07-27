<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SeoProjectController;
use App\Http\Controllers\SeoProjectAjaxController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->route('seo-tool.index');
});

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