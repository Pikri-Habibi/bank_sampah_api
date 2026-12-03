<?php

use App\Http\Middleware\EnsureUserHasRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Mengaktifkan autentikasi berbasis sesi untuk API Sanctum
        $middleware->statefulApi();

        // Pengalihan standar Laravel 11 untuk guest & authenticated users
        $middleware->redirectTo(
            guests: '/login',
            users: '/admin/dashboard'
        );

        $middleware->alias([
            'role' => EnsureUserHasRole::class,
            'active' => \App\Http\Middleware\EnsureUserIsActive::class,
            'nasabah.password' => \App\Http\Middleware\EnsureNasabahHasPassword::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
