<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\RedirectIfAuthenticated;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'guest.redirect' => RedirectIfAuthenticated::class,
        ]);
    })
   ->withExceptions(function (Exceptions $exceptions): void {

    $exceptions->shouldRenderJsonWhen(function ($request, $e) {
        return $request->is('api/*');
    });

    // 401
    $exceptions->render(function (\Illuminate\Auth\AuthenticationException $e, $request) {
        return response()->json([
            'message' => 'Unauthorized'
        ], 401);
    });

    // 403
    $exceptions->render(function (\Illuminate\Auth\Access\AuthorizationException $e, $request) {
        return response()->json([
            'message' => 'Forbidden'
        ], 403);
    });

        // 404 (Model not found)
    $exceptions->render(function (ModelNotFoundException $e, $request) {
        if ($request->is('api/*')) {
            return response()->json([
                'message' => 'Not Found'
            ], 404);
        }
    });

    // 404 (Route not found)
    $exceptions->render(function (NotFoundHttpException $e, $request) {
        if ($request->is('api/*')) {
            return response()->json([
                'message' => 'Not Found'
            ], 404);
        }
    });

    })
    ->create();