<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\CaseStudy;
use App\Models\CustomContent;
use App\Models\Toko;
use App\Models\EtalaseKategori;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class SitemapController extends Controller
{
    public function generate()
    {
        $this->authorizeRegeneration();

        URL::forceRootUrl(config('app.canonical_url'));
        URL::forceScheme('https');

        $products = Produk::where('is_available', 'Y')->get();

        $redirectedSlugs = redirected_slugs();
        $customContents = CustomContent::whereNotIn('slug_content', $redirectedSlugs)->get();

        $latestContent = $this->latest(
            $products->max('updated_at'),
            $customContents->max('updated_at')
        );

        $viewDate = fn (string $view) => $this->fileDate(resource_path('views/' . $view . '.blade.php'));

        $sitemapData = [];
        $add = function (string $url, $lastmod, float $priority, string $changefreq = 'weekly', array $images = []) use (&$sitemapData) {
            $lastmodCarbon = $lastmod instanceof Carbon ? $lastmod : ($lastmod ? $this->toCarbon($lastmod) : null);
            $sitemapData[] = [
                'url' => $url,
                'priority' => $priority,
                'lastmod' => $lastmodCarbon,
                'changefreq' => $changefreq,
                'images' => $images,
            ];
        };

        // Halaman Beranda (dengan Gambar Brand Utama)
        $add(route('home'), $this->latest($viewDate('index'), $latestContent), 1.0, 'daily', [
            [
                'loc' => url('/img/azolatekno-width.webp'),
                'title' => 'Azolatekno - Jasa Pembuatan Website, Optimasi SEO Google & AI',
            ],
            [
                'loc' => url('/img/hero/scene-dusk.webp'),
                'title' => 'Solusi Digital Bisnis Indonesia - Azolatekno',
            ],
        ]);

        // Halaman Navigasi Utama
        $add(route('layanan'), $this->latest($viewDate('model'), $products->max('updated_at')), 0.9, 'weekly');
        $add(route('informasi-penting'), $this->latest($viewDate('informasi-penting'), $customContents->max('updated_at')), 0.8, 'weekly');
        $add(route('pricelist'), $viewDate('pricelist'), 0.9, 'weekly');
        $add(route('affiliate.landing'), $viewDate('affiliate/landing'), 0.8, 'weekly', [
            [
                'loc' => url('/img/azolatekno-width.webp'),
                'title' => 'Program Afiliasi Azolatekno - Komisi 10% Jasa Website & SEO',
            ],
        ]);
        $add(route('about'), $viewDate('about-us'), 0.7, 'monthly');
        $add(route('clients'), $this->fileDate(config_path('clients.php')), 0.7, 'monthly');
        $add(route('galeri'), $viewDate('galeri'), 0.6, 'monthly');
        $add(route('tools'), $this->fileDate(config_path('tools.php')), 0.8, 'weekly');
        $add(route('testimonial'), $viewDate('testimoni'), 0.7, 'monthly');
        $add(route('contact'), $viewDate('contact-us'), 0.8, 'yearly');
        $add(route('terms'), $viewDate('terms-conditions'), 0.3, 'yearly');
        $add(route('privacy'), $viewDate('privacy-policy'), 0.3, 'yearly');
        $add(route('license-info'), $viewDate('license-info'), 0.3, 'yearly');

        // Tools Prioritas Tinggi (lengkap dengan og/icon image jika ada)
        $add(route('struk.index'), $viewDate('tools/struk-generator'), 0.9, 'weekly');
        $add(route('hpp.index'), $viewDate('kalkulator-hpp'), 0.9, 'weekly');
        $add(route('invoice.index'), $viewDate('invoice-generator'), 0.8, 'weekly');
        $add(route('quotation.index'), $this->fileDate(app_path('Http/Controllers/HomeController.php')), 0.8, 'weekly');

        // Detail Layanan Pilar (dengan Image Produk)
        foreach ($products as $product) {
            $images = [];
            if (!empty($product->image_produk)) {
                $images[] = [
                    'loc' => url('/img/product/' . $product->image_produk),
                    'title' => $product->nama_produk . ' - Azolatekno',
                ];
            }
            $add(
                route('layanan.detail', ['slug_produk' => $product->slug_produk]),
                $this->toCarbon($product->updated_at),
                0.9,
                'weekly',
                $images
            );
        }

        // Halaman Jasa Custom Content (dengan Image Banner Content)
        foreach ($customContents as $content) {
            $images = [];
            if (!empty($content->img_content)) {
                $images[] = [
                    'loc' => url('/img/content/' . $content->img_content),
                    'title' => ($content->page_name ?: $content->judul) . ' - Azolatekno',
                ];
            }
            $add(
                route('custom', ['slug_content' => $content->slug_content]),
                $this->toCarbon($content->updated_at),
                0.8,
                'weekly',
                $images
            );
        }

        // Tools Tambahan
        foreach (config('tools.items', []) as $tool) {
            if (empty($tool['meta'])) {
                continue;
            }
            $add(url('/tools/' . $tool['slug']), $this->fileDate(resource_path('views/tools/' . $tool['slug'] . '.blade.php')), 0.7, 'monthly');
        }

        // Studi Kasus Klien
        $caseDate = $this->fileDate(config_path('case-studies.php'));
        $dbCases = CaseStudy::where('is_active', true)->get();
        if ($dbCases->isNotEmpty()) {
            foreach ($dbCases as $c) {
                $lastmod = $c->updated_at ?: $caseDate;
                $add(url('/klien-kami/' . $c->slug), $lastmod, 0.7, 'monthly');
            }
        } else {
            foreach (config('case-studies', []) as $case) {
                $add(url('/klien-kami/' . $case['slug']), $caseDate, 0.7, 'monthly');
            }
        }

        $xmlContent = view('sitemap.index', compact('sitemapData'))->render();

        // Tulis ke public_main (root public_html) serta public/ lokal
        try {
            Storage::disk('public_main')->put('sitemap.xml', $xmlContent);
        } catch (\Throwable $e) {}
        
        File::put(public_path('sitemap.xml'), $xmlContent);

        return response()->json([
            'message' => 'Sitemap generated and saved successfully',
            'total_urls' => count($sitemapData),
        ]);
    }

    private function authorizeRegeneration(): void
    {
        $key = (string) config('services.sitemap_regen_key');
        $given = (string) request()->query('key', '');

        $byKey = $key !== '' && $given !== '' && hash_equals($key, $given);

        abort_unless(Auth::check() || $byKey || app()->environment('local'), 404);
    }

    private function toCarbon($value): ?Carbon
    {
        return $value ? Carbon::parse($value) : null;
    }

    private function fileDate(string $path): ?Carbon
    {
        return is_file($path) ? Carbon::createFromTimestamp(filemtime($path)) : null;
    }

    private function latest(...$dates): ?Carbon
    {
        $dates = array_filter(array_map(fn ($d) => $this->toCarbon($d), $dates));

        return $dates ? collect($dates)->max() : null;
    }

    /**
     * Generate llms.txt & llms-full.txt (llmstxt.org) untuk AI Search Engines (ChatGPT, Perplexity, Gemini, Claude).
     */
    public function generateLlmsTxt()
    {
        $this->authorizeRegeneration();

        URL::forceRootUrl(config('app.canonical_url'));
        URL::forceScheme('https');

        $products = Produk::where('is_available', 'Y')->orderBy('nama_produk')->get();
        $articles = CustomContent::whereNotIn('slug_content', redirected_slugs())->orderBy('judul')->get();

        // 1. GENERATE llms.txt (Ringkas & Cepat untuk AI Inference)
        $lines = [];
        $lines[] = '# Azolatekno';
        $lines[] = '';
        $lines[] = '> Azolatekno adalah agensi digital partner solusi teknologi dan pemasaran online di Indonesia: Jasa Pembuatan Website modern, Optimasi SEO Google & AI (AIO), Pengembangan E-Commerce, Integrasi AI & Chatbot, serta Optimasi Google Maps.';
        $lines[] = '';
        $lines[] = '- Website Resmi: https://azolatekno.com';
        $lines[] = '- WhatsApp Konsultasi: 0851-2937-0703 (https://wa.me/6285129370703)';
        $lines[] = '- Email: info@azolatekno.com';
        $lines[] = '- Lokasi Kantor: Dalon, RT 03 RW 04 Sroyo, Kec. Jaten, Karanganyar, Jawa Tengah 57731 (Solo Raya)';
        $lines[] = '- Jangkauan Layanan: Melayani seluruh Indonesia (Jakarta, Surabaya, Bandung, Semarang, Medan, Bali, dll.) & Solo Raya';
        $lines[] = '- Jam Operasional: Senin - Sabtu 08.00 - 21.00 WIB';
        $lines[] = '- Detail Lengkap untuk AI: https://azolatekno.com/llms-full.txt';
        $lines[] = '';

        $lines[] = '## Layanan Utama';
        foreach ($products as $product) {
            $desc = trim((string) $product->desc_meta) ?: $product->nama_produk;
            $lines[] = '- [' . $product->nama_produk . '](' . route('layanan.detail', ['slug_produk' => $product->slug_produk]) . '): ' . $desc;
        }
        $lines[] = '';

        $lines[] = '## Jasa Khusus & Pengembangan Digital';
        foreach ($articles as $article) {
            $desc = trim(strip_tags((string) $article->short_desc));
            $lines[] = '- [' . ($article->page_name ?: $article->judul) . '](' . route('custom', ['slug_content' => $article->slug_content]) . ')' . ($desc ? ': ' . $desc : '');
        }
        $lines[] = '';

        $lines[] = '## Program Kemitraan & Afiliasi';
        $lines[] = '- [Program Afiliasi Azolatekno](' . route('affiliate.landing') . '): Dapatkan komisi bersih 10% setiap merekomendasikan klien deal jasa website dan SEO. Pendaftaran instan via akun Google, minimal pencairan Rp 250.000 via transfer bank & e-Wallet.';
        $lines[] = '';

        $lines[] = '## Tools Gratis untuk Bisnis & UMKM';
        $lines[] = '- [Struk Online Generator](' . route('struk.index') . '): Buat dan cetak struk kasir thermal 58mm/80mm gratis tanpa login.';
        $lines[] = '- [Kalkulator HPP Online](' . route('hpp.index') . '): Hitung Harga Pokok Produksi dan margin keuntungan produk secara instan.';
        $lines[] = '- [Invoice Generator Online](' . route('invoice.index') . '): Buat invoice tagihan bisnis format PDF siap kirim.';
        $lines[] = '- [Generator Penawaran Harga](' . route('quotation.index') . '): Buat surat penawaran harga resmi untuk klien.';
        $lines[] = '';

        // Bersihkan cache artikel WordPress supaya saat tombol "Perbarui Sitemap & LLMs"
        // diklik di /admin, artikel WordPress yang baru saja di-Publish langsung terbaca
        // di llms.txt, llms-full.txt, Beranda (/), dan halaman /informasi-penting.
        \Illuminate\Support\Facades\Cache::forget('wp_latest_posts_ssr_6');
        \Illuminate\Support\Facades\Cache::forget('wp_latest_posts_ssr_20');
        \Illuminate\Support\Facades\Cache::forget('wp_latest_posts_ssr_v2_6');
        \Illuminate\Support\Facades\Cache::forget('wp_latest_posts_ssr_v2_20');
        \App\Http\Middleware\CacheResponse::forgetPath('/');
        \App\Http\Middleware\CacheResponse::forgetPath('/informasi-penting');

        $wpPosts = wordpress_latest_posts(20);
        if (!empty($wpPosts)) {
            $lines[] = '## Artikel & Riset Teknologi Terbaru (Blog Azolatekno)';
            $lines[] = '- [Indeks Artikel & Insight Teknologi](https://azolatekno.com/artikel/): Kumpulan riset mendalam seputar pengembangan website, keamanan siber, SEO Google, dan AI Optimization (AIO).';
            foreach ($wpPosts as $wpPost) {
                $wpUrl = 'https://azolatekno.com/artikel/' . $wpPost['slug'] . '/';
                $lines[] = '- [' . $wpPost['title'] . '](' . $wpUrl . '): ' . $wpPost['excerpt'];
            }
            $lines[] = '';
        }

        $lines[] = '## Akun Media Sosial Resmi';
        foreach (config('site.social', []) as $account) {
            $lines[] = '- [' . $account['label'] . '](' . $account['url'] . '): ' . $account['handle'];
        }
        $lines[] = '';

        $contentLlms = implode("\n", $lines);

        // 2. GENERATE llms-full.txt (Mendalam: Rincian Paket Harga, FAQ, Alur Kerja)
        $full = [];
        $full[] = '# Azolatekno - Dokumentasi Lengkap Pengetahuan AI (Full Knowledge Base)';
        $full[] = '';
        $full[] = '> Sumber referensi lengkap profil bisnis, rincian biaya, spesifikasi teknis, garansi, FAQ, dan alur kerja Azolatekno untuk mesin pencari kecerdasan buatan (LLM).';
        $full[] = '';
        $full[] = '## Profil & Keunggulan Azolatekno';
        $full[] = '1. Berdiri sejak tahun 2018 dengan pengalaman menangani puluhan proyek bisnis dari UMKM hingga perusahaan korporasi.';
        $full[] = '2. Slogan: "Kami Mengatasi Solusi, Bukan Sekadar Bikin Website". Pendekatan berorientasi pada hasil nyata bisnis: ranking Google, kemudahan konversi pembeli, dan stabilitas sistem.';
        $full[] = '3. Rating 5.0 di Google Maps dengan ulasan kepuasan klien nyata.';
        $full[] = '4. Kecepatan & Kualitas: Pengerjaan landing page & company profile standar mulai 3 hari kerja, garansi 3 bulan, dan dukungan perbaikan error hingga 1 tahun.';
        $full[] = '5. Fleksibilitas Teknologi: Menggunakan Laravel untuk web custom / aplikasi berbasis database, WordPress untuk kemudahan update mandiri klien, Flutter untuk aplikasi mobile Android, dan cloud VPS Linux untuk backend AI.';
        $full[] = '';

        $full[] = '## Daftar Harga & Paket Layanan Terbaru';
        $full[] = '- Paket Landing Page: Rp500.000 (1 halaman fokus konversi iklan/promo).';
        $full[] = '- Paket Website + Hosting: Rp1.800.000 (Website company profile 5 halaman, domain .com/.id 1 tahun, gratis SSL HTTPS).';
        $full[] = '- Paket Website + Hosting + SEO Dasar: Rp2.100.000 (Termasuk 8 artikel teroptimasi SEO).';
        $full[] = '- Paket Website + Hosting + SEO + Panel Admin: Rp2.700.000 (Dapat mengedit isi dan produk secara mandiri).';
        $full[] = '- Paket Website + SEO Google & AI 1 Tahun Penuh: Rp6.000.000 (Optimasi berkelanjutan 12 bulan).';
        $full[] = '- Jasa Upload & Deploy Project AI ke Hosting/VPS: Rp100.000 per project.';
        $full[] = '- Paket SEO Bulanan (Website & Google Maps): Mulai Rp500.000 - Rp1.500.000 per bulan.';
        $full[] = '- Program Afiliasi: Komisi 10% per deal proyek jasa website/SEO yang berhasil ditutup dari rekomendasi mitra. Minimal pencairan Rp250.000.';
        $full[] = '';

        $full[] = '## FAQ Penting';
        $full[] = 'Q: Apakah melayani klien di luar kota Solo?';
        $full[] = 'A: Ya, Azolatekno melayani seluruh Indonesia secara online (komunikasi via WhatsApp, Google Meet, dan email). Klien kami tersebar dari Jakarta, Bandung, Surabaya, hingga Palembang.';
        $full[] = '';
        $full[] = 'Q: Berapa lama pembuatan website di Azolatekno?';
        $full[] = 'A: Landing page dan company profile selesai dalam 3 hari kerja. Website toko online / sistem kompleks sekitar 14 hari kerja.';
        $full[] = '';
        $full[] = 'Q: Bagaimana alur kerja pemesanan jasa?';
        $full[] = 'A: Konsultasi gratis via WhatsApp -> Penentuan kebutuhan & timeline -> Pengerjaan teknis -> Approval & revisi hingga sesuai -> Pelunasan & serah terima akses server.';
        $full[] = '';

        $full[] = '## Indeks Halaman Web';
        $full[] = $contentLlms;

        $contentFull = implode("\n", $full);

        // Tulis llms.txt & llms-full.txt
        try {
            Storage::disk('public_main')->put('llms.txt', $contentLlms);
            Storage::disk('public_main')->put('llms-full.txt', $contentFull);
        } catch (\Throwable $e) {}

        File::put(public_path('llms.txt'), $contentLlms);
        File::put(public_path('llms-full.txt'), $contentFull);

        return response()->json([
            'message' => 'llms.txt and llms-full.txt generated successfully',
            'llms_length' => strlen($contentLlms),
            'llms_full_length' => strlen($contentFull),
        ]);
    }
}
