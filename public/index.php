<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// T08: Root → /ar permanent redirect before Laravel bootstraps.
// .htaccess / RewriteRule cannot fire before PHP on this host config,
// and the LaravelLocalization middleware downgrades the status to 302.
// Intercepting here guarantees a clean 301 at the PHP entry point.
if (isset($_SERVER['REQUEST_URI']) && ($_SERVER['REQUEST_URI'] === '/' || $_SERVER['REQUEST_URI'] === '')) {
    header('Location: https://windowadv.com/ar', true, 301);
    exit;
}

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
(require_once __DIR__.'/../bootstrap/app.php')
    ->handleRequest(Request::capture());
