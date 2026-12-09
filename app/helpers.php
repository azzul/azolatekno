<?php

if (!function_exists('format_rupiah')) {

    function format_rupiah($amount) {
        if (!is_numeric($amount)) {
            return '0,-'; // Default value for non-numeric input
        }

        // Format number to two decimal places
        $formatted = number_format($amount, 0, ',', '.'); // No decimals
        return $formatted . ',-'; // Append the currency symbol
    }
    //if want return 0,00
//     function format_rupiah($amount) {
//     if (!is_numeric($amount)) {
//         return '0,00'; // or return a default value
//     }
//     $formatted = number_format($amount, 2, ',', '.');
//     return $formatted;
// }
}

if (!function_exists('format_rupiah_tanpa_simbol')) {

    function format_rupiah_tanpa_simbol($amount) {
        if (!is_numeric($amount)) {
            return '0'; // Default value for non-numeric input
        }

        // Format number without decimal and without currency symbol
        return number_format($amount, 0, ',', '.'); // No decimals, no symbol
    }
}

if (!function_exists('getCurrentLocale')) {
    function getCurrentLocale()
    {
        $segments = request()->segments(); // Mendapatkan segmen URL
        return in_array('en', $segments) ? 'en' : 'id'; // Jika 'en' ada di segmen, gunakan 'en', jika tidak, gunakan 'id'.
    }
}

if (!function_exists('capitalizeWords')) {
    function capitalizeWords($string)
    {
        return ucwords($string);
    }
}

if (!function_exists('capitalizeWordsFromUppercase')) {
    function capitalizeWordsFromUppercase($string)
    {
        // Ubah semua huruf menjadi kecil, lalu kapitalisasi setiap awal kata
        return ucwords(strtolower($string));
    }

}

if (!function_exists('formatHarga')) {
    function formatHarga($harga)
    {
        $harga = (float) $harga; // Konversi ke float agar bisa diolah

        if ($harga >= 1000000) {
            // Konversi ke JT dengan mempertahankan 1 angka desimal jika perlu
            return rtrim(rtrim(number_format($harga / 1000000, 1, '.', ','), '0'), '.') . 'JT';
        } elseif ($harga >= 1000) {
            // Konversi ke K dengan mempertahankan 1 angka desimal jika perlu
            return rtrim(rtrim(number_format($harga / 1000, 1, '.', ','), '0'), '.') . 'K';
        }

        // Jika kurang dari 1000, tetap tampilkan dalam format desimal 2 angka
        return number_format($harga, 2, '.', ',');
    }
}
if (!function_exists('redirected_slugs')) {
    /**
     * Slug halaman satu segmen yang sudah di-301 (config/redirects.php). Dipakai untuk
     * mengeluarkan halaman itu dari sitemap, llms.txt, dan daftar artikel.
     */
    function redirected_slugs(): array
    {
        return collect(array_keys(config('redirects.map', [])))
            ->filter(fn ($path) => substr_count(trim($path, '/'), '/') === 0)
            ->map(fn ($path) => trim($path, '/'))
            ->values()
            ->all();
    }
}

if (!function_exists('clean_dashes')) {
    /**
     * Mengganti tanda pisah panjang (em dash) pada isi HTML dari database dengan tanda baca biasa,
     * sesuai pedoman penulisan situs. "<strong>Label</strong> — teks" menjadi "<strong>Label</strong>: teks",
     * selebihnya menjadi koma. Dilakukan saat tampil supaya konten lama otomatis ikut rapi.
     */
    function clean_dashes(?string $html): string
    {
        $html = (string) $html;
        $html = preg_replace('#(</(?:strong|b)>)\s*(?:&mdash;|&\#8212;|—)\s*#u', '$1: ', $html);

        return preg_replace('#\s*(?:&mdash;|&\#8212;|—)\s*#u', ', ', $html);
    }
}

if (!function_exists('content_toc')) {
    /**
     * Daftar isi dibuat di server dari heading H2 dan H3 pada isi halaman, sekaligus memberi id jangkar
     * ke tiap heading (yang sudah punya id dibiarkan). Heading pertanyaan FAQ (itemprop="name") dilewati.
     * Hasil: ['html' => isi dengan id, 'items' => [['level' => 2|3, 'text' => ..., 'id' => ...], ...]].
     */
    function content_toc(?string $html): array
    {
        $html = (string) $html;
        $items = [];
        $used = [];

        $html = preg_replace_callback('/<h([23])([^>]*)>(.*?)<\/h\1>/is', function ($m) use (&$items, &$used) {
            [$whole, $level, $attrs, $inner] = $m;

            if (stripos($attrs, 'itemprop') !== false) {
                return $whole;
            }

            $text = trim(html_entity_decode(strip_tags($inner), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            if ($text === '') {
                return $whole;
            }

            if (preg_match('/\sid\s*=\s*["\']([^"\']+)["\']/i', $attrs, $idMatch)) {
                $id = $idMatch[1];
            } else {
                $base = \Illuminate\Support\Str::slug($text) ?: 'bagian';
                $id = $base;
                for ($n = 2; isset($used[$id]); $n++) {
                    $id = $base . '-' . $n;
                }
                $attrs .= ' id="' . $id . '"';
            }

            $used[$id] = true;
            $items[] = ['level' => (int) $level, 'text' => $text, 'id' => $id];

            return '<h' . $level . $attrs . '>' . $inner . '</h' . $level . '>';
        }, $html);

        return ['html' => $html, 'items' => $items];
    }
}

if (!function_exists('content_faq_items')) {
    /**
     * Gabungan FAQ dari kolom `faq` (diisi di admin) dan FAQ microdata yang sudah ada di dalam isi,
     * tanpa pertanyaan ganda. Hasil: [['question' => ..., 'answer' => ...], ...].
     */
    function content_faq_items($faqField, ?string $html): array
    {
        $items = [];
        $seen = [];
        $add = function (string $q, string $a) use (&$items, &$seen) {
            $q = trim(strip_tags($q));
            $a = trim(preg_replace('/\s+/', ' ', strip_tags($a)));
            $key = mb_strtolower($q);
            if ($q === '' || $a === '' || isset($seen[$key])) {
                return;
            }
            $seen[$key] = true;
            $items[] = ['question' => $q, 'answer' => $a];
        };

        foreach ((array) $faqField as $row) {
            $add((string) ($row['pertanyaan'] ?? ''), (string) ($row['jawaban'] ?? ''));
        }

        if (preg_match_all('/<h3[^>]*itemprop="name"[^>]*>(.*?)<\/h3>.*?itemprop="text"[^>]*>(.*?)<\/div>/s', (string) $html, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $m) {
                $add($m[1], $m[2]);
            }
        }

        return $items;
    }
}

if (!function_exists('wordpress_latest_posts')) {
    /**
     * Mengambil daftar artikel terbaru yang sudah terbit dari database WordPress (/artikel/)
     * lengkap dengan gambar thumbnail (_thumbnail_id / _wp_attached_file) dan kategori
     * secara langsung di sisi server (di-cache 30 menit).
     */
    function wordpress_latest_posts(int $limit = 6): array
    {
        return \Illuminate\Support\Facades\Cache::remember("wp_latest_posts_ssr_v2_{$limit}", 30 * 60, function () use ($limit) {
            $posts = [];

            $candidates = [
                [
                    'host' => env('WP_DB_HOST', 'localhost'),
                    'db'   => env('WP_DB_DATABASE', 'azolatek_wordpress'),
                    'user' => env('WP_DB_USERNAME', 'azolatek_wp'),
                    'pass' => env('WP_DB_PASSWORD', 'Azolatekno@123_4'),
                ],
                [
                    'host' => config('database.connections.mysql.host', '127.0.0.1'),
                    'db'   => env('WP_DB_DATABASE', 'azolatek_wordpress'),
                    'user' => config('database.connections.mysql.username', 'root'),
                    'pass' => config('database.connections.mysql.password', ''),
                ],
            ];

            foreach ($candidates as $cred) {
                try {
                    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $cred['host'], $cred['db']);
                    $pdo = new \PDO($dsn, $cred['user'], $cred['pass'], [
                        \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION,
                        \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                        \PDO::ATTR_TIMEOUT            => 2,
                    ]);

                    $stmt = $pdo->prepare("
                        SELECT
                            p.ID,
                            p.post_title,
                            p.post_name,
                            p.post_date,
                            p.post_excerpt,
                            p.post_content,
                            pm_file.meta_value AS thumb_file,
                            (
                                SELECT t.name
                                FROM wp_term_relationships tr
                                INNER JOIN wp_term_taxonomy tt
                                    ON tr.term_taxonomy_id = tt.term_taxonomy_id
                                    AND tt.taxonomy = 'category'
                                INNER JOIN wp_terms t
                                    ON tt.term_id = t.term_id
                                WHERE tr.object_id = p.ID
                                ORDER BY tt.parent DESC, t.term_id ASC
                                LIMIT 1
                            ) AS category_name
                        FROM wp_posts p
                        LEFT JOIN wp_postmeta pm_thumb
                            ON p.ID = pm_thumb.post_id
                            AND pm_thumb.meta_key = '_thumbnail_id'
                        LEFT JOIN wp_postmeta pm_file
                            ON pm_thumb.meta_value = pm_file.post_id
                            AND pm_file.meta_key = '_wp_attached_file'
                        WHERE p.post_type = 'post'
                          AND p.post_status = 'publish'
                          AND p.post_name != ''
                        ORDER BY p.post_date DESC
                        LIMIT :lim
                    ");
                    $stmt->bindValue(':lim', $limit, \PDO::PARAM_INT);
                    $stmt->execute();
                    $rows = $stmt->fetchAll();

                    foreach ($rows as $row) {
                        $title = trim(html_entity_decode(strip_tags((string) $row['post_title']), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                        $slug  = trim((string) $row['post_name'], '/');
                        if ($title === '' || $slug === '') {
                            continue;
                        }

                        $rawExcerpt = trim((string) $row['post_excerpt']) !== ''
                            ? (string) $row['post_excerpt']
                            : (string) $row['post_content'];
                        $cleanExcerpt = preg_replace('/<!--.*?-->/s', '', $rawExcerpt);
                        $cleanExcerpt = preg_replace('/\[[^\]]+\]/', '', (string) $cleanExcerpt);
                        $cleanExcerpt = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string) $cleanExcerpt), ENT_QUOTES | ENT_HTML5, 'UTF-8')));

                        // Tentukan URL gambar featured image atau gambar pertama di dalam isi artikel
                        $imageUrl = null;
                        $thumbFile = trim((string) ($row['thumb_file'] ?? ''), '/');
                        if ($thumbFile !== '') {
                            // Gunakan ukuran medium_large (768x432) jika file fisiknya ada agar loading ringan, atau file asli
                            $ext = pathinfo($thumbFile, PATHINFO_EXTENSION);
                            $baseNoExt = substr($thumbFile, 0, -(strlen($ext) + 1));
                            $candidate768 = $baseNoExt . '-768x432.' . $ext;
                            if (is_file(public_path('artikel/wp-content/uploads/' . $candidate768))) {
                                $imageUrl = url('/artikel/wp-content/uploads/' . $candidate768);
                            } else {
                                $imageUrl = url('/artikel/wp-content/uploads/' . $thumbFile);
                            }
                        } elseif (preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', (string) $row['post_content'], $imgMatch)) {
                            $imageUrl = $imgMatch[1];
                        }

                        if (!$imageUrl) {
                            $imageUrl = asset('img/share-azolatekno.jpg');
                        }

                        $categoryName = trim(html_entity_decode((string) ($row['category_name'] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                        if ($categoryName === '' || strtolower($categoryName) === 'uncategorized') {
                            $categoryName = 'Artikel';
                        }

                        $carbonDate = \Carbon\Carbon::parse($row['post_date'])->locale('id');

                        $posts[] = [
                            'title'    => clean_dashes($title),
                            'slug'     => $slug,
                            'url'      => rtrim(url('/artikel/' . $slug), '/') . '/',
                            'image'    => $imageUrl,
                            'category' => $categoryName,
                            'date'     => $carbonDate->translatedFormat('j F Y'),
                            'iso_date' => $carbonDate->toDateString(),
                            'excerpt'  => \Illuminate\Support\Str::limit(clean_dashes($cleanExcerpt), 130),
                        ];
                    }

                    if (!empty($posts)) {
                        return $posts;
                    }
                } catch (\Throwable $e) {
                    // Lanjut ke kandidat koneksi berikutnya atau fallback statis
                }
            }

            // Fallback SSR terjamin jika database WordPress belum terhubung di environment lokal
            $fallbacks = [
                [
                    'title'    => 'Website Kena Hack Judi Online: 5 Celah Fatal yang Jarang Disadari dan Cara Membersihkannya Sampai Akar',
                    'slug'     => 'website-kena-hack-judi-online-dan-solusinya',
                    'image'    => url('/artikel/wp-content/uploads/2026/11/website-kena-hack-judi-online.jpg'),
                    'category' => 'Keamanan Digital',
                    'date'     => '23 November 2026',
                    'iso_date' => '2026-11-23',
                    'excerpt'  => 'Mengapa website resmi bisa disusupi halaman slot padahal password aman? Bongkar 5 celah fatal backdoor dan cara membersihkannya tuntas.',
                ],
                [
                    'title'    => 'File llms.txt: 1 Rahasia Fatal Agar Website Tidak "Ghaib" di Mata AI',
                    'slug'     => 'file-llms-txt-rahasia-website-agentic-ai',
                    'image'    => url('/artikel/wp-content/uploads/2026/11/fungsi-file-llms-txt.png'),
                    'category' => 'Website & SEO',
                    'date'     => '21 November 2026',
                    'iso_date' => '2026-11-21',
                    'excerpt'  => 'Panduan lengkap fungsi dan cara membuat file llms.txt agar konten website bisnis mudah dibaca dan direkomendasikan oleh Agentic AI.',
                ],
                [
                    'title'    => 'Kebobolan Binance Triliunan Rupiah: Celah EIP-7702 dan Berawal Dari Laptop DevOps',
                    'slug'     => 'kebobolan-binance-celah-devops-eip-7702',
                    'image'    => url('/artikel/wp-content/uploads/2026/11/ilustrasi-kebobolan-binance.png'),
                    'category' => 'Keamanan Digital',
                    'date'     => '20 November 2026',
                    'iso_date' => '2026-11-20',
                    'excerpt'  => 'Kronologi lengkap kasus peretasan Binance melalui rekayasa sosial pada laptop engineer DevOps dan eksploitasi smart contract EIP-7702.',
                ],
                [
                    'title'    => 'Trafik Website Anjlok 60% Gara-Gara AI? Ini Cara Selamatkan Bisnis di Era Zero-Click Search Google!',
                    'slug'     => 'era-zero-click-search-google-dan-solusi-aio',
                    'image'    => url('/artikel/wp-content/uploads/2026/10/dari-seo-ke-geo-dan-aio.jpg'),
                    'category' => 'Website & SEO',
                    'date'     => '20 November 2026',
                    'iso_date' => '2026-11-20',
                    'excerpt'  => 'Mengapa fenomena Zero-Click Search membuat trafik organik turun drastis dan bagaimana strategi AI Optimization (AIO) menjaga konversi bisnis.',
                ],
                [
                    'title'    => 'P(doom) Adalah: Istilah AI yang Makin Viral dan Mengapa Pebisnis Harus Paham',
                    'slug'     => 'pdoom-adalah-istilah-ai-yang-makin-viral',
                    'image'    => url('/artikel/wp-content/uploads/2026/09/singulatity-ai.jpg'),
                    'category' => 'Artificial Intelligence',
                    'date'     => '19 September 2026',
                    'iso_date' => '2026-09-19',
                    'excerpt'  => 'Mengenal arti P(doom) dalam perkembangan kecerdasan buatan serta dampaknya terhadap keamanan data dan operasional bisnis modern.',
                ],
                [
                    'title'    => 'Cara Memasang Iklan Konversi Google Ads agar Budget Tidak Boncos',
                    'slug'     => 'cara-memasang-iklan-konversi-google-ads',
                    'image'    => url('/artikel/wp-content/uploads/2026/06/setting-konversi-google-ads.png'),
                    'category' => 'Digital Marketing',
                    'date'     => '5 November 2026',
                    'iso_date' => '2026-11-05',
                    'excerpt'  => 'Panduan praktis setting conversion tracking dan pemilihan keyword buyer intent di Google Ads agar anggaran iklan menghasilkan leads nyata.',
                ],
            ];

            return array_map(function (array $item) {
                $item['url'] = rtrim(url('/artikel/' . $item['slug']), '/') . '/';
                return $item;
            }, array_slice($fallbacks, 0, $limit));
        });
    }
}

if (!function_exists('public_web_path')) {
    /**
     * Mengarah ke web root publik (di cPanel: ../public_html jika tersedia, selain itu public_path()).
     */
    function public_web_path(string $path = ''): string
    {
        $root = is_dir(base_path('../public_html'))
            ? base_path('../public_html')
            : public_path();

        return $path === '' ? $root : $root . DIRECTORY_SEPARATOR . ltrim($path, '/\\');
    }
}

if (!function_exists('split_html_before_faq')) {
    /**
     * Memisahkan HTML deskripsi sebelum blok FAQ tertanam (heading FAQ atau div FAQPage)
     * agar section Portofolio bisa disisipkan tepat di antara Deskripsi dan FAQ.
     *
     * @return array{before: string, after: string}
     */
    function split_html_before_faq(string $html): array
    {
        $pattern = '/<h[23][^>]*>[^<]*(?:\bFAQ\b|Pertanyaan\s+(?:yang\s+Sering|Seputar|Umum))[^<]*<\/h[23]>|<div[^>]*itemtype=["\']https?:\/\/schema\.org\/FAQPage["\'][^>]*>/i';
        if (preg_match($pattern, $html, $match, PREG_OFFSET_CAPTURE)) {
            $offset = $match[0][1];
            return [
                'before' => substr($html, 0, $offset),
                'after' => substr($html, $offset),
            ];
        }

        return [
            'before' => $html,
            'after' => '',
        ];
    }
}
