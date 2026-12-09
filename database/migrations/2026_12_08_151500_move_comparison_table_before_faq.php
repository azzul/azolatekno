<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $moveBlockBeforeFaq = function (string $html): string {
            $compPattern = '/(<h2[^>]*>\s*Perbandingan Jasa Pembuatan Website Azolatekno vs Kompetitor\s*<\/h2>[\s\S]*?<\/ul>)/i';
            if (! preg_match($compPattern, $html, $compMatch, PREG_OFFSET_CAPTURE)) {
                return $html;
            }

            $compBlock = $compMatch[1][0];
            $compOffset = $compMatch[1][1];

            $faqPattern = '/<h[23][^>]*>[^<]*(?:\bFAQ\b|Pertanyaan\s+yang\s+Sering)[^<]*<\/h[23]>|<div[^>]*itemtype=["\']https?:\/\/schema\.org\/FAQPage["\'][^>]*>/i';
            if (! preg_match($faqPattern, $html, $faqMatch, PREG_OFFSET_CAPTURE)) {
                return $html;
            }

            $faqOffset = $faqMatch[0][1];
            // Jika tabel perbandingan sudah berada sebelum FAQ, tidak perlu dipindah
            if ($compOffset < $faqOffset) {
                return $html;
            }

            // Hapus blok perbandingan dari posisi lama (setelah FAQ) dan sisipkan tepat sebelum FAQ
            $withoutComp = substr($html, 0, $compOffset) . substr($html, $compOffset + strlen($compBlock));
            $withoutComp = trim($withoutComp);

            if (preg_match($faqPattern, $withoutComp, $newFaqMatch, PREG_OFFSET_CAPTURE)) {
                $newFaqOffset = $newFaqMatch[0][1];
                return trim(substr($withoutComp, 0, $newFaqOffset)) . "\n\n" . trim($compBlock) . "\n\n" . trim(substr($withoutComp, $newFaqOffset));
            }

            return $html;
        };

        // 1. Produk
        $productSlugs = ['jasa-pembuatan-website', 'paket-web-hosting-seo'];
        foreach (DB::table('produk')->whereIn('slug_produk', $productSlugs)->get() as $product) {
            $updated = $moveBlockBeforeFaq((string) ($product->long_desc ?? ''));
            if ($updated !== (string) ($product->long_desc ?? '')) {
                DB::table('produk')
                    ->where('kode_produk', $product->kode_produk)
                    ->update(['long_desc' => $updated, 'updated_at' => now()]);
            }
            Cache::forget("produk-detail_{$product->slug_produk}");
            \App\Http\Middleware\CacheResponse::forgetPath('/layanan/' . $product->slug_produk);
        }

        // 2. Custom Content
        $customSlugs = [
            'jasa-pembuatan-web-solo',
            'jasa-pembuatan-website-karanganyar',
            'jasa-pembuatan-website-sragen',
            'jasa-pembuatan-website-boyolali',
            'jasa-pembuatan-website-jogja',
            'jasa-pembuatan-website-wonogiri',
            'jasa-pembuatan-website-terdekat',
            'jasa-pembuatan-website-sukoharjo',
            'jasa-pembuatan-website-klaten',
            'jasa-pembuatan-website-kediri',
            'harga-jasa-pembuatan-website',
            'jasa-pembuatan-website-toko-online',
            'jasa-pembuatan-website-rental-mobil',
            'jasa-pembuatan-website-company-profile',
            'jasa-pembuatan-website-restoran',
            'jasa-pembuatan-website-klinik-dokter',
            'jasa-pembuatan-website-sekolah',
            'jasa-pembuatan-website-properti',
            'jasa-pembuatan-website-umkm',
        ];

        foreach (DB::table('custom_content')->whereIn('slug_content', $customSlugs)->get() as $content) {
            $updated = $moveBlockBeforeFaq((string) ($content->isi ?? ''));
            if ($updated !== (string) ($content->isi ?? '')) {
                DB::table('custom_content')
                    ->where('id_content', $content->id_content)
                    ->update(['isi' => $updated, 'updated_at' => now()]);
            }
            Cache::forget("konten2_{$content->slug_content}");
            Cache::forget("meta_{$content->slug_content}");
            \App\Http\Middleware\CacheResponse::forgetPath('/' . $content->slug_content);
        }
    }

    public function down(): void
    {
        //
    }
};
