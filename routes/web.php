<?php

// Permanently redirect root URL to Arabic home (T08)
// Using raw Symfony response to bypass any middleware that might downgrade the status
Route::get('/', function () {
    return new \Symfony\Component\HttpFoundation\RedirectResponse('/ar', 301);
});

    include 'front.php';
    include 'dashboard.php';

Route::get('/sitemap.xml', function () {
    $sitemapPath = public_path('sitemap.xml');
    // Only regenerate if file doesn't exist or is older than 6 hours
    if (!file_exists($sitemapPath) || filemtime($sitemapPath) < now()->subHours(6)->timestamp) {
        \App\Services\SiteMapService::generate();
    }
    return response()->file($sitemapPath, [
        'Content-Type' => 'application/xml',
    ]);
});

Route::get('/llms.txt', function () {
    return response()->file(public_path('llms.txt'), [
        'Content-Type' => 'text/plain; charset=utf-8',
    ]);
});

Route::get('/llms-full.txt', function () {
    return response()->file(public_path('llms-full.txt'), [
        'Content-Type' => 'text/plain; charset=utf-8',
    ]);
});
