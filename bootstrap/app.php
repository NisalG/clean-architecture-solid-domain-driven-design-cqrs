<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withProviders([
        \App\Providers\EventServiceProvider::class,
    ])
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    // ->withExceptions(function (Exceptions $exceptions): void {
    //     //
    // })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->renderable(function (App\Domain\Order\Exceptions\OrderModificationException $e, $request) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'error_code' => $e->getCode(),
                'context' => $e->getContext() ?: null,
            ], 422); // Using 422 for validation errors
        });
    })
    ->create();
