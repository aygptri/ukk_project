<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\CheckRole;
use App\Http\Middleware\RedirectIfAuthenticated;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => CheckRole::class,
        ]);
        
        $middleware->redirectGuestsTo('/login');
        $middleware->redirectUsersTo(function () {
            if (Auth::check()) {
                $user = Auth::user();
                
                if ($user->hasRole('admin')) {
                    return '/admin/peminjaman';
                }
                
                if ($user->hasRole('petugas')) {
                    return '/petugas/pantauan';
                }
            }
            
            return '/dashboard';
        });
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();