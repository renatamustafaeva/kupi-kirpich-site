<?php

use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

foreach (config('site.pages') as $path => $page) {
    Route::get($path, [SiteController::class, 'page'])->name($path === '/' ? 'home' : "site.$path");
}
Route::get('catalog/{slug}', [SiteController::class, 'product'])->name('site.product');
Route::post('zayavka', [SiteController::class, 'lead'])->middleware('throttle:5,10')->name('site.lead');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
