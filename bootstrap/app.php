<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->renderable(function (NotFoundHttpException $e, $request) {
            // #region agent log
            $logPath = dirname(__DIR__) . '/.cursor/debug-d39c60.log';
            $payload = [
                'sessionId' => 'd39c60',
                'hypothesisId' => 'H1-H5',
                'location' => 'bootstrap/app.php:404-handler',
                'message' => '404 response',
                'data' => [
                    'path' => $request?->path(),
                    'method' => $request?->method(),
                    'fullUrl' => $request?->fullUrl(),
                    'routeName' => $request?->route()?->getName(),
                ],
                'timestamp' => (int) (microtime(true) * 1000),
            ];
            @file_put_contents($logPath, json_encode($payload) . "\n", LOCK_EX | FILE_APPEND);
            // #endregion
            return null;
        });
    })->create();
