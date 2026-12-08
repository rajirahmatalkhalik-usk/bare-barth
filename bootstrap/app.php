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
    ->withMiddleware(function (Middleware $middleware) {
        // ==========================================
        // MENDAFTARKAN MIDDLEWARE ADMIN
        // ==========================================
        $middleware->alias([
            'admin' => \App\Http\Middleware\IsAdmin::class,
        ]);

        // Render meneruskan request lewat proxy HTTPS: percayai header X-Forwarded-*
        // agar Laravel tahu koneksinya HTTPS (cookie secure, redirect, URL).
        $middleware->trustProxies(at: '*');

        // Bahasa tampilan (English / Indonesia) dari pilihan pengunjung
        $middleware->appendToGroup('web', \App\Http\Middleware\SetLocale::class);

        // Webhook Midtrans dikirim dari server Midtrans (tanpa token CSRF).
        // Keamanannya dijaga lewat verifikasi signature_key di MidtransController.
        $middleware->validateCsrfTokens(except: ['midtrans/callback']);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
