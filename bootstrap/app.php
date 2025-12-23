<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

// Application bootstrap. This file configures the application instance used
// by the runtime. The fluent API here wires up routing, middleware, and
// exception handling before creating the final Application instance.
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        // `web` points to the HTTP route definitions for browser requests.
        web: __DIR__.'/../routes/web.php',
        // `commands` registers console commands for Artisan.
        commands: __DIR__.'/../routes/console.php',
        // `health` exposes a simple health-check endpoint used by process managers.
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Register global or pipeline middleware here when needed. Leaving
        // this closure empty keeps middleware registration in other parts
        // of the app (service providers, route definitions, etc.).
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Customize exception handling / reporting bindings here if required.
    })->create();
