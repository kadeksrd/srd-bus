<?php
// Additional routes to add to routes/web.php

use App\Http\Controllers\SitemapController;

// Sitemap & Robots
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt',  [SitemapController::class, 'robots'])->name('robots');
