<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $geoFaq = json_encode([
            [
                'question' => 'Apa itu Jasa GEO (Generative Engine Optimization)?',
                'answer' => 'Jasa GEO adalah layanan optimasi digital untuk memastikan brand, website, dan produk bisnis Anda direkomendasikan dan dikutip sebagai jawaban utama oleh mesin pencari kecerdasan buatan (AI) seperti ChatGPT, Perplexity AI, Google Gemini, dan Claude.'
            ],
            [
                'question' => 'Apa bedanya GEO dengan SEO tradisional?',
                'answer' => 'SEO tradisional berfokus pada peringkat halaman di daftar link biru Google Search. Sedangkan GEO berfokus pada bagaimana model AI memahami entitas brand Anda, sehingga saat pengguna menanyakan rekomendasi atau solusi ke chatbot AI, nama bisnis Anda yang disebut dan ditautkan sebagai rujukan terpercaya.'
            ],
            [
                'question' => 'Mengapa bisnis saya perlu optimasi GEO saat ini?',
                'answer' => 'Perilaku konsumen telah bergeser ke pencarian berbasis AI. Calon klien kelas menengah ke atas dan B2B kini lebih sering bertanya langsung ke ChatGPT atau Perplexity untuk rekomendasi vendor daripada browsing manual di puluhan website.'
            ],
            [
                'question' => 'Bagaimana cara Azolatekno mengoptimasi website untuk GEO?',
                'answer' => 'Kami menggunakan pendekatan multidimensi: pembuatan file llms.txt, perbaikan struktur data semantik JSON-LD, penguatan sitasi entitas brand di database digital terverifikasi, serta pembuatan konten berbasis consensus & factual authority.'
            ],
            [
                'question' => 'Berapa lama hasil optimasi GEO mulai terlihat di ChatGPT atau Perplexity?',
                'answer' => 'Pada AI search engine real-time seperti Perplexity AI dan Google Gemini, hasil optimasi sitasi dapat mulai terdeteksi dalam 2-4 minggu. Untuk model LLM yang berbasis siklus training periodik, optimasi berkelanjutan memastikan brand Anda masuk ke memori pengetahuan AI berikutnya.'
            ]
        ]);

        $geoIsi = <<<'HTML'
<p class="lead text-lg font-medium text-ink-800 leading-relaxed">
Perilaku pencarian informasi di internet telah berubah secara radikal. Calon pelanggan Anda tidak lagi hanya mengetik kata kunci singkat di mesin pencari konvensional, melainkan langsung bertanya pada kecerdasan buatan: <em>"Rekomendasikan vendor website terpercaya di Solo"</em>, <em>"Apa software POS terbaik untuk resto?"</em>, atau <em>"Siapa penyedia jasa digital marketing paling kredibel?"</em>.
</p>

<h2>Mengapa Bisnis Anda Wajib Muncul di Rekomendasi Mesin Pencari AI?</h2>
<p>
Ketika pengguna menanyakan rekomendasi solusi ke <strong>ChatGPT, Perplexity AI, Google Gemini, atau Claude</strong>, sistem AI tidak menampilkan ribuan link biru, melainkan hanya merangkum <strong>2 hingga 3 nama bisnis terbaik</strong> yang memiliki otoritas data paling kuat di internet.
</p>
<p>
Jika brand dan website Anda belum dioptimasi untuk mesin generatif (Generative Engine), maka bisnis Anda praktis tidak terlihat oleh jutaan calon pembeli modern yang menggunakan asisten AI setiap hari. Di sinilah <strong>Jasa GEO (Generative Engine Optimization) dari AzolaTekno</strong> hadir sebagai senjata rahasia bisnis Anda untuk memenangkan era digital masa depan.
</p>

<h2>Apa Itu GEO (Generative Engine Optimization)?</h2>
<p>
<strong>Generative Engine Optimization (GEO)</strong> adalah metodologi optimasi tingkat lanjut yang dirancang khusus untuk meningkatkan visibilitas, kutipan (citations), dan rekomendasi brand pada mesin pencari berbasis <em>Generative AI</em> dan <em>Large Language Models (LLM)</em>.
</p>
<p>
Berbeda dengan SEO konvensional yang menitikberatkan pada backlink volume dan pengulangan kata kunci, GEO berfokus pada:
</p>
<ul>
    <li><strong>Entity Authority:</strong> Memastikan algoritma AI mengenali bisnis Anda sebagai badan usaha nyata dengan reputasi terverifikasi.</li>
    <li><strong>Source Citation Readiness:</strong> Menyusun data layanan, harga, dan testimoni agar mudah dikutip (cited) oleh crawler AI seperti GPTBot, PerplexityBot, dan ClaudeBot.</li>
    <li><strong>Information Gain:</strong> Memberikan data unik, studi kasus konkret, dan fakta bisnis yang belum pernah ditulis oleh kompetitor Anda.</li>
</ul>

<h2>5 Pilar Strategi GEO Azolatekno untuk Bisnis Anda</h2>
<ol>
    <li>
        <strong>Implementasi Standar file llms.txt & llms-full.txt:</strong><br>
        Kami menyusun dan memasang file <code>llms.txt</code> standar internasional pada root website Anda. File ini berfungsi seperti sitemap khusus yang memandu crawler AI memahami katalog produk, keunggulan, dan kontak bisnis Anda secara instan tanpa halangan rendering JavaScript.
    </li>
    <li>
        <strong>Optimasi Semantic Schema JSON-LD & Knowledge Graph:</strong><br>
        Menanamkan schema markup komprehensif (Organization, ProfessionalService, Product, Review, FAQPage) yang terhubung dengan entitas lokal Google Maps dan profil media sosial terverifikasi.
    </li>
    <li>
        <strong>Content Consensus & Direct Answer Formatting:</strong><br>
        Menata ulang struktur konten halaman Anda dengan pola <em>Answer-First</em>, tabel spesifikasi transparan, dan data terukur yang disukai mesin AI saat memproses sintesis jawaban.
    </li>
    <li>
        <strong>Digital PR & Multi-Platform Authority Citation:</strong><br>
        Mendistribusikan sitasi brand dan profil bisnis Anda di media berita terpercaya, forum industri, dan direktori bisnis lokal yang menjadi sumber data pelatihan (*training dataset*) model AI.
    </li>
    <li>
        <strong>Monitoring & Audit Prompt Rekomendasi AI:</strong><br>
        Melakukan pengujian berkala terhadap berbagai skenario prompt pencarian di ChatGPT, Perplexity, dan Gemini untuk memantau seberapa sering brand Anda direkomendasikan kepada calon pembeli.
    </li>
</ol>

<h2>Keuntungan Menggunakan Jasa GEO Azolatekno</h2>
<div class="my-6 rounded-2xl border border-brand-200 bg-brand-50/50 p-6">
    <h3 class="text-xl font-bold text-brand-900 mb-3">Dominasi Sebelum Kompetitor Anda Menyadari Perubahan Ini</h3>
    <p class="text-sm text-brand-800 leading-relaxed">
        Sebagian besar kompetitor Anda saat ini masih terjebak pada teknik SEO lama. Dengan memulai optimasi GEO hari ini bersama AzolaTekno, brand Anda akan menjadi yang pertama tertanam kuat dalam memori rekomendasi AI, menghasilkan calon klien berkualitas tinggi dengan daya beli nyata.
    </p>
</div>

<h2>Siapa Saja yang Membutuhkan Layanan GEO?</h2>
<ul>
    <li><strong>Pelaku Bisnis Jasa & Konsultan:</strong> Pengacara, klinik dokter, konsultan pajak, arsitek, vendor IT, dan agensi.</li>
    <li><strong>Bisnis B2B & Manufaktur:</strong> Supplier, pabrik, kontraktor, dan distributor yang mencari klien bernilai tinggi.</li>
    <li><strong>UMKM & Bisnis Lokal:</strong> Toko, rental mobil, wedding organizer, dan cafe/restoran yang ingin direkomendasikan wisatawan dan ekspatriat via AI.</li>
</ul>
HTML;

        $aioFaq = json_encode([
            [
                'question' => 'Apa itu Jasa AIO (Artificial Intelligence Optimization)?',
                'answer' => 'Jasa AIO adalah layanan optimasi website teknis dan konten untuk memenangkan posisi Google AI Overviews (SGE), Bing Copilot, dan fitur ringkasan cerdas mesin pencari, sehingga website Anda tampil di kotak jawaban teratas sebelum hasil organik konvensional.'
            ],
            [
                'question' => 'Mengapa Google AI Overviews sangat penting bagi bisnis?',
                'answer' => 'Google AI Overviews menempati porsi paling atas di layar HP maupun laptop pengunjung. Website yang dipilih Google untuk ditampilkan di kartu AI Overviews menikmati tingkat kepercayaan tertinggi dan mendapatkan traffic berkualitas tinggi di tengah fenomena Zero-Click Search.'
            ],
            [
                'question' => 'Apa yang dimaksud dengan fenomena Zero-Click Search?',
                'answer' => 'Zero-Click Search adalah kondisi di mana pengguna mendapatkan jawaban lengkap langsung di halaman utama Google tanpa harus mengklik link apa pun. Layanan AIO memastikan bisnis Anda tetap menjadi brand yang disebut dan di-link di dalam ringkasan tersebut.'
            ],
            [
                'question' => 'Bagaimana cara kerja optimasi AIO di Azolatekno?',
                'answer' => 'Kami mengoptimasi Information Gain konten, format jawaban cepat (Answer Snippets), Core Web Vitals, implementasi schema structured data lengkap, serta pembersihan hambatan rendering bot Google AI.'
            ],
            [
                'question' => 'Apakah Jasa AIO menggantikan Jasa SEO biasa?',
                'answer' => 'AIO adalah evolusi lanjutan dari SEO. Fondasi teknis SEO tetap diperlukan, namun AIO melengkapinya dengan strategi khusus agar konten Anda dipahami dan disintesis oleh algoritma AI generasi terbaru Google.'
            ]
        ]);

        $aioIsi = <<<'HTML'
<p class="lead text-lg font-medium text-ink-800 leading-relaxed">
Google telah memasuki era baru dengan peluncuran <strong>Google AI Overviews (Search Generative Experience)</strong>. Kini, ketika seseorang mencari informasi atau penyedia jasa di Google, jawaban cerdas yang dirangkum langsung oleh kecerdasan buatan Google muncul di posisi paling atas—bahkan sebelum peringkat 1 organik tradisional.
</p>

<h2>Tantangan Era Zero-Click Search & Peluang Emas Google AI Overview</h2>
<p>
Lebih dari 60% pencarian saat ini berakhir tanpa klik (<em>Zero-Click Search</em>) karena pengguna langsung menemukan jawaban dari ringkasan AI Google. Website yang hanya mengandalkan teknik SEO konvensional mengalami penurunan traffic drastis karena link mereka tergeser ke bawah layar.
</p>
<p>
Namun, bagi bisnis yang tanggap, ini adalah <strong>peluang emas luar biasa</strong>. Website yang berhasil terpilih dan dikutip oleh Google AI Overviews mendapatkan eksposur prestisius, kredibilitas instan, dan rasio konversi klik yang jauh lebih tinggi. <strong>Jasa AIO (Artificial Intelligence Optimization) dari AzolaTekno</strong> dirancang khusus untuk membawa website Anda menembus kotak jawaban AI tersebut.
</p>

<h2>Apa Perbedaan SEO Konvensional vs AIO?</h2>
<div class="my-6 overflow-x-auto">
    <table class="w-full text-left text-sm border-collapse border border-ink-200">
        <thead>
            <tr class="bg-ink-100 text-ink-900 font-bold">
                <th class="p-3 border border-ink-200">Fokus Penilaian</th>
                <th class="p-3 border border-ink-200">SEO Konvensional</th>
                <th class="p-3 border border-ink-200 text-brand-700">AIO (Artificial Intelligence Optimization)</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-ink-100">
            <tr>
                <td class="p-3 font-semibold border border-ink-200">Posisi Target</td>
                <td class="p-3 border border-ink-200">Daftar Link Biru (Halaman 1 Google)</td>
                <td class="p-3 border border-ink-200 font-medium text-brand-700">Kotak Utama Google AI Overviews & Sumber Sintesis</td>
            </tr>
            <tr>
                <td class="p-3 font-semibold border border-ink-200">Struktur Konten</td>
                <td class="p-3 border border-ink-200">Kepadatan Kata Kunci & Panjang Artikel</td>
                <td class="p-3 border border-ink-200 font-medium text-brand-700">Information Gain, Jawaban Padat, Tabel & Format Konsensus</td>
            </tr>
            <tr>
                <td class="p-3 font-semibold border border-ink-200">Kriteria Algoritma</td>
                <td class="p-3 border border-ink-200">Backlink PageRank & Anchor Text</td>
                <td class="p-3 border border-ink-200 font-medium text-brand-700">E-E-A-T Mendalam, Semantic Entities & Kredibilitas Faktual</td>
            </tr>
        </tbody>
    </table>
</div>

<h2>Langkah Kerja Optimasi AIO Azolatekno</h2>
<ol>
    <li>
        <strong>Audit Information Gain Konten:</strong><br>
        Algoritma AI Google mengabaikan konten generik yang mendaur ulang isi website lain. Kami merestrukturisasi konten Anda dengan menambahkan data orisinal, sudut pandang profesional, dan studi kasus nyata yang memberikan nilai tambah (*Information Gain Score*) tinggi.
    </li>
    <li>
        <strong>Snippet-Ready Direct Answer Engineering:</strong><br>
        Kami menyusun heading H2 dan H3 dengan gaya tanya-jawab langsung (paragraf 40-50 kata, bullet points, dan matriks komparasi) yang secara teknis sangat disukai algoritma ekstraksi jawaban Google AI.
    </li>
    <li>
        <strong>Penguatan Sinyal E-E-A-T (Experience, Expertise, Authoritativeness, Trustworthiness):</strong><br>
        Menyematkan profil pakar penulis, transparansi rekam jejak, izin usaha, dan portofolio nyata agar Google memverifikasi kredibilitas bisnis Anda sebagai sumber jawaban yang aman dan akurat.
    </li>
    <li>
        <strong>Optimasi Kecepatan & Akses Crawler Google AI:</strong><br>
        Memastikan Core Web Vitals (LCP, INP, CLS) berada di zona hijau dan membersihkan script penghambat agar <code>Google-InspectionTool</code> dan crawler AI dapat membaca struktur halaman dalam hitungan milidetik.
    </li>
    <li>
        <strong>Continuous AIO Performance Tracking:</strong><br>
        Memantau kueri-kueri pencarian yang memicu Google AI Overviews untuk industri Anda dan menyempurnakan konten secara berkelanjutan.
    </li>
</ol>

<h2>Konsultasikan Kesiapan Website Anda Menghadapi AI Google</h2>
<p>
Jangan biarkan traffic dan penjualan bisnis Anda tergerus oleh perubahan algoritma AI. Hubungi tim ahli <strong>AzolaTekno</strong> hari ini untuk mendapatkan audit kesiapan AI (*AI-Readiness Audit*) gratis bagi website Anda.
</p>
HTML;

        // Upsert Jasa GEO
        DB::table('custom_content')->updateOrInsert(
            ['slug_content' => 'jasa-geo-generative-engine-optimization'],
            [
                'judul' => 'Jasa GEO (Generative Engine Optimization) – Optimasi Bisnis Direkomendasikan AI (ChatGPT, Perplexity & Gemini)',
                'page_name' => 'Jasa GEO AI',
                'short_desc' => 'Tingkatkan visibilitas bisnis Anda di mesin pencari AI. Jasa GEO Azolatekno membantu brand Anda direkomendasikan & dikutip oleh ChatGPT, Perplexity, Gemini, dan Claude.',
                'isi' => $geoIsi,
                'keyword' => 'jasa geo, generative engine optimization, optimasi chatgpt bisnis, rekomendasi bisnis di perplexity, optimasi gemini ai, jasa ai marketing indonesia, azolatekno geo',
                'keyword_utama' => 'Jasa GEO Generative Engine Optimization',
                'keyword_sampingan' => 'Jasa Optimasi ChatGPT dan Perplexity AI',
                'tampilkan_daftar_isi' => 1,
                'faq' => $geoFaq,
                'gallery' => json_encode([]),
                'kategori_konten' => 'Jasa AI & SEO Modern',
                'img_content' => 'jasa-geo-generative-engine-optimization.jpg',
                'img_medium' => 'jasa-geo-generative-engine-optimization.jpg',
                'img_small' => 'jasa-geo-generative-engine-optimization.jpg',
                'is_product' => 'Y',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Upsert Jasa AIO
        DB::table('custom_content')->updateOrInsert(
            ['slug_content' => 'jasa-aio-artificial-intelligence-optimization'],
            [
                'judul' => 'Jasa AIO (Artificial Intelligence Optimization) – Solusi Tembus Google AI Overview & Era Zero-Click Search',
                'page_name' => 'Jasa AIO Google',
                'short_desc' => 'Kuasai posisi teratas pencarian Google era baru. Jasa AIO Azolatekno mengoptimasi website Anda agar tampil dominan di Google AI Overviews & ringkasan pintar AI.',
                'isi' => $aioIsi,
                'keyword' => 'jasa aio, artificial intelligence optimization, optimasi google ai overviews, cara masuk ai overview google, solusi zero click search, seo ai 2026, azolatekno aio',
                'keyword_utama' => 'Jasa AIO Artificial Intelligence Optimization',
                'keyword_sampingan' => 'Jasa Optimasi Google AI Overviews Indonesia',
                'tampilkan_daftar_isi' => 1,
                'faq' => $aioFaq,
                'gallery' => json_encode([]),
                'kategori_konten' => 'Jasa AI & SEO Modern',
                'img_content' => 'jasa-aio-artificial-intelligence-optimization.jpg',
                'img_medium' => 'jasa-aio-artificial-intelligence-optimization.jpg',
                'img_small' => 'jasa-aio-artificial-intelligence-optimization.jpg',
                'is_product' => 'Y',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }

    public function down(): void
    {
        DB::table('custom_content')->whereIn('slug_content', [
            'jasa-geo-generative-engine-optimization',
            'jasa-aio-artificial-intelligence-optimization'
        ])->delete();
    }
};
