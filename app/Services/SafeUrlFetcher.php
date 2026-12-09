<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

/**
 * Helper terpusat untuk fetch URL milik pengguna dari sisi server (dipakai oleh
 * tools "Cek Teknologi Website", "Comparator Meta Tag", dan "Visualisasi Sitemap").
 *
 * Karena URL-nya bebas diisi pengunjung, tanpa validasi ini rawan SSRF (server
 * dipaksa request ke alamat internal/privat seperti 127.0.0.1, 169.254.169.254
 * cloud metadata, atau IP di jaringan lokal). Setiap hop (termasuk redirect)
 * divalidasi ulang, hanya skema http/https yang diizinkan, dan ukuran respons
 * dibatasi supaya tidak dipakai untuk membebani server.
 */
class SafeUrlFetcher
{
    private const MAX_REDIRECTS = 3;
    private const MAX_BYTES = 2_000_000;
    private const USER_AGENT = 'AzolateknoToolsBot/1.0 (+https://azolatekno.com/tools)';

    /**
     * Validasi sebuah URL aman untuk di-fetch (skema, host, dan IP hasil resolve DNS).
     */
    public function validateUrl(string $url): array
    {
        $parts = parse_url($url);
        if (! $parts || empty($parts['scheme']) || empty($parts['host'])) {
            return ['ok' => false, 'error' => 'URL tidak valid.'];
        }

        if (! in_array(strtolower($parts['scheme']), ['http', 'https'], true)) {
            return ['ok' => false, 'error' => 'Hanya URL dengan skema http/https yang diizinkan.'];
        }

        $host = strtolower($parts['host']);
        if ($host === 'localhost' || str_ends_with($host, '.local') || str_ends_with($host, '.internal') || str_ends_with($host, '.lan')) {
            return ['ok' => false, 'error' => 'URL ini tidak diizinkan untuk diperiksa.'];
        }

        $ips = [];
        if (filter_var($host, FILTER_VALIDATE_IP)) {
            $ips[] = $host;
        } else {
            $records = @dns_get_record($host, DNS_A + DNS_AAAA) ?: [];
            foreach ($records as $record) {
                if (! empty($record['ip'])) {
                    $ips[] = $record['ip'];
                }
                if (! empty($record['ipv6'])) {
                    $ips[] = $record['ipv6'];
                }
            }
            if (empty($ips)) {
                $resolved = @gethostbyname($host);
                if ($resolved && $resolved !== $host) {
                    $ips[] = $resolved;
                }
            }
        }

        if (empty($ips)) {
            return ['ok' => false, 'error' => 'Domain tidak dapat ditemukan (DNS gagal di-resolve).'];
        }

        foreach ($ips as $ip) {
            if (! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                return ['ok' => false, 'error' => 'URL mengarah ke alamat internal/privat yang tidak diizinkan.'];
            }
        }

        return ['ok' => true];
    }

    /**
     * Ambil isi sebuah URL dengan aman: setiap redirect divalidasi ulang, timeout
     * ketat, dan body dipotong pada ukuran maksimum.
     */
    public function fetch(string $url): array
    {
        $current = $url;

        for ($hop = 0; $hop <= self::MAX_REDIRECTS; $hop++) {
            $check = $this->validateUrl($current);
            if (! $check['ok']) {
                return ['ok' => false, 'error' => $check['error']];
            }

            // Satu kali coba ulang khusus kegagalan jaringan/timeout: situs di shared hosting
            // kadang lambat menuntaskan respons. Status HTTP 4xx/5xx tidak diulang.
            $response = null;
            for ($attempt = 0; $attempt < 2 && $response === null; $attempt++) {
                try {
                    $response = Http::withHeaders(['User-Agent' => self::USER_AGENT])
                        ->connectTimeout(5)
                        ->timeout(12)
                        ->withOptions(['allow_redirects' => false])
                        ->get($current);
                } catch (\Throwable $e) {
                    $response = null;
                }
            }
            if ($response === null) {
                return ['ok' => false, 'error' => 'Gagal mengambil data dari URL tersebut (timeout atau tidak dapat dijangkau).'];
            }

            $status = $response->status();
            if (in_array($status, [301, 302, 303, 307, 308], true) && $response->header('Location')) {
                $next = $this->resolveRedirectTarget($current, $response->header('Location'));
                if (! $next) {
                    return ['ok' => false, 'error' => 'Redirect pada URL tersebut tidak valid.'];
                }
                $current = $next;
                continue;
            }

            $body = $response->body();
            if (strlen($body) > self::MAX_BYTES) {
                $body = substr($body, 0, self::MAX_BYTES);
            }

            return [
                'ok' => $response->successful(),
                'status' => $status,
                'body' => $body,
                'headers' => $response->headers(),
                'final_url' => $current,
                'error' => $response->successful() ? null : ('Website merespons dengan status ' . $status . '.'),
            ];
        }

        return ['ok' => false, 'error' => 'Terlalu banyak redirect pada URL tersebut.'];
    }

    private function resolveRedirectTarget(string $base, string $location): ?string
    {
        if (preg_match('#^https?://#i', $location)) {
            return $location;
        }

        $baseParts = parse_url($base);
        if (! $baseParts || empty($baseParts['host'])) {
            return null;
        }

        $scheme = $baseParts['scheme'] ?? 'https';
        $host = $baseParts['host'];
        $port = isset($baseParts['port']) ? ':' . $baseParts['port'] : '';

        if (str_starts_with($location, '//')) {
            return $scheme . ':' . $location;
        }

        if (str_starts_with($location, '/')) {
            return $scheme . '://' . $host . $port . $location;
        }

        $basePath = $baseParts['path'] ?? '/';
        $dir = substr($basePath, 0, strrpos($basePath, '/') !== false ? strrpos($basePath, '/') + 1 : 0);

        return $scheme . '://' . $host . $port . $dir . $location;
    }
}
