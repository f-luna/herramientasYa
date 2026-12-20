<?php

use App\Http\Controllers\Site\ContactController;
use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\SitemapController;
use App\Http\Controllers\Site\ToolController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/herramientas', [ToolController::class, 'index'])->name('tools.index');
Route::get('/categorias/{category:slug}', [ToolController::class, 'category'])->name('categories.show');
Route::get('/herramientas/{tool:slug}', [ToolController::class, 'show'])->name('tools.show');

Route::get('/contacto', ContactController::class)->name('contact');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

Route::get('/robots.txt', function () {
    $content = "User-agent: *\nAllow: /\nDisallow: /admin\n\nSitemap: ".url('/sitemap.xml')."\n";

    return response($content)->header('Content-Type', 'text/plain; charset=UTF-8');
})->name('robots');
