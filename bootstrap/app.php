<?php

use App\Http\Middleware\Backend\BackendAuthUserMiddleware;
use App\Http\Middleware\Backend\BackendRoleMiddleware;
use App\Http\Middleware\Backend\ModuleIsActiveMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))

    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'backend' => BackendAuthUserMiddleware::class,
            'role' => BackendRoleMiddleware::class,
            'module.active' => ModuleIsActiveMiddleware::class,
        ]);
        $middleware->validateCsrfTokens(except: [
            'registration/*',
            'https://entegrasyon.asseco-see.com.tr/*'
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
