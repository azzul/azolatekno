<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Mencegah duplicate content: redirect 301 permanen setiap request yang datang
 * lewat hostname selain domain kanonik (APP_URL) ke domain kanonik tersebut.
 *
 * Kasus nyata yang memicu ini: mail.azolatekno.com ikut menyajikan seluruh
 * halaman Laravel yang sama persis (document root/vhost yang sama dengan
 * domain utama), dan ikut ter-index Google sebagai konten duplikat karena
 * tag canonical sebelumnya memakai request()->url() (mengikuti host request),
 * bukan host tetap. Middleware ini menutup celah itu di level aplikasi,
 * terlepas dari perbaikan DNS/vhost di sisi hosting.
 */
class ForceCanonicalHost
{
    public function handle(Request $request, Closure $next): Response
    {
        // Tidak bergantung pada APP_ENV/APP_URL (di production keduanya pernah ikut berisi
        // nilai lokal). Host kanonik diambil dari config 'canonical_url', dan hanya host
        // di bawah domain itu (mail., www., dst) yang dialihkan, jadi localhost aman.
        $canonicalHost = parse_url((string) config('app.canonical_url'), PHP_URL_HOST);
        $host = strtolower($request->getHost());

        if (
            $canonicalHost
            && $host !== strtolower($canonicalHost)
            && str_ends_with($host, '.' . strtolower($canonicalHost))
        ) {
            return redirect()->to(
                'https://' . $canonicalHost . $request->getRequestUri(),
                301
            );
        }

        return $next($request);
    }
}
