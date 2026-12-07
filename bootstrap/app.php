<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $handleExpiredSession = function (Request $request) {
            if ($request->hasSession()) {
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sesi telah diperbarui, silakan coba lagi.',
                    'csrf_token' => csrf_token(),
                ], 419);
            }

            if ($request->is('logout') || !auth()->check()) {
                return redirect()->route('login')
                    ->with('status', 'Sesi sebelumnya telah kedaluwarsa dan dibersihkan. Silakan login kembali.');
            }

            return redirect()->back()
                ->withInput($request->except('_token', 'password', 'password_confirmation'))
                ->with('status', 'Sesi telah diperbarui, silakan coba lagi.');
        };

        $exceptions->render(function (TokenMismatchException $e, Request $request) use ($handleExpiredSession) {
            return $handleExpiredSession($request);
        });

        $exceptions->render(function (HttpExceptionInterface $e, Request $request) use ($handleExpiredSession) {
            if ($e->getStatusCode() === 419) {
                return $handleExpiredSession($request);
            }
        });
    })->create();
