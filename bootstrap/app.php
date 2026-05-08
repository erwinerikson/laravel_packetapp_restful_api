<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->appendToGroup('user-auth', [
            'auth',
            \App\Http\Middleware\ApiAuthUserMiddleware::class,
        ]);
    })
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->appendToGroup('courier-auth', [
            'auth',
            \App\Http\Middleware\ApiAuthCourierMiddleware::class,
        ]);
    })
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->appendToGroup('seller-auth', [
            'auth',
            \App\Http\Middleware\ApiAuthSellerMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    "header" => [
                        "statusCode" => 404,
                        "responseType" => "application/json"
                    ],
                    "message" => "Resource not found",
                    "data" => null
                ], 404);
            }
        });

        $exceptions->render(function (ValidationException $e, Request $request) {
            return response()->json([
                "header" => [
                    "statusCode" => 422,
                    "responseType" => "application/json"
                ],
                "message" => "The given data was invalid.",
                "data" => $e->errors()
            ], 422);
        });
    })->create();
