<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
    $middleware->redirectGuestsTo(
        fn (Request $request) => $request->is('api/*')
            ? null
            : route('login')
    );
})
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (
    \Illuminate\Auth\AuthenticationException $exception,
    Request $request
) {
    if ($request->is('api/*')) {
        return response()->json([
            'message' => 'Unauthenticated.',
        ], 401);
    }
});
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
        $exceptions->render(function (NotFoundHttpException $exception, Request $request) {
    if ($request->is('api/*')) {
        return response()->json([
    'error' => [
        'code' => 'not_found',
        'message' => 'No dish with id 9999.',
        'meta' => [
            'id' => 9999,
        ],
    ],
], 404);
    }
});
    })->create();
