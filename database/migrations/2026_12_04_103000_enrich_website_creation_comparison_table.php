<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $marker = 'Perbandingan Jasa Pembuatan Website Azolatekno vs Kompetitor';

        $comparisonBlock = <<<'HTML'
<h2>Perbandingan Jasa Pembuatan Website Azolatekno vs Kompetitor</h2>
<p>
Sebelum memilih vendor, pastikan Anda tidak hanya tergiur harga murah di awal namun harus membayar banyak biaya tambahan di belakang. Di <strong>Azolatekno</strong>, Anda mendapatkan ekosistem digital siap jualan dari hari pertama, bukan sekadar tampilan website kosong:
</p>

<div class="my-6 overflow-x-auto not-prose">
    <table class="w-full min-w-[640px] border-collapse overflow-hidden rounded-2xl border border-ink-200 bg-white text-left text-sm shadow-soft">
        <thead>
            <tr class="bg-ink-950 text-white">
                <th class="p-4 font-semibold">Fitur &amp; Keunggulan</th>
                <th class="p-4 font-semibold bg-brand-700 text-white">Azolatekno (All-in-One)</th>
                <th class="p-4 font-semibold text-ink-300">Kompetitor / Vendor Lain</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-ink-100">
            <tr class="hover:bg-brand-50/30">
                <td class="p-4 font-semibold text-ink-900">Include SEO &amp; GEO (Google + AI)</td>
                <td class="p-4 font-medium text-brand-800 bg-brand-50/40">
                    &#10004; <strong>Gratis optimasi SEO &amp; GEO selama 1 bulan penuh</strong> agar website mudah tembus Google &amp; direkomendasikan AI (ChatGPT, Gemini, Perplexity).
                </td>
                <td class="p-4 text-ink-500">
                    &#10006; Hanya buat web jadi tanpa optimasi SEO/AI, atau dikenakan biaya bulanan terpisah.
                </td>
            </tr>
            <tr class="hover:bg-brand-50/30">
                <td class="p-4 font-semibold text-ink-900">Biaya Hosting + Domain 1 Tahun</td>
                <td class="p-4 font-medium text-brand-800 bg-brand-50/40">
                    &#10004; <strong>Sudah termasuk</strong> domain (.com/.id) &amp; cloud hosting cepat selama 1 tahun penuh + SSL HTTPS.
                </td>
                <td class="p-4 text-ink-500">
                    &#9888; Sering dipisah dari harga awal atau memakai hosting lambat berkapasitas kecil.
                </td>
            </tr>
            <tr class="hover:bg-brand-50/30">
                <td class="p-4 font-semibold text-ink-900">Setting Google Ads</td>
                <td class="p-4 font-medium text-brand-800 bg-brand-50/40">
                    &#10004; <strong>Gratis jasa setting Google Ads</strong> (riset kata kunci &amp; struktur kampanye siap tayang).
                </td>
                <td class="p-4 text-ink-500">
                    &#10006; Tidak termasuk, atau kena biaya setup terpisah Rp500rb – Rp2jt+.
                </td>
            </tr>
            <tr class="hover:bg-brand-50/30">
                <td class="p-4 font-semibold text-ink-900">Setting Konversi, GTM, GSC &amp; GA4</td>
                <td class="p-4 font-medium text-brand-800 bg-brand-50/40">
                    &#10004; <strong>Gratis pemasangan lengkap</strong> Google Tag Manager, Tracking Konversi (klik WA/form), Google Search Console &amp; Google Analytics.
                </td>
                <td class="p-4 text-ink-500">
                    &#10006; Tidak dipasang atau hanya pasang kode dasar tanpa pelacakan konversi.
                </td>
            </tr>
            <tr class="hover:bg-brand-50/30">
                <td class="p-4 font-semibold text-ink-900">Optimasi / Pembuatan Google Maps</td>
                <td class="p-4 font-medium text-brand-800 bg-brand-50/40">
                    &#10004; <strong>Gratis optimasi Google Maps</strong>. Jika bisnis belum punya titik Maps, langsung kami buatkan gratis.
                </td>
                <td class="p-4 text-ink-500">
                    &#10006; Tidak termasuk dalam paket pembuatan website.
                </td>
            </tr>
            <tr class="hover:bg-brand-50/30">
                <td class="p-4 font-semibold text-ink-900">Integrasi Sosial Media &amp; Google Maps Business</td>
                <td class="p-4 font-medium text-brand-800 bg-brand-50/40">
                    &#10004; <strong>Terintegrasi penuh</strong> dengan WhatsApp, Instagram, TikTok, Facebook, dan Google Maps Business.
                </td>
                <td class="p-4 text-ink-500">
                    &#9888; Hanya link ikon standar tanpa sinkronisasi entitas bisnis.
                </td>
            </tr>
            <tr class="hover:bg-brand-50/30">
                <td class="p-4 font-semibold text-ink-900">Konsultasi Strategi Bisnis</td>
                <td class="p-4 font-medium text-brand-800 bg-brand-50/40">
                    &#10004; <strong>Gratis konsultasi</strong> penentuan struktur penawaran, copywriting, dan strategi datangkan pelanggan.
                </td>
                <td class="p-4 text-ink-500">
                    &#10006; Sekadar mengerjakan desain sesuai bahan dari klien tanpa arahan konversi.
                </td>
            </tr>
        </tbody>
    </table>
</div>

<h3>7 Keunggulan Eksklusif yang Langsung Anda Terima</h3>
<ul>
    <li><strong>Include SEO &amp; GEO (Gratis Optimasi 1 Bulan):</strong> Struktur konten, schema markup, dan <a href="/jasa-geo-generative-engine-optimization">optimasi GEO (Generative Engine Optimization)</a> dikerjakan agar website Anda mudah masuk ranking Google sekaligus direkomendasikan oleh AI seperti ChatGPT, Gemini, dan Perplexity.</li>
    <li><strong>Terima Beres Domain &amp; Hosting 1 Tahun:</strong> Tidak perlu pusing membeli server atau setting DNS secara terpisah.</li>
    <li><strong>Siap Iklan dengan Gratis Setting Google Ads:</strong> Ketika ingin mempercepat penjualan lewat iklan berbayar, tim kami bantu siapkan kampanye Google Ads Anda secara gratis.</li>
    <li><strong>Data &amp; Konversi Terukur Penuh:</strong> Pemasangan Google Tag Manager (GTM), event tracking konversi WhatsApp/formulir, Google Search Console, dan Google Analytics 4 sudah terpasang rapi.</li>
    <li><strong>Gratis Optimasi atau Pembuatan Google Maps:</strong> Membantu bisnis Anda mudah ditemukan pelanggan sekitar melalui Google Maps &amp; pencarian lokal.</li>
    <li><strong>Terintegrasi Sosial Media &amp; Google Maps Business:</strong> Menghubungkan seluruh kanal digital bisnis Anda untuk meningkatkan kepercayaan calon pembeli.</li>
    <li><strong>Gratis Konsultasi Sebelum &amp; Sesudah Jadi:</strong> Kami bertindak sebagai partner pertumbuhan digital bisnis Anda, bukan sekadar vendor teknis.</li>
</ul>
HTML;

        // 1. Update Produk (Layanan: jasa-pembuatan-website & paket-web-hosting-seo)
        $productSlugs = ['jasa-pembuatan-website', 'paket-web-hosting-seo'];
        $products = DB::table('produk')->whereIn('slug_produk', $productSlugs)->get();

        foreach ($products as $product) {
            $longDesc = (string) ($product->long_desc ?? '');
            if (! str_contains($longDesc, $marker)) {
                $updatedLongDesc = trim($longDesc) . "\n\n" . $comparisonBlock;
                DB::table('produk')
                    ->where('kode_produk', $product->kode_produk)
                    ->update([
                        'long_desc' => $updatedLongDesc,
                        'updated_at' => now(),
                    ]);
            }
            Cache::forget("produk_{$product->slug_produk}");
            \App\Http\Middleware\CacheResponse::forgetPath('/layanan/' . $product->slug_produk);
        }

        // 2. Update Custom Content (semua halaman jasa pembuatan website & harga)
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

        $customContents = DB::table('custom_content')
            ->whereIn('slug_content', $customSlugs)
            ->get();

        foreach ($customContents as $content) {
            $isi = (string) ($content->isi ?? '');
            if (! str_contains($isi, $marker)) {
                $updatedIsi = trim($isi) . "\n\n" . $comparisonBlock;
                DB::table('custom_content')
                    ->where('id_content', $content->id_content)
                    ->update([
                        'isi' => $updatedIsi,
                        'updated_at' => now(),
                    ]);
            }
            Cache::forget("konten2_{$content->slug_content}");
            Cache::forget("meta_{$content->slug_content}");
            \App\Http\Middleware\CacheResponse::forgetPath('/' . $content->slug_content);
        }

        Cache::forget('produk_index');
        \App\Http\Middleware\CacheResponse::forgetPath('/layanan');
    }

    public function down(): void
    {
        // Tidak rollback konten
    }
};
