<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

/*
|--------------------------------------------------------------------------
| Front Controller untuk InfinityFree
|--------------------------------------------------------------------------
| Salin file ini ke htdocs/index.php (timpa index.php bawaan Laravel).
| Struktur folder yang diharapkan:
|   htdocs/index.php            <- file ini
|   htdocs/css, js, images, ... <- hasil salinan public/
|   htdocs/laravel/             <- seluruh project Laravel (app, vendor, .env, dll)
|--------------------------------------------------------------------------
*/

if (file_exists($maintenance = __DIR__.'/laravel/storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__.'/laravel/vendor/autoload.php';

$app = require_once __DIR__.'/laravel/bootstrap/app.php';

$kernel = $app->make(Kernel::class);

$response = $kernel->handle(
    $request = Request::capture()
)->send();

$kernel->terminate($request, $response);
