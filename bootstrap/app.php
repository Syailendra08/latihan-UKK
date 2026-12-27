<?php
use App\Http\Middleware\isAdmin;
use App\Http\Middleware\isGuest;
use App\Http\Middleware\isMurid;
use App\Http\Middleware\isStaff;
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
        $middleware->alias([
            'isGuest' => isGuest::class,
            'admin' => isAdmin::class,
            'petugas' => isStaff::class,
            'murid' => isMurid::class,


        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
