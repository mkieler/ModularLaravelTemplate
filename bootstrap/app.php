<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../src/core/Routes/web.php',
        commands: __DIR__.'/../src/core/Routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

$app->useAppPath(__DIR__.'/../src/core/app');
$app->useDatabasePath(__DIR__.'/../src/core/database');
$app->usePublicPath(__DIR__.'/../src/core/public');
$app->instance('path.resources', __DIR__.'/../src/core/resources');

return $app;
