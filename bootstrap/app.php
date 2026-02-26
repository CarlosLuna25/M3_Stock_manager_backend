<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Middleware aliases
        $middleware->alias([
            'auth.token' => \App\Http\Middleware\AuthenticateWithToken::class,
            'user.active' => \App\Http\Middleware\EnsureUserActive::class,
            'role' => \App\Http\Middleware\CheckRole::class,
        ]);
        
        // Aplicar ForceJsonResponse a todas las rutas API
        $middleware->group('api', [
            \App\Http\Middleware\ForceJsonResponse::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Manejar excepciones de validación en API
        $exceptions->render(function (\Illuminate\Validation\ValidationException $e, $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => 'Error de validación',
                    'errors' => $e->errors(),
                ], 422);
            }
        });

        // Manejar excepciones generales en API
        $exceptions->render(function (\Throwable $e, $request) {
            if ($request->is('api/*')) {
                $statusCode = method_exists($e, 'getStatusCode') ? $e->getStatusCode() : 500;
                
                // Si es un error 500, no mostrar detalles en producción
                if ($statusCode === 500 && app()->environment('production')) {
                    return response()->json([
                        'message' => 'Error interno del servidor',
                    ], 500);
                }

                return response()->json([
                    'message' => $e->getMessage() ?: 'Error en el servidor',
                    'error' => class_basename($e),
                ], $statusCode >= 100 && $statusCode < 600 ? $statusCode : 500);
            }
        });
    })->create();
