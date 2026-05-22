<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectGuestsTo('/login');
        $middleware->redirectUsersTo(function () {
            $user = auth()->user();
            if ($user?->isAdmin()) {
                return route('admin.dashboard');
            }
            if ($user?->telefono_verificado) {
                return route('dashboard');
            }
            return route('verify-otp');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
