@extends('layouts.app')

@php
    $toolSlug = 'cek-meta-title-description-seo';
    $toolName = 'SEO Meta Tag Checker & Generator';
    $faqs = [
        ['q' => 'Berapa panjang meta title yang ideal untuk SEO?', 'a' => 'Meta title ideal berkisar 50-60 karakter. Jika lebih dari itu, Google biasanya memotong tampilan title di hasil pencarian dengan tanda "...".'],
        ['q' => 'Berapa panjang meta description yang ideal?', 'a' => 'Meta description ideal berkisar 140-160 karakter. Panjang ini cukup untuk menjelaskan isi halaman tanpa terpotong di hasil pencarian Google.'],
        ['q' => 'Apakah keyword wajib ada di title dan description?', 'a' => 'Sangat disarankan. Menyertakan kata kunci utama di title dan description membantu Google memahami relevansi halaman, dan membuat listing Anda lebih menarik diklik karena kata kunci pencarian pengguna biasanya ditebalkan otomatis oleh Google.'],
        ['q' => 'Apakah tool ini menyimpan data yang saya masukkan?', 'a' => 'Tidak. Semua perhitungan dan preview berjalan langsung di browser Anda (client-side), tidak ada data yang dikirim atau disimpan ke server Azolatekno.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'SEO Meta Tag Checker & Generator',
    'heroSubtitle' => 'Cek panjang karakter title & meta description, lalu lihat langsung preview tampilannya di hasil pencarian Google.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-2xl p-8 sm:p-10">
        <h2 class="text-xl">Cek Meta Title &amp; Description</h2>

        <div class="mt-6 space-y-5">
            <div>
                <label class="field-label">Meta Title</label>
                <input type="text" id="mt-title" class="field-input" placeholder="cth: Jasa Pembuatan Website Profesional | AzolaTekno" maxlength="120">
                <p class="mt-1 text-xs" id="mt-title-count">0 karakter</p>
            </div>

            <div>
                <label class="field-label">Meta Description</label>
                <textarea id="mt-desc" rows="3" class="field-input" placeholder="cth: Jasa pembuatan website profesional, cepat, dan SEO friendly dari AzolaTekno. Konsultasi gratis sekarang." maxlength="300"></textarea>
                <p class="mt-1 text-xs" id="mt-desc-count">0 karakter</p>
            </div>

            <div>
                <label class="field-label">Kata Kunci Utama (opsional)</label>
                <input type="text" id="mt-keyword" class="field-input" placeholder="cth: jasa pembuatan website">
            </div>

            <div>
                <label class="field-label">URL Halaman (untuk preview)</label>
                <input type="text" id="mt-url" class="field-input" placeholder="https://azolatekno.com/layanan/jasa-pembuatan-website">
            </div>
        </div>

        <div class="mt-8 border-t border-ink-100 pt-6">
            <h3 class="text-sm font-semibold text-ink-900">Preview Hasil Pencarian Google</h3>
            <div class="mt-4 rounded-2xl border border-ink-100 bg-white p-5" style="font-family: Arial, sans-serif;">
                <p id="serp-url" class="truncate text-sm text-ink-500">https://azolatekno.com/</p>
                <p id="serp-title" class="mt-1 truncate text-lg text-[#1a0dab]">Judul halaman Anda akan tampil di sini</p>
                <p id="serp-desc" class="mt-1 text-sm text-ink-600">Deskripsi halaman Anda akan tampil di sini setelah diisi.</p>
            </div>

            <button type="button" id="mt-copy" class="btn-outline mt-5 text-sm">Salin Kode HTML Meta Tag</button>
        </div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Apa itu SEO Meta Tag Checker?</h2>
        <p>SEO Meta Tag Checker adalah alat untuk mengecek apakah <strong>meta title</strong> dan <strong>meta description</strong> sebuah halaman sudah memiliki panjang karakter yang ideal, sekaligus menampilkan simulasi tampilannya di hasil pencarian Google sebelum halaman tersebut dipublikasikan.</p>
        <p>Meta title dan meta description adalah dua elemen pertama yang dilihat calon pengunjung di hasil pencarian. Title dan description yang terlalu panjang akan terpotong, sementara yang terlalu pendek kurang informatif &mdash; keduanya bisa menurunkan rasio klik (CTR) meskipun ranking halaman sudah bagus.</p>

        <h3>Cara Menggunakan Tool Ini</h3>
        <ul>
            <li>Masukkan meta title yang ingin dicek pada kolom pertama</li>
            <li>Masukkan meta description pada kolom kedua</li>
            <li>Isi kata kunci utama untuk melihat apakah kata kunci sudah tercakup di title/description</li>
            <li>Lihat preview otomatis di bagian "Preview Hasil Pencarian Google"</li>
            <li>Salin kode HTML meta tag yang sudah siap ditempel ke bagian <code>&lt;head&gt;</code> website Anda</li>
        </ul>

        <h3>Kenapa Panjang Meta Tag Penting untuk SEO?</h3>
        <p>Google menampilkan title dan description dengan batas lebar tertentu, bukan sekadar jumlah karakter. Namun sebagai patokan praktis, title 50-60 karakter dan description 140-160 karakter umumnya aman tidak terpotong di sebagian besar perangkat, termasuk mobile yang menjadi mayoritas trafik pencarian jasa lokal.</p>

        <h3>Butuh Optimasi SEO Menyeluruh, Bukan Hanya Meta Tag?</h3>
        <p>Meta tag hanya salah satu dari puluhan faktor SEO on-page. Jika Anda butuh strategi SEO menyeluruh &mdash; riset kata kunci, struktur konten, hingga optimasi untuk AI Overview &mdash; tim <a href="{{ url('/layanan/jasa-seo-google-ai') }}">Jasa SEO Google &amp; AI Azolatekno</a> siap membantu.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
@include('tools.partials.copy-script')
<script>
(function () {
    const titleEl = document.getElementById('mt-title');
    const descEl = document.getElementById('mt-desc');
    const keywordEl = document.getElementById('mt-keyword');
    const urlEl = document.getElementById('mt-url');
    const titleCount = document.getElementById('mt-title-count');
    const descCount = document.getElementById('mt-desc-count');
    const serpUrl = document.getElementById('serp-url');
    const serpTitle = document.getElementById('serp-title');
    const serpDesc = document.getElementById('serp-desc');
    const copyBtn = document.getElementById('mt-copy');

    function statusClass(len, min, max) {
        if (len === 0) return 'text-ink-400';
        if (len < min || len > max) return 'text-red-600';
        return 'text-green-600';
    }

    function render() {
        const title = titleEl.value.trim();
        const desc = descEl.value.trim();
        const url = urlEl.value.trim() || 'https://azolatekno.com/';

        titleCount.textContent = title.length + ' karakter (ideal 50-60)';
        titleCount.className = 'mt-1 text-xs ' + statusClass(title.length, 50, 60);

        descCount.textContent = desc.length + ' karakter (ideal 140-160)';
        descCount.className = 'mt-1 text-xs ' + statusClass(desc.length, 140, 160);

        serpUrl.textContent = url;
        serpTitle.textContent = title || 'Judul halaman Anda akan tampil di sini';
        serpDesc.textContent = desc || 'Deskripsi halaman Anda akan tampil di sini setelah diisi.';
    }

    [titleEl, descEl, urlEl, keywordEl].forEach(el => el.addEventListener('input', render));
    render();

    copyBtn.addEventListener('click', function () {
        const html = '<title>' + titleEl.value.trim() + '</title>\n<meta name="description" content="' + descEl.value.trim().replace(/"/g, '&quot;') + '">';
        azCopyText(html, copyBtn);
    });
})();
</script>
@endpush
