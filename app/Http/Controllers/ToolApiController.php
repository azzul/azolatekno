<?php

namespace App\Http\Controllers;

use App\Services\SafeUrlFetcher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * Endpoint JSON untuk tools yang butuh proses di server (PageSpeed, deteksi
 * teknologi website, comparator meta tag, dan visualisasi sitemap). Semua route
 * di sini POST (tidak ikut full-page cache) dan dibatasi throttle per-route di
 * routes/web.php. Fetch ke URL pihak ketiga selalu lewat SafeUrlFetcher supaya
 * tervalidasi dari SSRF (lihat app/Services/SafeUrlFetcher.php).
 */
class ToolApiController extends Controller
{
    public function __construct(private SafeUrlFetcher $fetcher)
    {
    }

    public function pagespeed(Request $request)
    {
        $data = $request->validate([
            'url' => ['required', 'string', 'max:2048'],
            'strategy' => ['nullable', 'in:mobile,desktop'],
        ]);

        $url = trim($data['url']);
        if (! preg_match('#^https?://#i', $url)) {
            $url = 'https://' . $url;
        }

        $check = $this->fetcher->validateUrl($url);
        if (! $check['ok']) {
            return response()->json(['ok' => false, 'error' => $check['error']], 422);
        }

        $apiKey = config('services.google_pagespeed.key');
        if (empty($apiKey)) {
            return response()->json([
                'ok' => false,
                'error' => 'Fitur PageSpeed belum dikonfigurasi (API key belum diatur oleh admin).',
            ], 503);
        }

        $strategy = $data['strategy'] ?? 'mobile';
        $cacheKey = 'psi|' . $strategy . '|' . $url;

        $result = Cache::remember($cacheKey, now()->addHours(6), function () use ($url, $strategy, $apiKey) {
            try {
                $response = Http::timeout(30)->get('https://www.googleapis.com/pagespeedonline/v5/runPagespeed', [
                    'url' => $url,
                    'key' => $apiKey,
                    'strategy' => $strategy,
                    'category' => ['performance', 'seo', 'best-practices', 'accessibility'],
                ]);
            } catch (\Throwable $e) {
                return null;
            }

            if (! $response->successful()) {
                return null;
            }

            $json = $response->json();
            $lh = $json['lighthouseResult'] ?? null;
            if (! $lh) {
                return null;
            }

            $cat = fn (string $key) => isset($lh['categories'][$key]['score'])
                ? round($lh['categories'][$key]['score'] * 100)
                : null;

            $audit = fn (string $key) => $lh['audits'][$key]['displayValue'] ?? null;

            return [
                'scores' => [
                    'performance' => $cat('performance'),
                    'seo' => $cat('seo'),
                    'accessibility' => $cat('accessibility'),
                    'best_practices' => $cat('best-practices'),
                ],
                'metrics' => [
                    'lcp' => $audit('largest-contentful-paint'),
                    'cls' => $audit('cumulative-layout-shift'),
                    'inp' => $audit('interaction-to-next-paint') ?? $audit('total-blocking-time'),
                    'fcp' => $audit('first-contentful-paint'),
                    'speed_index' => $audit('speed-index'),
                ],
            ];
        });

        if (! $result) {
            Cache::forget($cacheKey);

            return response()->json(['ok' => false, 'error' => 'Gagal mengambil data PageSpeed untuk URL ini.'], 502);
        }

        return response()->json(['ok' => true, 'url' => $url, 'strategy' => $strategy] + $result);
    }

    public function techDetect(Request $request)
    {
        $data = $request->validate([
            'url' => ['required', 'string', 'max:2048'],
        ]);

        $url = trim($data['url']);
        if (! preg_match('#^https?://#i', $url)) {
            $url = 'https://' . $url;
        }

        $fetched = $this->fetcher->fetch($url);
        if (! $fetched['ok']) {
            return response()->json(['ok' => false, 'error' => $fetched['error']], 422);
        }

        $body = $fetched['body'];
        $headers = array_change_key_case($fetched['headers'], CASE_LOWER);
        $headerBlob = collect($headers)->map(fn ($v) => implode(' ', (array) $v))->implode(' ');

        $rules = [
            'cms' => [
                'WordPress' => '#wp-content/|wp-includes/|<meta[^>]+name=["\']generator["\'][^>]+content=["\']WordPress#i',
                'Shopify' => '#cdn\.shopify\.com|Shopify\.theme#i',
                'Drupal' => '#Drupal\.settings|/sites/default/files/#i',
                'Joomla' => '#/media/jui/|<meta[^>]+name=["\']generator["\'][^>]+content=["\']Joomla#i',
                'Wix' => '#static\.wixstatic\.com|wix\.com#i',
                'Laravel' => '#laravel_session#i',
            ],
            'framework' => [
                'Next.js' => '#__NEXT_DATA__|_next/static#i',
                'React' => '#data-reactroot|react-dom|_reactRootContainer#i',
                'Vue.js' => '#data-v-app|__VUE__|vue\.global\.js#i',
                'jQuery' => '#jquery(\.min)?\.js#i',
                'Bootstrap' => '#bootstrap(\.min)?\.css|bootstrap(\.min)?\.js#i',
                'Tailwind CSS' => '#tailwindcss|tailwind\.min\.css#i',
                'Alpine.js' => '#alpinejs|x-data=#i',
            ],
            'analytics' => [
                'Google Analytics (GA4)' => '#gtag\(\s*[\'"]config[\'"]\s*,\s*[\'"]G-|googletagmanager\.com/gtag#i',
                'Universal Analytics' => '#UA-\d{4,}|analytics\.js#i',
                'Google Tag Manager' => '#googletagmanager\.com/gtm\.js|GTM-[A-Z0-9]+#i',
                'Meta/Facebook Pixel' => '#connect\.facebook\.net.*fbevents|fbq\(#i',
                'TikTok Pixel' => '#analytics\.tiktok\.com|ttq\.load#i',
                'Hotjar' => '#static\.hotjar\.com#i',
                'Microsoft Clarity' => '#clarity\.ms#i',
            ],
            'server' => [
                'Cloudflare' => '#cloudflare#i',
                'Nginx' => '#nginx#i',
                'Apache' => '#apache#i',
                'PHP' => '#php#i',
                'LiteSpeed' => '#litespeed#i',
            ],
        ];

        $detected = [];
        foreach ($rules as $category => $patterns) {
            foreach ($patterns as $name => $pattern) {
                if (preg_match($pattern, $body) || preg_match($pattern, $headerBlob)) {
                    $detected[$category][] = $name;
                }
            }
        }

        return response()->json([
            'ok' => true,
            'url' => $url,
            'final_url' => $fetched['final_url'],
            'detected' => $detected,
            'has_result' => ! empty($detected),
        ]);
    }

    public function compareMeta(Request $request)
    {
        $data = $request->validate([
            'urls' => ['required', 'array', 'min:1', 'max:3'],
            'urls.*' => ['required', 'string', 'max:2048'],
        ]);

        $results = [];
        foreach ($data['urls'] as $rawUrl) {
            $url = trim($rawUrl);
            if ($url === '') {
                continue;
            }
            if (! preg_match('#^https?://#i', $url)) {
                $url = 'https://' . $url;
            }

            $fetched = $this->fetcher->fetch($url);
            if (! $fetched['ok']) {
                $results[] = ['url' => $url, 'ok' => false, 'error' => $fetched['error']];
                continue;
            }

            $results[] = ['url' => $url, 'ok' => true] + $this->extractMeta($fetched['body']);
        }

        return response()->json(['ok' => true, 'results' => $results]);
    }

    private function extractMeta(string $html): array
    {
        libxml_use_internal_errors(true);
        $dom = new \DOMDocument();
        $dom->loadHTML('<?xml encoding="utf-8"?>' . $html, LIBXML_NONET | LIBXML_NOWARNING | LIBXML_NOERROR);
        libxml_clear_errors();

        $title = null;
        $titleNodes = $dom->getElementsByTagName('title');
        if ($titleNodes->length > 0) {
            $title = trim($titleNodes->item(0)->textContent);
        }

        $description = null;
        $ogTitle = null;
        foreach ($dom->getElementsByTagName('meta') as $meta) {
            $name = strtolower($meta->getAttribute('name'));
            $property = strtolower($meta->getAttribute('property'));
            if ($name === 'description') {
                $description = trim($meta->getAttribute('content'));
            }
            if ($property === 'og:title') {
                $ogTitle = trim($meta->getAttribute('content'));
            }
        }

        $h1s = [];
        foreach ($dom->getElementsByTagName('h1') as $h1) {
            $h1s[] = trim($h1->textContent);
        }
        $h2Count = $dom->getElementsByTagName('h2')->length;
        $h3Count = $dom->getElementsByTagName('h3')->length;

        $bodyText = '';
        $bodyNodes = $dom->getElementsByTagName('body');
        if ($bodyNodes->length > 0) {
            $bodyText = trim(preg_replace('/\s+/', ' ', $bodyNodes->item(0)->textContent));
        }
        $wordCount = $bodyText === '' ? 0 : str_word_count($bodyText);

        $schemaCount = 0;
        foreach ($dom->getElementsByTagName('script') as $script) {
            if (strtolower($script->getAttribute('type')) === 'application/ld+json') {
                $schemaCount++;
            }
        }

        return [
            'title' => $title,
            'title_length' => $title ? mb_strlen($title) : 0,
            'description' => $description,
            'description_length' => $description ? mb_strlen($description) : 0,
            'og_title' => $ogTitle,
            'h1' => $h1s,
            'h1_count' => count($h1s),
            'h2_count' => $h2Count,
            'h3_count' => $h3Count,
            'word_count' => $wordCount,
            'schema_count' => $schemaCount,
        ];
    }

    public function sitemapGraph(Request $request)
    {
        $data = $request->validate([
            'url' => ['required', 'string', 'max:2048'],
        ]);

        $url = trim($data['url']);
        if (! preg_match('#^https?://#i', $url)) {
            $url = 'https://' . $url;
        }

        $fetched = $this->fetcher->fetch($url);
        if (! $fetched['ok']) {
            return response()->json(['ok' => false, 'error' => $fetched['error']], 422);
        }

        libxml_use_internal_errors(true);
        $xml = simplexml_load_string($fetched['body'], \SimpleXMLElement::class, LIBXML_NONET | LIBXML_NOWARNING | LIBXML_NOERROR);
        libxml_clear_errors();

        if ($xml === false) {
            return response()->json(['ok' => false, 'error' => 'File di URL tersebut bukan XML sitemap yang valid.'], 422);
        }

        $locs = [];
        $isIndex = false;

        if (isset($xml->sitemap)) {
            $isIndex = true;
            foreach ($xml->sitemap as $sitemap) {
                if (isset($sitemap->loc)) {
                    $locs[] = (string) $sitemap->loc;
                }
                if (count($locs) >= 300) {
                    break;
                }
            }
        } elseif (isset($xml->url)) {
            foreach ($xml->url as $entry) {
                if (isset($entry->loc)) {
                    $locs[] = (string) $entry->loc;
                }
                if (count($locs) >= 300) {
                    break;
                }
            }
        }

        if (empty($locs)) {
            return response()->json(['ok' => false, 'error' => 'Tidak ditemukan entri <loc> pada sitemap tersebut.'], 422);
        }

        $tree = [];
        foreach ($locs as $loc) {
            $path = parse_url($loc, PHP_URL_PATH) ?? '/';
            $segments = array_values(array_filter(explode('/', $path)));
            $node = &$tree;
            foreach ($segments as $segment) {
                if (! isset($node[$segment])) {
                    $node[$segment] = ['__count' => 0, '__children' => []];
                }
                $node[$segment]['__count']++;
                $node = &$node[$segment]['__children'];
            }
            unset($node);
        }

        return response()->json([
            'ok' => true,
            'is_index' => $isIndex,
            'total' => count($locs),
            'truncated' => count($locs) >= 300,
            'tree' => $this->formatTree($tree),
        ]);
    }

    private function formatTree(array $node): array
    {
        $out = [];
        foreach ($node as $key => $value) {
            if ($key === '__count' || $key === '__children') {
                continue;
            }
            $out[] = [
                'name' => $key,
                'count' => $value['__count'],
                'children' => $this->formatTree($value['__children']),
            ];
        }

        return $out;
    }

    /**
     * Cek reputasi URL lewat URLhaus (abuse.ch). Kita tidak pernah connect
     * langsung ke URL target di sini — hanya menanyakan API pihak ketiga
     * tentang URL tersebut, jadi tidak butuh proteksi SSRF SafeUrlFetcher.
     */
    public function urlhausCheck(Request $request)
    {
        $data = $request->validate([
            'url' => ['required', 'string', 'max:2048'],
        ]);

        $url = trim($data['url']);
        if (! preg_match('#^https?://#i', $url)) {
            $url = 'https://' . $url;
        }
        if (! filter_var($url, FILTER_VALIDATE_URL)) {
            return response()->json(['ok' => false, 'error' => 'URL tidak valid.'], 422);
        }

        $authKey = config('services.urlhaus.key');
        if (empty($authKey)) {
            return response()->json([
                'ok' => false,
                'error' => 'Fitur cek keamanan link belum dikonfigurasi (API key belum diatur oleh admin).',
            ], 503);
        }

        $cacheKey = 'urlhaus|' . $url;
        $result = Cache::remember($cacheKey, now()->addHour(), function () use ($url, $authKey) {
            try {
                $response = Http::asForm()->withHeaders(['Auth-Key' => $authKey])->timeout(10)->post('https://urlhaus-api.abuse.ch/v1/url/', [
                    'url' => $url,
                ]);
            } catch (\Throwable $e) {
                return null;
            }

            if (! $response->successful()) {
                return null;
            }

            return $response->json();
        });

        if (! $result) {
            Cache::forget($cacheKey);

            return response()->json(['ok' => false, 'error' => 'Gagal menghubungi layanan pengecekan URLhaus.'], 502);
        }

        $status = $result['query_status'] ?? 'unknown';
        if ($status === 'no_results') {
            return response()->json(['ok' => true, 'url' => $url, 'flagged' => false]);
        }
        if ($status !== 'ok') {
            return response()->json(['ok' => true, 'url' => $url, 'flagged' => false, 'note' => 'Status tidak dikenali: ' . $status]);
        }

        return response()->json([
            'ok' => true,
            'url' => $url,
            'flagged' => true,
            'threat' => $result['threat'] ?? null,
            'url_status' => $result['url_status'] ?? null,
            'date_added' => $result['date_added'] ?? null,
            'tags' => $result['tags'] ?? [],
            'reference' => $result['urlhaus_reference'] ?? null,
        ]);
    }

    /**
     * Cek grade SSL/TLS lewat Qualys SSL Labs API. API ini menolak request
     * yang membawa header Origin (CORS browser), jadi wajib lewat backend.
     * Alurnya asinkron: panggilan pertama memicu assessment (startNew=on),
     * lalu klien polling endpoint ini setiap beberapa detik sampai READY.
     */
    public function sslCheck(Request $request)
    {
        $data = $request->validate([
            'host' => ['required', 'string', 'max:255'],
        ]);

        $host = strtolower(trim($data['host']));
        $host = preg_replace('#^https?://#i', '', $host);
        $host = explode('/', $host)[0];
        $host = explode(':', $host)[0];

        if (! preg_match('/^[a-z0-9]([a-z0-9\-]{0,61}[a-z0-9])?(\.[a-z0-9]([a-z0-9\-]{0,61}[a-z0-9])?)+$/', $host)) {
            return response()->json(['ok' => false, 'error' => 'Format domain tidak valid.'], 422);
        }

        $startedKey = 'ssllabs-started|' . $host;
        $query = [
            'host' => $host,
            'all' => 'done',
        ];
        if (Cache::has($startedKey)) {
            // Assessment sudah kita mulai sebelumnya (masih dalam 10 menit terakhir) —
            // panggilan berikutnya cukup cek status, jangan startNew lagi.
        } else {
            $query['startNew'] = 'on';
            Cache::put($startedKey, true, now()->addMinutes(10));
        }

        try {
            $response = Http::withHeaders(['User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0 Safari/537.36'])
                ->timeout(50)
                ->get('https://api.ssllabs.com/api/v3/analyze', $query);
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'error' => 'Gagal menghubungi SSL Labs.'], 502);
        }

        if (! $response->successful()) {
            return response()->json(['ok' => false, 'error' => 'SSL Labs merespons dengan status ' . $response->status() . '.'], 502);
        }

        $json = $response->json();
        $status = $json['status'] ?? 'ERROR';

        $endpoints = [];
        foreach ($json['endpoints'] ?? [] as $ep) {
            $endpoints[] = [
                'ip' => $ep['ipAddress'] ?? null,
                'grade' => $ep['grade'] ?? null,
                'progress' => $ep['progress'] ?? null,
                'status_message' => $ep['statusMessage'] ?? null,
            ];
        }

        // Sertifikat leaf (server) ada di array `certs` level atas, bukan di
        // dalam masing-masing endpoint — endpoint hanya menyimpan referensi ID.
        $certExpiry = null;
        if (! empty($json['certs'][0]['notAfter'])) {
            $certExpiry = date('Y-m-d', (int) ($json['certs'][0]['notAfter'] / 1000));
        }

        if (in_array($status, ['READY', 'ERROR'], true)) {
            Cache::forget($startedKey);
        }

        return response()->json([
            'ok' => true,
            'host' => $host,
            'status' => $status,
            'endpoints' => $endpoints,
            'cert_expiry' => $certExpiry,
        ]);
    }

    /**
     * Lookup geolokasi IP lewat ip-api.com. Free tier mereka hanya HTTP
     * (bukan HTTPS), jadi tidak bisa dipanggil langsung dari browser di
     * halaman HTTPS (mixed content) — wajib lewat backend.
     */
    public function ipLookup(Request $request)
    {
        $data = $request->validate([
            'ip' => ['nullable', 'string', 'max:64'],
        ]);

        $ip = trim($data['ip'] ?? '');
        if ($ip !== '' && ! filter_var($ip, FILTER_VALIDATE_IP)) {
            return response()->json(['ok' => false, 'error' => 'Format IP tidak valid.'], 422);
        }
        if ($ip === '') {
            $ip = $request->ip();
        }

        $cacheKey = 'ip-lookup|' . $ip;
        $result = Cache::remember($cacheKey, now()->addMinutes(30), function () use ($ip) {
            try {
                $response = Http::timeout(8)->get('http://ip-api.com/json/' . urlencode($ip), [
                    'fields' => 'status,message,country,regionName,city,isp,org,query',
                ]);
            } catch (\Throwable $e) {
                return null;
            }

            return $response->successful() ? $response->json() : null;
        });

        if (! $result || ($result['status'] ?? null) !== 'success') {
            Cache::forget($cacheKey);

            return response()->json(['ok' => false, 'error' => $result['message'] ?? 'IP tidak ditemukan atau layanan sedang gangguan.'], 422);
        }

        return response()->json([
            'ok' => true,
            'ip' => $result['query'],
            'country' => $result['country'] ?? null,
            'region' => $result['regionName'] ?? null,
            'city' => $result['city'] ?? null,
            'isp' => $result['isp'] ?? null,
            'org' => $result['org'] ?? null,
        ]);
    }

    /**
     * Cari foto gratis lewat Unsplash API. Butuh Access Key (lihat
     * config/services.php) karena Unsplash mewajibkan Authorization header
     * yang tidak boleh terekspos ke client — selalu lewat backend.
     */
    public function unsplashSearch(Request $request)
    {
        $data = $request->validate([
            'query' => ['required', 'string', 'max:100'],
        ]);

        $accessKey = config('services.unsplash.key');
        if (empty($accessKey)) {
            return response()->json(['ok' => false, 'error' => 'Fitur pencarian foto belum dikonfigurasi (API key belum diatur oleh admin).'], 503);
        }

        $cacheKey = 'unsplash|' . strtolower(trim($data['query']));
        $result = Cache::remember($cacheKey, now()->addHours(6), function () use ($data, $accessKey) {
            try {
                $response = Http::withHeaders(['Authorization' => 'Client-ID ' . $accessKey])
                    ->timeout(10)
                    ->get('https://api.unsplash.com/search/photos', [
                        'query' => $data['query'],
                        'per_page' => 12,
                        'orientation' => 'landscape',
                    ]);
            } catch (\Throwable $e) {
                return null;
            }

            return $response->successful() ? $response->json() : null;
        });

        if (! $result) {
            Cache::forget($cacheKey);

            return response()->json(['ok' => false, 'error' => 'Gagal mengambil hasil dari Unsplash.'], 502);
        }

        $photos = collect($result['results'] ?? [])->map(function ($p) {
            return [
                'thumb' => $p['urls']['small'] ?? null,
                'full' => $p['urls']['regular'] ?? null,
                'alt' => $p['alt_description'] ?? '',
                'photographer' => $p['user']['name'] ?? 'Unknown',
                'photographer_url' => ($p['user']['links']['html'] ?? null) ? $p['user']['links']['html'] . '?utm_source=azolatekno&utm_medium=referral' : null,
                'unsplash_url' => ($p['links']['html'] ?? null) ? $p['links']['html'] . '?utm_source=azolatekno&utm_medium=referral' : null,
            ];
        })->values();

        return response()->json(['ok' => true, 'photos' => $photos]);
    }

    private const AI_BOTS = [
        ['name' => 'GPTBot', 'vendor' => 'OpenAI', 'type' => 'Pelatihan AI', 'group' => 'training'],
        ['name' => 'OAI-SearchBot', 'vendor' => 'OpenAI', 'type' => 'Pencarian AI', 'group' => 'search'],
        ['name' => 'ChatGPT-User', 'vendor' => 'OpenAI', 'type' => 'Akses atas permintaan pengguna', 'group' => 'search'],
        ['name' => 'ClaudeBot', 'vendor' => 'Anthropic', 'type' => 'Pelatihan AI', 'group' => 'training'],
        ['name' => 'Claude-SearchBot', 'vendor' => 'Anthropic', 'type' => 'Pencarian AI', 'group' => 'search'],
        ['name' => 'Claude-User', 'vendor' => 'Anthropic', 'type' => 'Akses atas permintaan pengguna', 'group' => 'search'],
        ['name' => 'PerplexityBot', 'vendor' => 'Perplexity', 'type' => 'Pencarian AI', 'group' => 'search'],
        ['name' => 'Perplexity-User', 'vendor' => 'Perplexity', 'type' => 'Akses atas permintaan pengguna', 'group' => 'search'],
        ['name' => 'Google-Extended', 'vendor' => 'Google', 'type' => 'Pelatihan AI (Gemini)', 'group' => 'training'],
        ['name' => 'Applebot-Extended', 'vendor' => 'Apple', 'type' => 'Pelatihan AI', 'group' => 'training'],
        ['name' => 'meta-externalagent', 'vendor' => 'Meta', 'type' => 'Pelatihan AI', 'group' => 'training'],
        ['name' => 'Bytespider', 'vendor' => 'ByteDance', 'type' => 'Pelatihan AI', 'group' => 'training'],
        ['name' => 'CCBot', 'vendor' => 'Common Crawl', 'type' => 'Dataset pelatihan AI', 'group' => 'training'],
        ['name' => 'Amazonbot', 'vendor' => 'Amazon', 'type' => 'Pencarian AI', 'group' => 'search'],
        ['name' => 'Googlebot', 'vendor' => 'Google', 'type' => 'Mesin pencari klasik', 'group' => 'classic'],
        ['name' => 'Bingbot', 'vendor' => 'Microsoft', 'type' => 'Mesin pencari klasik (juga sumber Copilot)', 'group' => 'classic'],
    ];

    public function aiCrawlerCheck(Request $request)
    {
        $data = $request->validate(['url' => ['required', 'string', 'max:2048']]);

        $origin = $this->normalizeOrigin($data['url']);
        if (! $origin) {
            return response()->json(['ok' => false, 'error' => 'URL tidak valid.'], 422);
        }

        $robots = $this->fetchRobots($origin);
        if (! $robots['ok']) {
            return response()->json(['ok' => false, 'error' => $robots['error']], 422);
        }

        return response()->json([
            'ok' => true,
            'origin' => $origin,
            'robots_found' => $robots['found'],
            'note' => $robots['note'],
            'sitemaps' => array_slice($robots['sitemaps'], 0, 5),
            'bots' => $this->evaluateBots($robots['groups']),
        ]);
    }

    public function aiReadinessAudit(Request $request)
    {
        $data = $request->validate(['url' => ['required', 'string', 'max:2048']]);

        $origin = $this->normalizeOrigin($data['url']);
        if (! $origin) {
            return response()->json(['ok' => false, 'error' => 'URL tidak valid.'], 422);
        }

        $home = $this->fetcher->fetch($origin . '/');
        if (! $home['ok']) {
            return response()->json(['ok' => false, 'error' => $home['error'] ?? 'Halaman utama tidak bisa diakses.'], 422);
        }

        $base = $this->normalizeOrigin($home['final_url']) ?: $origin;
        $page = $this->analyzeHome($home['body']);
        $robots = $this->fetchRobots($base);
        $bots = $robots['ok'] ? $this->evaluateBots($robots['groups']) : [];
        $llms = $this->fetchTextFile($base . '/llms.txt');

        $sitemapUrl = ($robots['ok'] && ! empty($robots['sitemaps'])) ? $robots['sitemaps'][0] : $base . '/sitemap.xml';
        $sitemap = $this->fetcher->fetch($sitemapUrl);
        $sitemapOk = $sitemap['ok'] && preg_match('/<(urlset|sitemapindex)\b/i', $sitemap['body']);

        $items = [];

        // 1. Akses crawler AI (25)
        $aiSearch = array_values(array_filter($bots, fn ($b) => $b['group'] === 'search'));
        $classicBlocked = array_filter($bots, fn ($b) => $b['group'] === 'classic' && $b['status'] === 'blocked');
        $searchBlocked = array_filter($aiSearch, fn ($b) => $b['status'] === 'blocked');
        $trainingBlocked = array_filter($bots, fn ($b) => $b['group'] === 'training' && $b['status'] === 'blocked');
        if (! $robots['ok']) {
            $items[] = $this->auditItem('Akses crawler AI', 'warn', 12, 25, 'robots.txt tidak bisa dibaca, akses crawler tidak bisa dipastikan.');
        } elseif ($classicBlocked) {
            $items[] = $this->auditItem('Akses crawler AI', 'fail', 0, 25, 'Googlebot atau Bingbot diblokir, situs tidak akan muncul di pencarian.');
        } elseif ($searchBlocked) {
            $share = 1 - (count($searchBlocked) / max(1, count($aiSearch)));
            $items[] = $this->auditItem('Akses crawler AI', 'warn', (int) round(25 * $share), 25, count($searchBlocked) . ' dari ' . count($aiSearch) . ' crawler pencarian AI diblokir, konten sulit dikutip asisten AI.');
        } else {
            $detail = $trainingBlocked
                ? 'Crawler pencarian AI diizinkan. ' . count($trainingBlocked) . ' crawler pelatihan AI diblokir (itu pilihan Anda, tidak mengurangi skor).'
                : 'Crawler pencarian dan pelatihan AI diizinkan.';
            $items[] = $this->auditItem('Akses crawler AI', 'ok', 25, 25, $detail);
        }

        // 2. llms.txt (15)
        if ($llms['found'] && preg_match('/^\s*#\s+\S/', $llms['text'])) {
            $items[] = $this->auditItem('File llms.txt', 'ok', 15, 15, 'llms.txt ditemukan dan diawali judul H1.');
        } elseif ($llms['found']) {
            $items[] = $this->auditItem('File llms.txt', 'warn', 8, 15, 'llms.txt ditemukan tetapi tidak diawali judul H1 (# Nama Situs).');
        } else {
            $items[] = $this->auditItem('File llms.txt', 'fail', 0, 15, 'Belum ada llms.txt. File ini bersifat opsional tetapi membantu AI memahami isi situs.');
        }

        // 3. Data terstruktur (25)
        $types = $page['schema_types'];
        $lowerTypes = array_map('strtolower', $types);
        $identity = array_intersect($lowerTypes, ['organization', 'localbusiness', 'website', 'professionalservice', 'store']);
        $content = array_intersect($lowerTypes, ['faqpage', 'article', 'blogposting', 'product', 'service', 'breadcrumblist']);
        $schemaPoints = ($types ? 10 : 0) + ($identity ? 8 : 0) + ($content ? 7 : 0);
        $schemaStatus = $schemaPoints >= 25 ? 'ok' : ($schemaPoints > 0 ? 'warn' : 'fail');
        $schemaDetail = $types
            ? 'Tipe schema ditemukan: ' . implode(', ', array_slice(array_unique($types), 0, 8)) . '.'
            : 'Tidak ada JSON-LD di halaman utama.';
        if ($types && ! $identity) {
            $schemaDetail .= ' Tambahkan Organization atau LocalBusiness.';
        }
        if ($types && ! $content) {
            $schemaDetail .= ' Tambahkan FAQPage, Service, atau BreadcrumbList.';
        }
        $items[] = $this->auditItem('Data terstruktur (JSON-LD)', $schemaStatus, $schemaPoints, 25, $schemaDetail);

        // 4. Struktur konten (20)
        $contentPoints = 0;
        $contentNotes = [];
        foreach ([
            [$page['title'] !== null && $page['title'] !== '', 'title tag'],
            [$page['description'] !== null && $page['description'] !== '', 'meta description'],
            [$page['h1_count'] === 1, 'tepat satu H1'],
            [$page['question_headings'] > 0, 'heading berbentuk pertanyaan'],
        ] as [$pass, $label]) {
            if ($pass) {
                $contentPoints += 5;
            } else {
                $contentNotes[] = $label;
            }
        }
        $items[] = $this->auditItem(
            'Struktur konten',
            $contentPoints >= 20 ? 'ok' : ($contentPoints >= 10 ? 'warn' : 'fail'),
            $contentPoints,
            20,
            $contentNotes ? 'Belum ada: ' . implode(', ', $contentNotes) . '.' : 'Title, meta description, satu H1, dan heading pertanyaan sudah ada.'
        );

        // 5. Sitemap (15)
        $items[] = $sitemapOk
            ? $this->auditItem('Sitemap XML', 'ok', 15, 15, 'Sitemap ditemukan di ' . $sitemapUrl . '.')
            : $this->auditItem('Sitemap XML', 'fail', 0, 15, 'Sitemap tidak ditemukan di robots.txt maupun /sitemap.xml.');

        $score = array_sum(array_column($items, 'points'));
        $label = $score >= 80 ? 'Siap untuk AI' : ($score >= 55 ? 'Cukup siap' : ($score >= 30 ? 'Perlu perbaikan' : 'Belum siap'));

        return response()->json([
            'ok' => true,
            'origin' => $base,
            'score' => $score,
            'label' => $label,
            'noindex' => $page['noindex'],
            'items' => $items,
        ]);
    }

    public function llmsFetch(Request $request)
    {
        $data = $request->validate(['url' => ['required', 'string', 'max:2048']]);

        $origin = $this->normalizeOrigin($data['url']);
        if (! $origin) {
            return response()->json(['ok' => false, 'error' => 'URL tidak valid.'], 422);
        }

        $file = $this->fetchTextFile($origin . '/llms.txt');
        if (isset($file['error'])) {
            return response()->json(['ok' => false, 'error' => $file['error']], 422);
        }

        return response()->json(['ok' => true, 'url' => $origin . '/llms.txt', 'found' => $file['found'], 'text' => $file['text']]);
    }

    private function normalizeOrigin(string $input): ?string
    {
        $input = trim($input);
        if (preg_match('#^[a-z][a-z0-9+.\-]*://#i', $input) && ! preg_match('#^https?://#i', $input)) {
            return null;
        }
        if (! preg_match('#^https?://#i', $input)) {
            $input = 'https://' . $input;
        }
        $parts = parse_url($input);
        if (! $parts || empty($parts['host']) || ! in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true)) {
            return null;
        }

        return strtolower($parts['scheme']) . '://' . strtolower($parts['host']) . (isset($parts['port']) ? ':' . $parts['port'] : '');
    }

    /** Ambil file teks (llms.txt dsb). Halaman HTML (soft 404) dianggap tidak ada. */
    private function fetchTextFile(string $url): array
    {
        $res = $this->fetcher->fetch($url);
        if (! $res['ok']) {
            if (in_array($res['status'] ?? null, [404, 410], true)) {
                return ['found' => false, 'text' => ''];
            }

            return ['found' => false, 'text' => '', 'error' => $res['error'] ?? 'Gagal mengambil file.'];
        }

        $body = $res['body'];
        if (preg_match('/<\s*(html|!doctype)/i', substr($body, 0, 300))) {
            return ['found' => false, 'text' => ''];
        }

        return ['found' => true, 'text' => mb_substr($body, 0, 200000)];
    }

    private function fetchRobots(string $origin): array
    {
        $res = $this->fetcher->fetch($origin . '/robots.txt');
        if (! $res['ok'] && ! in_array($res['status'] ?? null, [404, 410], true)) {
            return ['ok' => false, 'error' => $res['error'] ?? 'robots.txt tidak bisa diakses.'];
        }

        $body = $res['ok'] ? $res['body'] : '';
        $isHtml = (bool) preg_match('/<\s*(html|!doctype)/i', substr($body, 0, 300));
        if (! $res['ok'] || $isHtml || trim($body) === '') {
            return ['ok' => true, 'found' => false, 'groups' => [], 'sitemaps' => [], 'note' => 'robots.txt tidak ditemukan, semua crawler dianggap diizinkan.'];
        }

        [$groups, $sitemaps] = $this->parseRobots($body);

        return ['ok' => true, 'found' => true, 'groups' => $groups, 'sitemaps' => $sitemaps, 'note' => null];
    }

    private function parseRobots(string $text): array
    {
        $groups = [];
        $sitemaps = [];
        $current = null;
        $lastWasAgent = false;

        foreach (preg_split('/\r\n|\r|\n/', $text) as $line) {
            $line = trim(preg_replace('/#.*$/', '', $line));
            if ($line === '' || ! str_contains($line, ':')) {
                continue;
            }
            [$field, $value] = array_map('trim', explode(':', $line, 2));
            $field = strtolower($field);

            if ($field === 'user-agent') {
                if (! $lastWasAgent || $current === null) {
                    $groups[] = ['agents' => [], 'rules' => []];
                    $current = array_key_last($groups);
                }
                $groups[$current]['agents'][] = strtolower($value);
                $lastWasAgent = true;
            } elseif ($field === 'allow' || $field === 'disallow') {
                if ($current !== null) {
                    $groups[$current]['rules'][] = [$field, $value];
                }
                $lastWasAgent = false;
            } elseif ($field === 'sitemap') {
                $sitemaps[] = $value;
            } else {
                $lastWasAgent = false;
            }
        }

        return [$groups, $sitemaps];
    }

    private function evaluateBots(array $groups): array
    {
        $out = [];
        foreach (self::AI_BOTS as $bot) {
            $name = strtolower($bot['name']);
            $exact = array_values(array_filter($groups, fn ($g) => in_array($name, $g['agents'], true)));
            $wild = array_values(array_filter($groups, fn ($g) => in_array('*', $g['agents'], true)));
            $applicable = $exact ?: $wild;
            $source = $exact ? 'aturan khusus' : ($wild ? 'aturan umum (*)' : 'tidak ada aturan');

            $status = 'allowed';
            if ($applicable) {
                $rules = array_merge(...array_column($applicable, 'rules'));
                $best = null;
                $hasDisallow = false;
                foreach ($rules as [$type, $path]) {
                    if ($path === '') {
                        continue;
                    }
                    if ($type === 'disallow') {
                        $hasDisallow = true;
                    }
                    if ($this->robotsPathMatches($path, '/')) {
                        $len = strlen($path);
                        if ($best === null || $len > $best['len'] || ($len === $best['len'] && $type === 'allow')) {
                            $best = ['type' => $type, 'len' => $len];
                        }
                    }
                }
                if ($best && $best['type'] === 'disallow') {
                    $status = 'blocked';
                } elseif ($hasDisallow) {
                    $status = 'partial';
                }
            }

            $out[] = $bot + ['status' => $status, 'source' => $source];
        }

        return $out;
    }

    private function robotsPathMatches(string $pattern, string $path): bool
    {
        $regex = preg_quote($pattern, '#');
        $regex = str_replace('\*', '.*', $regex);
        if (str_ends_with($regex, '\$')) {
            $regex = substr($regex, 0, -2) . '$';
        }

        return (bool) preg_match('#^' . $regex . '#', $path);
    }

    private function auditItem(string $label, string $status, int $points, int $max, string $detail): array
    {
        return ['label' => $label, 'status' => $status, 'points' => $points, 'max' => $max, 'detail' => $detail];
    }

    private function analyzeHome(string $html): array
    {
        libxml_use_internal_errors(true);
        $dom = new \DOMDocument();
        $dom->loadHTML('<?xml encoding="utf-8"?>' . $html, LIBXML_NONET | LIBXML_NOWARNING | LIBXML_NOERROR);
        libxml_clear_errors();

        $title = $dom->getElementsByTagName('title')->length ? trim($dom->getElementsByTagName('title')->item(0)->textContent) : null;

        $description = null;
        $noindex = false;
        foreach ($dom->getElementsByTagName('meta') as $meta) {
            $name = strtolower($meta->getAttribute('name'));
            if ($name === 'description') {
                $description = trim($meta->getAttribute('content'));
            }
            if ($name === 'robots' && str_contains(strtolower($meta->getAttribute('content')), 'noindex')) {
                $noindex = true;
            }
        }

        $questionHeadings = 0;
        foreach (['h2', 'h3'] as $tag) {
            foreach ($dom->getElementsByTagName($tag) as $h) {
                if (str_ends_with(trim($h->textContent), '?')) {
                    $questionHeadings++;
                }
            }
        }

        $types = [];
        foreach ($dom->getElementsByTagName('script') as $script) {
            if (strtolower($script->getAttribute('type')) !== 'application/ld+json') {
                continue;
            }
            $json = json_decode($script->textContent, true);
            if (is_array($json)) {
                $this->collectSchemaTypes($json, $types);
            }
        }

        return [
            'title' => $title,
            'description' => $description,
            'h1_count' => $dom->getElementsByTagName('h1')->length,
            'question_headings' => $questionHeadings,
            'schema_types' => $types,
            'noindex' => $noindex,
        ];
    }

    private function collectSchemaTypes(array $node, array &$types): void
    {
        if (isset($node['@type'])) {
            foreach ((array) $node['@type'] as $t) {
                if (is_string($t)) {
                    $types[] = $t;
                }
            }
        }
        foreach ($node as $value) {
            if (is_array($value)) {
                $this->collectSchemaTypes($value, $types);
            }
        }
    }
}
