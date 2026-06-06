<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

foreach ($app->make('router')->getRoutes() as $route) {
    if ($route->uri() === '/') {
        print_r($route->gatherMiddleware());
    }
}
