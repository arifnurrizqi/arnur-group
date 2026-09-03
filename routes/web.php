<?php

use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::middleware('resolve.company')->group(function () {
    Route::get('/', [SiteController::class, 'home'])->name('site.home');

    Route::get('/news', [SiteController::class, 'contentIndex'])->name('news.index');
    Route::get('/blog', [SiteController::class, 'contentIndex'])->name('blog.index');
    Route::get('/blog/{slug}', [SiteController::class, 'contentShow'])->name('blog.show');

    Route::view('/tech.html', 'sites.tech');
    Route::view('/3dprint.html', 'sites.3dprint');
    Route::view('/sugar.html', 'sites.sugar');
    Route::view('/store.html', 'sites.store');
});
