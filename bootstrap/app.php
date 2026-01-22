<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Laravel\Sanctum\Http\Middleware\CheckAbilities;
use Laravel\Sanctum\Http\Middleware\CheckForAnyAbility;
use Illuminate\Http\Request;

use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\Routing\Exception\RouteNotFoundException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Validation\ValidationException;
use Illuminate\Session\Middleware\StartSession;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        // $middleware->group('web', [
        //     \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
        //     \Illuminate\Session\Middleware\StartSession::class,
        // ]);
        // $middleware->group('api', [
        //     \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
        //     \Illuminate\Session\Middleware\StartSession::class,
        // ]);

        $middleware->statefulApi();
        $middleware->redirectGuestsTo(fn (Request $request) => route('app.auth'));

        $middleware->alias([
            'abilities' => CheckAbilities::class,
            'ability' => CheckForAnyAbility::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {

        $exceptions->shouldRenderJsonWhen(function (Request $request, Throwable $e) {
            if ($request->is('api/*')) {
                return true;
            }

            return $request->expectsJson();
        });
        $exceptions->render(function (Throwable $e, Request $request) {
            // dd($e);
            if ($request->is('api/*')) {
                if($e instanceof MethodNotAllowedHttpException){
                    return response()->json([
                        'success' => false,
                        'message' => $e->getMessage(),
                        'data' => null
                    ], 405);
                } else if($e instanceof NotFoundHttpException || $e instanceof RouteNotFoundException){
                    return response()->json([
                        'success' => false,
                        'message' => $e->getMessage(),
                        'data' => null
                    ], 404);
                } else if($e instanceof AuthenticationException || $e instanceof ValidationException){
                    return response()->json([
                        'success' => false,
                        'message' => $e->getMessage(),
                        'data' => null
                    ], 401);
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => $e->getMessage(),
                        'data' => null
                    ], 500);
                }
            }
        });

    })->create();
