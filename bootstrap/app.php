<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\AdminMiddleware; // Make sure this import is present
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware(['web','auth','admin'])
                ->prefix('admin')
                ->name('admin.')
                ->group(base_path('routes/web/admin.php'));

            Route::middleware('api')->prefix('api')->group(base_path('routes/api/user.php'));
            Route::middleware('api')->prefix('api')->group(base_path('routes/api/driver.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'admin' => AdminMiddleware::class
        ]);
    })
    ->withMiddleware(function (Middleware $middleware) {
        // CSRF ko specific routes ke liye disable kren
        $middleware->validateCsrfTokens(except: [
            '/webhooks/*',
            '/webhooks/check-available-balance',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->create();
