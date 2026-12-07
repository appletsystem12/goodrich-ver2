<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Fix SCRIPT_NAME when Apache includes /public/ in the script path but not in
// the REQUEST_URI. Happens with WAMP Alias setups and shared-hosting servers
// where the document root is the project root rather than public/.
if (isset($_SERVER['SCRIPT_NAME'], $_SERVER['REQUEST_URI'])
    && strpos($_SERVER['SCRIPT_NAME'], '/public/') !== false
    && strpos($_SERVER['REQUEST_URI'], '/public/') === false
) {
    foreach (['SCRIPT_NAME', 'PHP_SELF', 'ORIG_SCRIPT_NAME'] as $_k) {
        if (isset($_SERVER[$_k])) {
            $_SERVER[$_k] = str_replace('/public/', '/', $_SERVER[$_k]);
        }
    }
}

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
