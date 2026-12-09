<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Spatie\ResponseCache\Middlewares\DoNotCacheResponse;

/**
 * Full-page cache untuk halaman publik (GET).
 *
 * Aturan yang sengaja dijaga supaya SEO tidak rusak:
 *  - Hanya respons 200 HTML yang disimpan. Redirect (301/302) dan 404/500 TIDAK disimpan,
 *    jadi tidak pernah berubah jadi "200 kosong" atau soft 404 saat dibaca dari cache.
 *  - Key dibuat dari host + path (di-hash, aman untuk kolom key 255 karakter). Query string
 *    pelacakan (utm_*, fbclid, gclid, dst) diabaikan; query lain berarti halaman tidak
 *    di-cache sama sekali, jadi ?x=acak tidak bisa membengkakkan tabel cache.
 *  - Token CSRF dikosongkan pada HTML yang disimpan, supaya token sesi pengunjung pertama
 *    tidak dibagikan ke semua orang. Halaman yang memang butuh token (form/fetch POST)
 *    harus memakai middleware DoNotCacheResponse pada route-nya.
 */
class CacheResponse
{
    private const TTL_SECONDS = 3600;
    private const MAX_BYTES = 1_500_000;
    private const KEY_PREFIX = 'page-cache:v3|';

    /** Query string pelacakan yang tidak mengubah isi halaman. */
    private const IGNORED_QUERY = [
        'fbclid', 'gclid', 'gbraid', 'wbraid', 'msclkid', 'srsltid', '_gl', 'mc_cid', 'mc_eid', 'ttclid',
    ];

    public function handle(Request $request, Closure $next)
    {
        $isGet = $request->isMethod('GET');
        $isHead = $request->isMethod('HEAD');

        if (! $isGet && ! $isHead) {
            return $next($request);
        }

        $route = $request->route();
        if ($route && in_array(DoNotCacheResponse::class, $route->gatherMiddleware(), true)) {
            return $next($request);
        }

        // Panel admin dan Livewire tidak pernah di-cache, begitu juga pengguna yang sedang login.
        if ($request->is('admin', 'admin/*', 'livewire/*') || Auth::check()) {
            return $next($request);
        }

        $key = $this->keyFor($request);
        if ($key === null) {
            return $next($request);
        }

        $cached = $this->read($key);
        if (is_array($cached) && isset($cached['body'])) {
            $request->attributes->set('public_cacheable', true);

            return new Response($isHead ? '' : $cached['body'], 200, [
                'Content-Type' => $cached['type'] ?? 'text/html; charset=UTF-8',
                'X-Page-Cache' => 'HIT',
            ]);
        }

        $response = $next($request);

        if ($isGet && $this->isCacheable($response)) {
            $request->attributes->set('public_cacheable', true);
            $response->headers->set('X-Page-Cache', 'MISS');
            $this->write($key, $response);
        }

        return $response;
    }

    /**
     * Hapus salinan cache satu path (dipanggil setelah konten diedit di admin). Mencakup host kanonis
     * dan host yang sedang dipakai admin. Salinan di Cloudflare tetap perlu di-purge terpisah.
     */
    public static function forgetPath(string $path): void
    {
        $hosts = array_unique(array_filter([
            rtrim((string) config('app.canonical_url'), '/'),
            request()->getSchemeAndHttpHost(),
        ]));

        foreach ($hosts as $host) {
            try {
                Cache::forget(self::KEY_PREFIX . md5($host . $path));
            } catch (\Throwable $e) {
                // abaikan
            }
        }
    }

    private function keyFor(Request $request): ?string
    {
        foreach (array_keys($request->query()) as $param) {
            $param = (string) $param;
            if (str_starts_with($param, 'utm_') || in_array($param, self::IGNORED_QUERY, true)) {
                continue;
            }

            return null; // query yang bisa mengubah isi halaman: jangan di-cache
        }

        // Host ikut di key: HTML memuat URL aset absolut, jadi salinan untuk satu host tidak boleh
        // disajikan ke host/port lain (mis. localhost:8000 vs localhost/azolatekno/public).
        return self::KEY_PREFIX . md5($request->getSchemeAndHttpHost() . $request->getPathInfo());
    }

    private function isCacheable($response): bool
    {
        // Hanya Illuminate\Http\Response biasa: bukan redirect, JSON, file, atau stream.
        if (! $response instanceof Response || $response->getStatusCode() !== 200) {
            return false;
        }

        if (! str_contains((string) $response->headers->get('Content-Type', 'text/html'), 'text/html')) {
            return false;
        }

        $content = $response->getContent();

        return is_string($content) && $content !== '' && strlen($content) <= self::MAX_BYTES;
    }

    private function read(string $key)
    {
        try {
            return Cache::get($key);
        } catch (\Throwable $e) {
            return null; // cache bermasalah tidak boleh menjatuhkan halaman
        }
    }

    private function write(string $key, Response $response): void
    {
        $body = preg_replace(
            '/(<meta\s+name="csrf-token"\s+content=")[^"]*(")/i',
            '$1$2',
            (string) $response->getContent()
        ) ?? (string) $response->getContent();

        try {
            Cache::put($key, [
                'body' => $body,
                'type' => $response->headers->get('Content-Type', 'text/html; charset=UTF-8'),
            ], now()->addSeconds(self::TTL_SECONDS));
        } catch (\Throwable $e) {
            // abaikan: halaman tetap dilayani tanpa cache
        }
    }
}
