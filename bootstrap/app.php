<?php

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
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
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (Throwable $throwable, Request $request) {
            // Check if the request is for an API
            if (! $request->is('api/*')) {
                return null;
            }

            switch (get_class($throwable)) {
                // Handle model not found exceptions
                case $throwable instanceof ModelNotFoundException:
                    $model = class_basename($throwable->getModel()) ?? 'Resource';

                    return response()->json(['message' => "{$model} not found."], Response::HTTP_NOT_FOUND);

                    // Handle validation exceptions
                case $throwable instanceof ValidationException:
                    return response()->json([
                        'message' => 'asdf '.$throwable->validator->errors()->first(),
                        'errors' => $throwable->errors(),
                    ], Response::HTTP_UNPROCESSABLE_ENTITY);

                    // Handle route not found exceptions
                case $throwable instanceof NotFoundHttpException:
                    $previous = $throwable->getPrevious();

                    // If the previous exception is a ModelNotFoundException, we can provide a more specific message
                    if ($previous instanceof ModelNotFoundException) {
                        $model = class_basename($previous->getModel()) ?? 'Resource';

                        return response()->json(['message' => "{$model} not found."], Response::HTTP_NOT_FOUND);
                    }

                    return response()->json(['message' => 'Resource not found.'], Response::HTTP_NOT_FOUND);

                default:
                    return response()->json([
                        'message' => 'An unexpected error occurred.',
                    ], Response::HTTP_INTERNAL_SERVER_ERROR);
            }
        });
    })->create();
