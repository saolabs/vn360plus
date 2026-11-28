<?php

use App\Http\Middleware\AuthenticateSession;
use Illuminate\Contracts\Auth\Middleware\AuthenticatesRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Log;
use Saola\Core\Exceptions\ExceptionHandler;
use Saola\Core\Http\Middleware\AdminMiddleware;
use Saola\Core\Http\Middleware\Next;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        apiPrefix: '', // System::context('api') owns the API prefix and route metadata.
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(prepend: [
            \App\Http\Middleware\SetLocaleFromUrl::class,
        ]);
        $middleware->web(append: [
            \App\Http\Middleware\SecurityHeadersMiddleware::class,
        ]);
        $middleware->prependToPriorityList(AuthenticatesRequests::class, AuthenticateSession::class);
        $middleware->alias([
            'admin' => AdminMiddleware::class,
            'next' => Next::class,
            'session.auth' => AuthenticateSession::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Custom exception handling cho API requests
        $exceptions->render(function (Throwable $e, $request) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return ExceptionHandler::handleApiException($request, $e);
            }
        });

        // Log tất cả exceptions
        $exceptions->report(function (Throwable $e) {
            if (ExceptionHandler::shouldReport($e)) {
                Log::error('Exception reported', [
                    'exception' => get_class($e),
                    'message' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                ]);
            }
        });
    })->create();
