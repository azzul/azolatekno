<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Halaman publik yang lolos full-page cache tidak butuh cookie sesi, dan cookie
 * itu membuat CDN (Cloudflare) menolak menyimpan HTML-nya. Middleware ini berada
 * di luar stack web, sehingga bisa membuang Set-Cookie yang ditambahkan session
 * middleware dan memberi Cache-Control publik (berlaku bila CDN diatur untuk
 * meng-cache HTML; browser tetap selalu revalidasi karena max-age=0).
 *
 * Penanda 'public_cacheable' hanya diset CacheResponse untuk respons 200 HTML
 * dari pengunjung anonim, jadi route form/tool dan area admin tidak tersentuh.
 */
class PublicCacheHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->attributes->get('public_cacheable') === true && $response->getStatusCode() === 200) {
            $response->headers->remove('Set-Cookie');
            $response->headers->set(
                'Cache-Control',
                'public, max-age=0, s-maxage=3600, stale-while-revalidate=86400'
            );
        }

        return $response;
    }
}
