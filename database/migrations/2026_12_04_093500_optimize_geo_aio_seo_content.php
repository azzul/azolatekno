<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $geoFaq = json_encode([
            [
                'pertanyaan' => 'Apa itu Jasa GEO (Generative Engine Optimization)?',
                'jawaban' => 'Jasa GEO adalah layanan optimasi digital untuk memastikan brand, produk, dan website bisnis Anda direkomendasikan serta dikutip sebagai jawaban utama oleh mesin pencari berbasis AI (Large Language Models) seperti ChatGPT, Perplexity AI, Google Gemini, dan Claude.',
            ],
            [
                'pertanyaan' => 'Apa perbedaan Jasa GEO dengan SEO tradisional dan AIO?',
                'jawaban' => 'SEO tradisional menargetkan peringkat daftar link biru di Google Search. AIO (Artificial Intelligence Optimization) berfokus menembus Google AI Overviews. Sementara GEO (Generative Engine Optimization) memastikan entitas bisnis Anda dikenal, dipercaya, dan direkomendasikan langsung di dalam jawaban chatbot AI seperti ChatGPT, Perplexity, dan Gemini.',
            ],
            [
                'pertanyaan' => 'Mengapa bisnis di Indonesia perlu optimasi GEO sekarang?',
                'jawaban' => 'Perilaku calon pembeli B2B maupun ritel telah bergeser: mereka kini sering bertanya langsung ke ChatGPT atau Perplexity untuk meminta rekomendasi vendor terbaik. Jika brand Anda tidak dioptimasi untuk GEO, AI hanya akan menyebut nama kompetitor Anda.',
            ],
            [
                'pertanyaan' => 'Bagaimana cara kerja Jasa GEO di Azolatekno?',
                'jawaban' => 'Tim kami menggabungkan optimasi teknis dan otoritas entitas: implementasi file llms.txt & llms-full.txt, pemasangan Semantic JSON-LD Schema (Organization, Service, Product, FAQPage), restrukturisasi konten berbasis Information Gain & Answer-First, penguatan sitasi brand di web, serta pengujian prompt AI secara berkala.',
            ],
            [
                'pertanyaan' => 'Apakah ada bukti nyata hasil optimasi GEO Azolatekno?',
                'jawaban' => 'Ya. Salah satu klien kami di sektor industri tekstil (Altratex Group) berhasil masuk menjadi rekomendasi supplier kain terbaik di ChatGPT dan mesin AI lainnya, sekaligus menguasai halaman 1 Google dan menghasilkan puluhan order harian via WhatsApp secara organik.',
            ],
            [
                'pertanyaan' => 'Berapa lama hasil Jasa GEO mulai terlihat?',
                'jawaban' => 'Pada mesin pencari AI real-time yang melakukan web-browsing seperti Perplexity AI, ChatGPT Search, dan Google Gemini, sitasi dan rekomendasi mulai terdeteksi dalam 2 hingga 4 minggu setelah perbaikan struktur data dan otoritas halaman.',
            ],
            [
                'pertanyaan' => 'Berapa biaya Jasa GEO dan apakah cocok untuk UMKM?',
                'jawaban' => 'Biaya disesuaikan dengan kondisi website dan tingkat persaingan industri Anda, mulai dari paket setup teknis GEO (llms.txt + schema + audit konten) hingga pendampingan bulanan. Sangat cocok untuk UMKM, klinik, jasa profesional, maupun perusahaan B2B yang ingin mendominasi pasar lebih awal.',
            ],
        ], JSON_UNESCAPED_UNICODE);

        $geoIsi = <<<'HTML'
<p class="lead text-lg font-medium text-ink-800 leading-relaxed">
<strong>Jasa GEO (Generative Engine Optimization)</strong> adalah layanan optimasi website dan otoritas brand agar bisnis Anda direkomendasikan serta dikutip langsung oleh mesin pencari kecerdasan buatan (AI) seperti <strong>ChatGPT, Perplexity AI, Google Gemini, dan Claude</strong>.
</p>

<p>
Saat ini, calon pelanggan potensial tidak lagi hanya mengetik kata kunci pendek di Google. Mereka langsung bertanya kepada asisten AI: <em>"Rekomendasikan jasa pembuatan website terpercaya"</em>, <em>"Siapa supplier kain terbaik di Indonesia?"</em>, atau <em>"Klinik gigi terbaik terdekat yang buka malam"</em>. Ketika AI menjawab pertanyaan tersebut, sistem hanya menyebut <strong>2 sampai 5 nama brand terbaik</strong>—bukan daftar 10 link biru.
</p>

<p>
Jika website Anda belum siap dibaca dan dipercaya oleh model bahasa besar (LLM), maka bisnis Anda berisiko kehilangan calon pembeli bernilai tinggi. Bersama <strong>Azolatekno</strong>, kami membantu bisnis Anda mengamankan posisi sebagai sumber rujukan utama di era pencarian AI.
</p>

<h2>Mengapa Bisnis Anda Membutuhkan Jasa GEO di Era Pencarian AI?</h2>
<p>
Sebagian besar kompetitor Anda masih terpaku pada teknik SEO lama (sekadar mengejar kepadatan kata kunci dan backlink massal). Padahal, mesin AI bekerja dengan cara berbeda: AI melakukan sintesis fakta, memverifikasi kredibilitas entitas bisnis (<em>Entity Authority</em>), dan membaca struktur data website secara langsung.
</p>
<ul>
    <li><strong>Menangkap Pembeli dengan Niat Beli Tinggi:</strong> Pengguna ChatGPT dan Perplexity umumnya sudah siap mencari solusi atau vendor, sehingga tingkat konversinya jauh lebih tinggi.</li>
    <li><strong>Kredibilitas Instan:</strong> Ketika nama bisnis Anda direkomendasikan langsung oleh AI, calon klien langsung menaruh kepercayaan sebelum membuka website Anda.</li>
    <li><strong>Keunggulan Penggerak Pertama (First-Mover Advantage):</strong> Persaingan optimasi GEO di Indonesia masih terbuka lebar. Mengoptimasi sekarang membuat brand Anda tertanam lebih dulu di memori pencarian AI.</li>
</ul>

<h2>Perbedaan SEO Tradisional, AIO, dan GEO</h2>
<p>
Banyak pemilik bisnis masih tertukar antara SEO, <a href="/jasa-aio-artificial-intelligence-optimization">Jasa AIO (Artificial Intelligence Optimization)</a>, dan Jasa GEO. Ketiganya saling melengkapi, namun memiliki target platform yang berbeda:
</p>

<div class="my-6 overflow-x-auto">
    <table class="w-full text-left text-sm border-collapse border border-ink-200">
        <thead>
            <tr class="bg-ink-100 text-ink-900 font-bold">
                <th class="p-3 border border-ink-200">Aspek</th>
                <th class="p-3 border border-ink-200">SEO Tradisional</th>
                <th class="p-3 border border-ink-200">AIO (AI Optimization)</th>
                <th class="p-3 border border-ink-200 text-brand-700">GEO (Generative Engine Optimization)</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-ink-100">
            <tr>
                <td class="p-3 font-semibold border border-ink-200">Target Utama</td>
                <td class="p-3 border border-ink-200">Ranking halaman 1 Google (link biru)</td>
                <td class="p-3 border border-ink-200">Kotak ringkasan Google AI Overviews</td>
                <td class="p-3 border border-ink-200 font-medium text-brand-700">Rekomendasi &amp; sitasi di ChatGPT, Perplexity, Gemini, Claude</td>
            </tr>
            <tr>
                <td class="p-3 font-semibold border border-ink-200">Fokus Optimasi</td>
                <td class="p-3 border border-ink-200">Keyword &amp; backlink</td>
                <td class="p-3 border border-ink-200">Answer snippets &amp; E-E-A-T Google</td>
                <td class="p-3 border border-ink-200 font-medium text-brand-700">Entity Authority, llms.txt, Semantic Schema &amp; Konsensus Web</td>
            </tr>
            <tr>
                <td class="p-3 font-semibold border border-ink-200">Format Output</td>
                <td class="p-3 border border-ink-200">Daftar URL pencarian</td>
                <td class="p-3 border border-ink-200">Ringkasan di atas hasil Google</td>
                <td class="p-3 border border-ink-200 font-medium text-brand-700">Jawaban percakapan &amp; rekomendasi vendor spesifik</td>
            </tr>
        </tbody>
    </table>
</div>

<h2>5 Pilar Strategi Jasa GEO Azolatekno</h2>
<p>
Kami tidak menggunakan trik instan yang berisiko. Metode GEO Azolatekno dibangun di atas fondasi teknis yang ramah terhadap crawler AI (seperti <code>GPTBot</code>, <code>OAI-SearchBot</code>, <code>PerplexityBot</code>, <code>ClaudeBot</code>, dan <code>Google-Extended</code>):
</p>

<ol>
    <li>
        <strong>Implementasi Standar File <code>llms.txt</code> &amp; <code>llms-full.txt</code>:</strong><br>
        Kami menyusun panduan terstruktur khusus mesin AI di root domain Anda agar model LLM memahami profil perusahaan, daftar layanan, rentang harga, keunggulan, hingga kontak WhatsApp secara akurat dalam sekali baca. Anda juga bisa menguji kesiapan situs Anda lewat <a href="/tools/llms-txt-generator-validator">Validator llms.txt Gratis</a> kami.
    </li>
    <li>
        <strong>Arsitektur Semantic JSON-LD &amp; Knowledge Graph:</strong><br>
        Menanamkan data terstruktur lengkap (<code>Organization</code>, <code>LocalBusiness</code>, <code>Service</code>, <code>Product</code>, <code>FAQPage</code>, dan <code>sameAs</code>) yang menghubungkan website dengan Google Maps, profil media sosial, dan direktori resmi agar AI mengenali bisnis Anda sebagai entitas terverifikasi.
    </li>
    <li>
        <strong>Restrukturisasi Konten Berbasis Information Gain &amp; Answer-First:</strong><br>
        AI mengabaikan artikel bertele-tele tanpa fakta baru. Kami menyusun ulang halaman layanan dan artikel Anda dengan definisi tegas, tabel spesifikasi, studi kasus nyata, dan jawaban langsung yang mudah diekstrak menjadi sitasi AI.
    </li>
    <li>
        <strong>Digital PR &amp; Sitasi Entitas Multi-Platform:</strong><br>
        Model AI menilai kepercayaan suatu brand dari konsistensi penyebutan nama bisnis di berbagai sumber pihak ketiga (media berita, portal industri, Google Business Profile, dan portofolio publik).
    </li>
    <li>
        <strong>Audit Akses Crawler AI &amp; Pengujian Prompt Berkala:</strong><br>
        Memastikan <code>robots.txt</code>, Cloudflare, dan firewall server Anda tidak memblokir bot AI resmi, lalu menguji berbagai variasi prompt calon klien di ChatGPT, Perplexity, dan Gemini untuk memantau perkembangan rekomendasi brand Anda.
    </li>
</ol>

<h2>Bukti Nyata: Klien Azolatekno Masuk Rekomendasi ChatGPT</h2>
<div class="my-6 rounded-2xl border border-brand-200 bg-brand-50/50 p-6">
    <h3 class="text-xl font-bold text-brand-900 mb-3">Studi Kasus: Altratex Group (Industri Tekstil)</h3>
    <p class="text-sm text-brand-800 leading-relaxed">
        Setelah ditangani melalui kombinasi optimasi web, struktur data, dan <a href="/layanan/jasa-seo-google-ai" class="font-semibold underline">Jasa SEO Google &amp; AI Azolatekno</a>, website perusahaan tekstil <strong>Altratex Group</strong> tidak hanya mendominasi peringkat 1 Google dan menghasilkan puluhan order harian via WhatsApp tanpa iklan, tetapi juga <strong>resmi masuk dalam rekomendasi supplier kain terbaik di ChatGPT dan asisten AI lainnya</strong>.
    </p>
</div>

<h2>Paket &amp; Cakupan Layanan Jasa GEO</h2>
<p>
Apakah Anda baru ingin merapikan fondasi teknis website atau ingin kampanye menyeluruh untuk mendominasi pencarian Google dan AI sekaligus? Kami menyediakan opsi fleksibel:
</p>
<ul>
    <li><strong>Paket Setup Teknis GEO (One-Time):</strong> Audit <a href="/tools/ai-readiness-audit">AI Readiness</a> menyeluruh, perbaikan akses crawler AI di <code>robots.txt</code>, pembuatan <code>llms.txt</code> &amp; <code>llms-full.txt</code>, serta pemasangan Semantic Schema JSON-LD lengkap.</li>
    <li><strong>Paket GEO + Konten Otoritas:</strong> Setup teknis ditambah penulisan/restrukturisasi halaman layanan utama dan artikel pilar agar kaya <em>Information Gain</em> serta siap dikutip mesin AI.</li>
    <li><strong>Paket Bundling Website + SEO + AIO + GEO:</strong> Solusi lengkap bagi bisnis yang ingin membangun <a href="/layanan/jasa-pembuatan-website">website profesional</a> dari nol sekaligus langsung siap bersaing di Google Search, Google AI Overviews, ChatGPT, dan Perplexity.</li>
</ul>

<h2>Siapa yang Paling Cocok Menggunakan Jasa GEO?</h2>
<ul>
    <li><strong>Perusahaan B2B, Manufaktur &amp; Distributor:</strong> Supplier, pabrik, kontraktor, dan vendor pengadaan yang sering dicari oleh tim purchasing menggunakan AI.</li>
    <li><strong>Bisnis Jasa &amp; Konsultan Profesional:</strong> Klinik kesehatan/kecantikan, kantor hukum, konsultan pajak, arsitek, agensi digital, dan penyedia software SaaS.</li>
    <li><strong>UMKM &amp; Bisnis Lokal Berorientasi Pertumbuhan:</strong> Rental mobil, properti, restoran, hotel, dan toko spesialis yang ingin direkomendasikan asisten AI kepada pelanggan baru.</li>
</ul>
HTML;

        DB::table('custom_content')
            ->where('slug_content', 'jasa-geo-generative-engine-optimization')
            ->update([
                'judul' => 'Jasa GEO (Generative Engine Optimization) AI - Azolatekno',
                'page_name' => 'Jasa GEO AI',
                'short_desc' => 'Jasa GEO (Generative Engine Optimization) Azolatekno bantu bisnis Anda direkomendasikan ChatGPT, Perplexity & Gemini AI. Konsultasi gratis sekarang!',
                'isi' => $geoIsi,
                'keyword' => 'jasa geo, jasa generative engine optimization, optimasi chatgpt, optimasi perplexity ai, optimasi gemini ai, jasa ai seo indonesia, azolatekno',
                'keyword_utama' => 'Jasa GEO',
                'keyword_sampingan' => 'Jasa Generative Engine Optimization Indonesia',
                'tampilkan_daftar_isi' => 1,
                'faq' => $geoFaq,
                'updated_at' => now(),
            ]);

        // Perbaiki juga FAQ keys & markdown typo di Jasa AIO + tambah internal link ke Jasa GEO
        $aioRow = DB::table('custom_content')
            ->where('slug_content', 'jasa-aio-artificial-intelligence-optimization')
            ->first();

        if ($aioRow) {
            $aioFaqFixed = json_encode([
                [
                    'pertanyaan' => 'Apa itu Jasa AIO (Artificial Intelligence Optimization)?',
                    'jawaban' => 'Jasa AIO adalah layanan optimasi website teknis dan konten untuk memenangkan posisi Google AI Overviews (SGE), Bing Copilot, dan fitur ringkasan cerdas mesin pencari, sehingga website Anda tampil di kotak jawaban teratas sebelum hasil organik konvensional.',
                ],
                [
                    'pertanyaan' => 'Mengapa Google AI Overviews sangat penting bagi bisnis?',
                    'jawaban' => 'Google AI Overviews menempati porsi paling atas di layar HP maupun laptop pengunjung. Website yang dipilih Google untuk ditampilkan di kartu AI Overviews menikmati tingkat kepercayaan tertinggi dan mendapatkan traffic berkualitas tinggi di tengah fenomena Zero-Click Search.',
                ],
                [
                    'pertanyaan' => 'Apa yang dimaksud dengan fenomena Zero-Click Search?',
                    'jawaban' => 'Zero-Click Search adalah kondisi di mana pengguna mendapatkan jawaban lengkap langsung di halaman utama Google tanpa harus mengklik link apa pun. Layanan AIO memastikan bisnis Anda tetap menjadi brand yang disebut dan di-link di dalam ringkasan tersebut.',
                ],
                [
                    'pertanyaan' => 'Bagaimana cara kerja optimasi AIO di Azolatekno?',
                    'jawaban' => 'Kami mengoptimasi Information Gain konten, format jawaban cepat (Answer Snippets), Core Web Vitals, implementasi schema structured data lengkap, serta pembersihan hambatan rendering bot Google AI.',
                ],
                [
                    'pertanyaan' => 'Apakah Jasa AIO menggantikan Jasa SEO biasa dan GEO?',
                    'jawaban' => 'AIO adalah evolusi lanjutan dari SEO untuk Google AI Overviews, sedangkan GEO (Generative Engine Optimization) berfokus agar brand Anda direkomendasikan di ChatGPT, Perplexity, dan Gemini. Keduanya saling melengkapi untuk mendominasi pencarian modern.',
                ],
            ], JSON_UNESCAPED_UNICODE);

            $aioIsi = (string) $aioRow->isi;
            $aioIsi = str_replace(
                ['(*Information Gain Score*)', '(*AI-Readiness Audit*)'],
                ['(<em>Information Gain Score</em>)', '(<em>AI-Readiness Audit</em>)'],
                $aioIsi
            );
            if (! str_contains($aioIsi, 'jasa-geo-generative-engine-optimization')) {
                $aioIsi .= "\n<p>Ingin bisnis Anda juga direkomendasikan langsung oleh ChatGPT, Perplexity, dan Gemini? Pelajari layanan pelengkap kami di halaman <a href=\"/jasa-geo-generative-engine-optimization\">Jasa GEO (Generative Engine Optimization)</a>.</p>";
            }

            DB::table('custom_content')
                ->where('slug_content', 'jasa-aio-artificial-intelligence-optimization')
                ->update([
                    'isi' => $aioIsi,
                    'faq' => $aioFaqFixed,
                    'updated_at' => now(),
                ]);
        }

        // Bersihkan cache halaman terkait
        foreach ([
            'jasa-geo-generative-engine-optimization',
            'jasa-aio-artificial-intelligence-optimization',
        ] as $slug) {
            Cache::forget("konten2_{$slug}");
            Cache::forget("meta_{$slug}");
            \App\Http\Middleware\CacheResponse::forgetPath('/' . $slug);
        }
        \App\Http\Middleware\CacheResponse::forgetPath('/');
    }

    public function down(): void
    {
        // Tidak perlu rollback isi artikel SEO
    }
};
