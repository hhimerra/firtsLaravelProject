<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware(['web', 'auth', \App\Http\Middleware\CheckAdminRole::class])
                ->prefix('main')
                ->group(function () {
                    require base_path('routes/user.php');
                    require base_path('routes/address.php');
                    require base_path('routes/requests.php');
                });
            Route::middleware(['web', 'auth',])->prefix('client')->group(function () {
                require base_path('routes/client.php');
            });
        }
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(\App\Http\Middleware\logger::class);
        $middleware->redirectUsersTo(function (Request $request) {
            if ($request->user()->role === 'ROLE_ADMIN') {
                return '/main/requests';
            }
            return '/client';
        });
    })

    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );
    })->create();
