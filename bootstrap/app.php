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
        $middleware->web(append: [
            \App\Http\Middleware\CheckSuspendedUser::class,
            \App\Http\Middleware\EnsureEmployeeProfileComplete::class,
            \App\Http\Middleware\CheckForUnreviewedBookings::class,
        ]);

        // Register the 'admin' alias for the admin role gate middleware
        $middleware->alias([
            'admin' => \App\Http\Middleware\EnsureAdminRole::class,
            'phone.filled' => \App\Http\Middleware\EnsurePhoneFilled::class,
            'role' => \App\Http\Middleware\CheckRole::class,
        ]);

        $middleware->redirectUsersTo(function (\Illuminate\Http\Request $request) {
            $user = $request->user();
            if ($user) {
                if ($user->isAdmin()) {
                    return route('dashboard');
                }
                if ($user->role === 'mechanic') {
                    return route('dashboard');
                }
                return route('dashboard');
            }
            return '/dashboard';
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
