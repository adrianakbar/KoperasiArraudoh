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
        // Register audit trail middleware for web routes
        $middleware->web(append: [
            \App\Http\Middleware\LogUserActivity::class,
        ]);
        
        // Register alias for role based redirect
        $middleware->alias([
            'role.redirect' => \App\Http\Middleware\RoleBasedRedirect::class,
            'redirect.role' => \App\Http\Middleware\RedirectBasedOnRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
