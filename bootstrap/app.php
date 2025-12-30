<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        /*
        |--------------------------------------------------------------------------
        | Global Web Middleware
        |--------------------------------------------------------------------------
        */
        $middleware->appendToGroup('web', [
            \App\Http\Middleware\NoCache::class,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Middleware Aliases (Route Middleware)
        |--------------------------------------------------------------------------
        */
        $middleware->alias([
            'nocache'   => \App\Http\Middleware\NoCache::class,
            'eligible'  => \App\Http\Middleware\CheckAssessmentEligibility::class,
            'is_admin'  => \App\Http\Middleware\IsAdmin::class, // 👈 REQUIRED
            'allowed_user' => \App\Http\Middleware\CheckUserAllowed::class,

        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();
