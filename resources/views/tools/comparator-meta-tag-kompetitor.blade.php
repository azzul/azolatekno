@extends('layouts.app')

@php
    $toolSlug = 'comparator-meta-tag-kompetitor';
    $toolName = 'Comparator Meta Tag & Heading Kompetitor';
    $faqs = [
        ['q' => 'Berapa banyak website yang bisa dibandingkan sekaligus?', 'a' => 'Maksimal 3 URL dalam satu kali proses, cukup untuk membandingkan website Anda dengan 2 kompetitor utama sekaligus.'],
        ['q' => 'Data apa saja yang dibandingkan?', 'a' => 'Title tag, meta description beserta panjang karakternya, jumlah H1/H2/H3, estimasi jumlah kata pada konten, dan jumlah schema markup (JSON-LD) yang terpasang.'],
        ['q' => 'Apakah tool ini menyimpan URL yang saya masukkan?', 'a' => 'Hasil analisis disimpan sementara di cache server selama beberapa jam untuk mempercepat pengecekan berulang pada URL yang sama, lalu otomatis kedaluwarsa.'],
        ['q' => 'Kenapa ada URL yang gagal dianalisis?', 'a' => 'Biasanya karena website tersebut memblokir bot, membutuhkan login, atau sedang tidak bisa diakses saat proses pengecekan berjalan.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Comparator Meta Tag & Heading Kompetitor',
    'heroSubtitle' => 'Bandingkan title, meta description, dan struktur heading hingga 3 website sekaligus untuk riset kompetitor SEO.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-4xl p-8 sm:p-10">
        <h2 class="text-xl">Masukkan hingga 3 URL</h2>
        <div class="mt-6 space-y-3">
            <input type="text" class="field-input cm-url" placeholder="URL 1 (cth: azolatekno.com)">
            <input type="text" class="field-input cm-url" placeholder="URL 2 (opsional)">
            <input type="text" class="field-input cm-url" placeholder="URL 3 (opsional)">
        </div>
        <button id="cm-submit" type="button" class="btn-primary mt-5">Bandingkan Sekarang</button>

        <div id="cm-loading" class="mt-8 hidden text-center text-sm text-ink-500">
            <svg class="mx-auto h-6 w-6 animate-spin text-brand-600" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2.5" opacity="0.25"/><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
            <p class="mt-2">Sedang mengambil data dari setiap URL...</p>
        </div>

        <div id="cm-error" class="mt-6 hidden rounded-xl bg-red-50 p-4 text-sm text-red-700"></div>

        <div id="cm-result" class="mt-8 hidden overflow-x-auto"></div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Kenapa Riset Meta Tag Kompetitor Penting?</h2>
        <p>Membandingkan title, meta description, dan struktur heading kompetitor membantu Anda menemukan celah kata kunci yang belum dioptimalkan, sekaligus memastikan halaman Anda tidak "kalah lengkap" secara struktur konten.</p>

        <h3>Hal yang Perlu Diperhatikan</h3>
        <ul>
            <li>Title idealnya 50-60 karakter agar tidak terpotong di hasil pencarian</li>
            <li>Meta description idealnya 120-160 karakter</li>
            <li>Setiap halaman sebaiknya hanya punya satu H1 yang jelas mewakili topik utama</li>
            <li>Semakin lengkap schema markup, semakin besar peluang tampil sebagai rich snippet</li>
        </ul>

        <h3>Butuh Strategi SEO yang Lebih Terarah?</h3>
        <p>Riset kompetitor hanyalah langkah awal. Tim <a href="{{ url('/layanan/jasa-seo-google-ai') }}">Jasa SEO Google &amp; AI Azolatekno</a> membantu menyusun strategi konten dan struktur halaman yang benar-benar bersaing di hasil pencarian.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
@include('tools.partials.api-fetch-script')
<script>
(function () {
    const urlEls = Array.from(document.querySelectorAll('.cm-url'));
    const submitBtn = document.getElementById('cm-submit');
    const loadingEl = document.getElementById('cm-loading');
    const errorEl = document.getElementById('cm-error');
    const resultEl = document.getElementById('cm-result');

    const ROWS = [
        { key: 'title', label: 'Title Tag' },
        { key: 'title_length', label: 'Panjang Title' },
        { key: 'description', label: 'Meta Description' },
        { key: 'description_length', label: 'Panjang Description' },
        { key: 'h1_count', label: 'Jumlah H1' },
        { key: 'h2_count', label: 'Jumlah H2' },
        { key: 'h3_count', label: 'Jumlah H3' },
        { key: 'word_count', label: 'Estimasi Jumlah Kata' },
        { key: 'schema_count', label: 'Jumlah Schema (JSON-LD)' },
    ];

    async function runCompare() {
        const urls = urlEls.map(function (el) { return el.value.trim(); }).filter(Boolean);
        if (!urls.length) { urlEls[0].focus(); return; }

        errorEl.classList.add('hidden');
        resultEl.classList.add('hidden');
        resultEl.innerHTML = '';
        loadingEl.classList.remove('hidden');
        submitBtn.disabled = true;
        submitBtn.textContent = 'Membandingkan...';

        try {
            const data = await azTool_postJson('{{ route('tools.api.compare-meta') }}', { urls: urls });
            const results = data.results;

            let html = '<table class="w-full min-w-[600px] text-left text-sm"><thead><tr class="border-b border-ink-100">';
            html += '<th class="py-2 pr-4 text-ink-500">Data</th>';
            results.forEach(function (r) {
                html += '<th class="py-2 pr-4 text-ink-900">' + azTool_escapeHtml(r.url) + '</th>';
            });
            html += '</tr></thead><tbody class="divide-y divide-ink-100">';

            ROWS.forEach(function (row) {
                html += '<tr><td class="py-2 pr-4 font-medium text-ink-700 align-top">' + row.label + '</td>';
                results.forEach(function (r) {
                    if (!r.ok) {
                        html += '<td class="py-2 pr-4 text-red-500 align-top">-</td>';
                        return;
                    }
                    let val = r[row.key];
                    if (val === null || val === undefined || val === '') val = '<span class="text-ink-400">(kosong)</span>';
                    else val = azTool_escapeHtml(val);
                    html += '<td class="py-2 pr-4 align-top text-ink-600">' + val + '</td>';
                });
                html += '</tr>';
            });
            html += '</tbody></table>';

            const errors = results.filter(function (r) { return !r.ok; });
            if (errors.length) {
                html += '<div class="mt-4 space-y-1 text-xs text-red-600">';
                errors.forEach(function (r) {
                    html += '<p>' + azTool_escapeHtml(r.url) + ': ' + azTool_escapeHtml(r.error) + '</p>';
                });
                html += '</div>';
            }

            resultEl.innerHTML = html;
            resultEl.classList.remove('hidden');
        } catch (e) {
            errorEl.textContent = e.message;
            errorEl.classList.remove('hidden');
        } finally {
            loadingEl.classList.add('hidden');
            submitBtn.disabled = false;
            submitBtn.textContent = 'Bandingkan Sekarang';
        }
    }

    submitBtn.addEventListener('click', runCompare);
})();
</script>
@endpush
