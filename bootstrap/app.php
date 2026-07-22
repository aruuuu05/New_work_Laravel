<?php

use App\Http\Middleware\AuthenticateToken;
use App\Http\Middleware\RequireJson;
use App\Support\ApiResponse;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

return Application::configure(
    basePath: dirname(__DIR__)
)
    ->withRouting(
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up'
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->api(
            prepend: [
                RequireJson::class,
            ]
        );

        $middleware->alias([
            'auth.token' => AuthenticateToken::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            function (
                Request $request,
                Throwable $exception
            ): bool {
                return true;
            }
        );

        $exceptions->render(
            function (ValidationException $exception) {
                return ApiResponse::error(
                    'Validation failed.',
                    $exception->errors(),
                    422
                );
            }
        );

        $exceptions->render(
            function (AuthenticationException $exception) {
                $message = $exception->getMessage()
                    ?: 'Unauthenticated.';

                return ApiResponse::error(
                    $message,
                    null,
                    401
                );
            }
        );

        $exceptions->render(
            function (ModelNotFoundException $exception) {
                return ApiResponse::error(
                    'Resource not found.',
                    null,
                    404
                );
            }
        );

        $exceptions->render(
            function (HttpExceptionInterface $exception) {
                $message = $exception->getMessage()
                    ?: 'Request failed.';

                return ApiResponse::error(
                    $message,
                    null,
                    $exception->getStatusCode()
                );
            }
        );

        $exceptions->render(
            function (Throwable $exception) {
                $message = config('app.debug')
                    ? $exception->getMessage()
                    : 'Internal server error.';

                return ApiResponse::error(
                    $message,
                    null,
                    500
                );
            }
        );
    })
    ->create();