<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',      // Routing antarmuka web
        api: __DIR__.'/../routes/api.php',      // Routing layanan API
        commands: __DIR__.'/../routes/console.php',
        health: '/up',                          // endpoint pemeriksaan kesehatan
    )
    ->withMiddleware(function (Middleware $middleware) {
        // pendaftaran middleware dilakukan di sini (dipakai pada Modul 6)
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // penyesuaian penanganan eksepsi
    })->create();
