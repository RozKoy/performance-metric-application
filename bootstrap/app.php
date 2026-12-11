<?php

use Illuminate\Http\Request;
use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\ThrottleRequestsException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            SetLocale::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (ThrottleRequestsException $exception, Request $request) {
            $seconds = (int) ($exception->getHeaders()['Retry-After'] ?? 60);
            $message = __('message.auth.rate_limited', ['seconds' => $seconds]);

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => $message,
                ], 429, $exception->getHeaders());
            }

            return back()
                ->withInput($request->only('email'))
                ->with('error', $message);
        });
    })->create();
