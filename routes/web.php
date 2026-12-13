<?php

use App\Http\Controllers\SiteController;
use App\Http\Controllers\ProductLandingController;
use Illuminate\Support\Facades\Route;

Route::middleware('resolve.company')->group(function () {
    Route::get('/', [SiteController::class, 'home'])->name('site.home');

    Route::get('/news', [SiteController::class, 'contentIndex'])->name('news.index');
    Route::get('/blog', [SiteController::class, 'contentIndex'])->name('blog.index');
    Route::get('/blog/{slug}', [SiteController::class, 'contentShow'])->name('blog.show');
    Route::get('/projects', [SiteController::class, 'projects'])->name('projects.index');
    Route::get('/projects/{slug}', [SiteController::class, 'projectShow'])->name('projects.show');
    Route::get('/products', [SiteController::class, 'products'])->name('products.index');
    Route::get('/products/{slug}', [SiteController::class, 'productShow'])->name('products.show');
    Route::post('/inquiries', [SiteController::class, 'inquiry'])->middleware('throttle:6,1')->name('inquiries.store');
    Route::get('/sitemap.xml', [SiteController::class, 'sitemap'])->name('sitemap');
    Route::get('/robots.txt', [SiteController::class, 'robots'])->name('robots');
    Route::get('/pages/{slug}', [SiteController::class, 'page'])->name('pages.show');
    Route::get('/{landing}', [ProductLandingController::class, 'show'])
        ->whereIn('landing', array_keys(config('product-landings')))
        ->name('product-landings.show');
});
