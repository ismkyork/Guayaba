<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\CheckRole; //  middleware de roles
use \App\Http\Middleware\EnsureInvitationIsActivated;
use App\Http\Middleware\EnsureProPlan;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        
        // Enciende Inertia y pasa las variables globales a Vue 
        $middleware->web(append: [
            \App\Http\Middleware\HandleInertiaRequests::class,
            \Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets::class,
        ]);

        // Alias de middlewares para proteger rutas
        $middleware->alias([
            'role' => CheckRole::class,
            'check_invitation' => EnsureInvitationIsActivated::class,
            'pro' => EnsureProPlan::class,
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();