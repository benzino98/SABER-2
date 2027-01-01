<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// When rewritten from /saber-2/ into /saber-2/public_html/saber-2/index.php,
// normalize SCRIPT_NAME so Laravel strips the /saber-2 base path properly.
if (isset($_SERVER['SCRIPT_NAME']) && str_contains($_SERVER['SCRIPT_NAME'], '/public_html/saber-2/')) {
    $_SERVER['SCRIPT_NAME'] = str_replace('/public_html/saber-2/', '/', $_SERVER['SCRIPT_NAME']);
    $_SERVER['PHP_SELF'] = $_SERVER['SCRIPT_NAME'];
}

$corePath = match (true) {
    is_dir(__DIR__.'/core/vendor') => __DIR__.'/core',
    is_dir(__DIR__.'/../../saber-2/vendor') => __DIR__.'/../../saber-2',
    default => dirname(__DIR__),
};

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = $corePath.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require $corePath.'/vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once $corePath.'/bootstrap/app.php';

if ($corePath !== dirname(__DIR__)) {
    $app->usePublicPath(__DIR__);
}

$app->handleRequest(Request::capture());
