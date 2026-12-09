@extends('layouts.app')

@php
    $toolSlug = 'ai-readiness-audit';
    $toolName = 'AI Readiness Audit';
    $faqs = [
        ['q' => 'Apa yang diperiksa oleh AI Readiness Audit?', 'a' => 'Lima hal: akses crawler AI di robots.txt (25 poin), keberadaan llms.txt (15 poin), data terstruktur JSON-LD (25 poin), struktur konten seperti title, meta description, H1, dan heading pertanyaan (20 poin), serta sitemap XML (15 poin).'],
        ['q' => 'Apakah skor tinggi menjamin situs dikutip AI?', 'a' => 'Tidak. Skor hanya mengukur kesiapan teknis dan struktur. Kualitas isi, otoritas domain, dan relevansi topik tetap menentukan apakah situs dikutip.'],
        ['q' => 'Kenapa llms.txt hanya bernilai 15 poin?', 'a' => 'llms.txt masih berupa usulan standar dan belum dibaca semua AI. File ini membantu, tetapi crawler yang diizinkan dan konten yang terstruktur jauh lebih menentukan.'],
        ['q' => 'Apakah halaman selain beranda ikut diperiksa?', 'a' => 'Tidak. Audit membaca halaman utama, robots.txt, llms.txt, dan sitemap saja supaya cepat dan ringan. Untuk audit seluruh situs, gunakan layanan SEO profesional.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'AI Readiness Audit',
    'heroSubtitle' => 'Satu URL, satu laporan: akses crawler AI, llms.txt, data terstruktur, struktur konten, dan sitemap.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-3xl p-8 sm:p-10">
        <h2 class="text-xl">Masukkan URL Situs</h2>
        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            <input type="text" id="ar-url" class="field-input flex-1" placeholder="cth: azolatekno.com">
            <button id="ar-submit" type="button" class="btn-primary whitespace-nowrap">Audit Sekarang</button>
        </div>
        <p class="mt-3 text-xs text-ink-400">Proses 10 sampai 30 detik karena beberapa file situs dibaca satu per satu.</p>

        <div id="ar-loading" class="mt-8 hidden text-center text-sm text-ink-500">
            <svg class="mx-auto h-6 w-6 animate-spin text-brand-600" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2.5" opacity="0.25"/><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
            <p class="mt-2">Memeriksa halaman utama, robots.txt, llms.txt, dan sitemap...</p>
        </div>
        <div id="ar-error" class="mt-6 hidden rounded-xl bg-red-50 p-4 text-sm text-red-700"></div>

        <div id="ar-result" class="mt-8 hidden">
            <div id="ar-noindex" class="mb-6 hidden rounded-xl bg-red-50 p-4 text-sm text-red-700">Halaman utama memakai meta robots noindex, jadi mesin pencari dan AI diminta tidak mengindeksnya.</div>
            <div class="flex flex-col items-center text-center">
                <p id="ar-score" class="text-5xl font-semibold">0</p>
                <p id="ar-label" class="mt-1 text-sm text-ink-500"></p>
                <p id="ar-origin" class="mt-1 text-xs text-ink-400"></p>
            </div>
            <ul id="ar-items" class="mt-8 space-y-4"></ul>
        </div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Apa itu kesiapan AI untuk sebuah website?</h2>
        <p>Kesiapan AI adalah seberapa mudah asisten AI dan mesin pencari menemukan, membaca, dan memahami isi website Anda. Situs yang siap memiliki crawler yang diizinkan, data terstruktur, konten dengan heading jelas, dan sitemap yang rapi.</p>

        <h3>Setelah mendapat skor, apa langkah berikutnya?</h3>
        <ul>
            <li>Perbaiki item merah lebih dulu, terutama akses crawler dan sitemap</li>
            <li>Tambahkan JSON-LD lewat <a href="{{ url('/tools/generator-json-ld-schema-markup') }}">JSON-LD Schema Markup Generator</a></li>
            <li>Buat llms.txt lewat <a href="{{ url('/tools/llms-txt-generator-validator') }}">Generator llms.txt</a></li>
            <li>Lihat detail aturan bot di <a href="{{ url('/tools/cek-akses-crawler-ai') }}">Cek Akses Crawler AI</a></li>
        </ul>

        <h3>Butuh bantuan memperbaikinya?</h3>
        <p>Tim <a href="{{ url('/layanan/jasa-seo-google-ai') }}">Jasa SEO Google &amp; AI Azolatekno</a> membantu menaikkan skor ini sekaligus peringkat di pencarian.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
@include('tools.partials.api-fetch-script')
<script>
(function () {
    const urlEl = document.getElementById('ar-url');
    const submitBtn = document.getElementById('ar-submit');
    const loadingEl = document.getElementById('ar-loading');
    const errorEl = document.getElementById('ar-error');
    const resultEl = document.getElementById('ar-result');

    const ICON = {
        ok: '<span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-700">&#10003;</span>',
        warn: '<span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-amber-100 text-amber-700">!</span>',
        fail: '<span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-700">&#10007;</span>',
    };

    function scoreColor(s) {
        if (s >= 80) return 'text-emerald-600';
        if (s >= 55) return 'text-brand-700';
        if (s >= 30) return 'text-amber-600';
        return 'text-red-600';
    }

    async function run() {
        const url = urlEl.value.trim();
        if (!url) { urlEl.focus(); return; }

        errorEl.classList.add('hidden');
        resultEl.classList.add('hidden');
        loadingEl.classList.remove('hidden');
        submitBtn.disabled = true;

        try {
            const data = await azTool_postJson('{{ route('tools.api.ai-readiness') }}', { url: url });

            const scoreEl = document.getElementById('ar-score');
            scoreEl.textContent = data.score;
            scoreEl.className = 'text-5xl font-semibold ' + scoreColor(data.score);
            document.getElementById('ar-label').textContent = data.label;
            document.getElementById('ar-origin').textContent = data.origin;
            document.getElementById('ar-noindex').classList.toggle('hidden', !data.noindex);

            document.getElementById('ar-items').innerHTML = data.items.map(function (it) {
                return '<li class="flex gap-3">' + ICON[it.status] +
                    '<div class="min-w-0 flex-1"><div class="flex items-center justify-between gap-3"><p class="text-sm font-medium text-ink-900">' + azTool_escapeHtml(it.label) + '</p><p class="shrink-0 text-xs text-ink-400">' + it.points + '/' + it.max + '</p></div>' +
                    '<p class="mt-0.5 break-words text-sm text-ink-500">' + azTool_escapeHtml(it.detail) + '</p></div></li>';
            }).join('');
            resultEl.classList.remove('hidden');
        } catch (e) {
            errorEl.textContent = e.message;
            errorEl.classList.remove('hidden');
        } finally {
            loadingEl.classList.add('hidden');
            submitBtn.disabled = false;
        }
    }

    submitBtn.addEventListener('click', run);
    urlEl.addEventListener('keydown', function (e) { if (e.key === 'Enter') run(); });
})();
</script>
@endpush
