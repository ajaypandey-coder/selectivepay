<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Register SelectivePay HMAC & security middleware alias
        $middleware->alias([
            'sp.auth' => \App\Http\Middleware\VerifySelectivePaySignature::class,
             'sp.admin' => \App\Http\Middleware\VerifyAdminAccess::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Force JSON error responses for all API routes
        $exceptions->shouldRenderJsonWhen(function (Request $request, \Throwable $e) {
            if ($request->is('api/*')) {
                return true;
            }

            return $request->expectsJson();
        });
    })->create();