<?php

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

        /*
        |--------------------------------------------------------------------------
        | Guest Redirect
        |--------------------------------------------------------------------------
        | Jika belum login lalu akses halaman yang butuh auth,
        | arahkan ke halaman login
        */

        $middleware->redirectGuestsTo(
            fn (Request $request) => route('login')
        );

        /*
        |--------------------------------------------------------------------------
        | Tidak redirect user yang sudah login saat buka /login
        |--------------------------------------------------------------------------
        | Supaya admin masih login lalu tetap bisa buka form login lagi
        | untuk masuk akun dosen / mahasiswa
        */

    })

    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })

    ->create();