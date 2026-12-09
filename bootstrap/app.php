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
        // Paling awal di stack global: redirect 301 ke domain kanonik kalau request
        // datang dari hostname lain (mis. mail.azolatekno.com) sebelum session/cache
        // diproses. Lihat App\Http\Middleware\ForceCanonicalHost untuk konteksnya.
        $middleware->prepend(\App\Http\Middleware\ForceCanonicalHost::class);

        // Di luar stack web: membuang cookie sesi dan memberi Cache-Control publik pada
        // halaman yang lolos CacheResponse. Lihat App\Http\Middleware\PublicCacheHeaders.
        $middleware->prepend(\App\Http\Middleware\PublicCacheHeaders::class);

        // Didaftarkan ke grup 'web' (bukan append() global) supaya route sudah
        // ter-resolve saat middleware ini jalan — dibutuhkan supaya CacheResponse
        // bisa mengecek middleware DoNotCacheResponse pada route saat ini.
        $middleware->web(append: [
            \App\Http\Middleware\CacheResponse::class,
            \App\Http\Middleware\TrackAffiliateReferral::class,
        ]);

        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminAuthenticate::class,
            'affiliate.auth' => \App\Http\Middleware\AffiliateAuthenticate::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
