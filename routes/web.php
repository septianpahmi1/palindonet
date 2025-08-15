<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SitemapController;

Route::get('/', function () {
    return view('frontend.index');
});
Route::get('/generate-sitemap', [SitemapController::class, 'generate'])
    ->name('sitemap.generate');
