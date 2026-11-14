<?php

use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\EnsureUserIsAdminMaster;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Register named middleware aliases
        $middleware->alias([
            'admin'        => EnsureUserIsAdmin::class,
            'admin_master' => EnsureUserIsAdminMaster::class,
            'active'       => EnsureUserIsActive::class,
        ]);

        // Enforce active account check across all web requests
        $middleware->web(append: [
            EnsureUserIsActive::class,
        ]);

        // Unauthenticated guests visiting protected routes are redirected to /login.
        $middleware->redirectGuestsTo(fn () => route('login'));

        // Authenticated users visiting /login or /register are redirected according to database role:
        // Admin / AdminMaster → /admin/dashboard, User → /dashboard.
        $middleware->redirectUsersTo(function (Request $request) {
            if ($request->user()?->isAdmin()) {
                return route('admin.dashboard');
            }

            return route('dashboard');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
