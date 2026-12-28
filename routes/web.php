<?php

use App\Http\Controllers\EditorController;
use App\Http\Controllers\SiteController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'page'])->name('home');
Route::get('catalog/{slug}', [SiteController::class, 'product'])->name('site.product');
Route::get('robots.txt', [SiteController::class, 'robots']);
Route::get('sitemap.xml', [SiteController::class, 'sitemap']);
Route::post('zayavka', [SiteController::class, 'lead'])->middleware('throttle:5,10')->name('site.lead');

Route::middleware(AdminOnly::class)->prefix('redaktor')->controller(EditorController::class)->group(function () {
    Route::post('fajl', 'upload');
    Route::post('{block}', 'update');
    Route::post('{block}/otmena', 'undo');
    Route::post('{block}/mesto', 'move');
    Route::post('{block}/novyj', 'add');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';

// Остальные адреса ищем среди страниц из админки.
Route::fallback([SiteController::class, 'page']);
