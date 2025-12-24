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
        // 👇 Register NoCache middleware for all web routes
        $middleware->appendToGroup('web', [
            \App\Http\Middleware\NoCache::class,
        ]);

        // 👇 Register route aliases for custom middleware
        $middleware->alias([
            'nocache'   => \App\Http\Middleware\NoCache::class,
            'eligible'  => \App\Http\Middleware\CheckAssessmentEligibility::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();
