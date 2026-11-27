<?php

use App\Http\Middleware\CekPeran;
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
        $middleware->alias(['peran' => CekPeran::class]);
        // tamu yang membuka halaman terkunci diarahkan ke halaman masuk
        $middleware->redirectGuestsTo(fn () => route('login'));
        // user yang sudah login lalu membuka /masuk atau /daftar diarahkan ke halaman perannya
        $middleware->redirectUsersTo(fn (Request $request) => $request->user()->isAdmin() ? route('admin.antrean') : route('katalog'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
