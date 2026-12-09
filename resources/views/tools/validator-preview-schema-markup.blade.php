@extends('layouts.app')

@php
    $toolSlug = 'validator-preview-schema-markup';
    $toolName = 'Validator & Preview Rich Snippet Schema Markup';
    $faqs = [
        ['q' => 'Apa itu schema markup atau JSON-LD?', 'a' => 'Schema markup adalah kode terstruktur yang membantu Google memahami konten halaman Anda secara lebih detail, sehingga berpotensi ditampilkan sebagai rich snippet (misalnya FAQ, rating bintang, atau harga) di hasil pencarian.'],
        ['q' => 'Apakah validasi ini sama dengan Google Rich Results Test?', 'a' => 'Prinsipnya serupa (mengecek struktur JSON dan field wajib per tipe schema), namun tool ini berjalan sepenuhnya di browser Anda untuk pengecekan cepat sebelum dipasang ke website.'],
        ['q' => 'Tipe schema apa saja yang didukung validasinya?', 'a' => 'FAQPage, Article, Product, LocalBusiness/Organization, dan BreadcrumbList — lima tipe yang paling umum dipakai di website bisnis dan blog.'],
        ['q' => 'Apakah kode saya dikirim ke server?', 'a' => 'Tidak. Seluruh proses parsing dan validasi JSON dilakukan langsung di browser Anda (client-side), tidak ada data yang dikirim ke server manapun.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Validator & Preview Rich Snippet Schema Markup',
    'heroSubtitle' => 'Tempel kode JSON-LD Anda, lihat validasi struktur dan simulasi tampilan rich snippet di hasil pencarian Google.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal grid gap-8 lg:grid-cols-2">
        <div class="card p-8">
            <h2 class="text-xl">Tempel Kode JSON-LD</h2>
            <textarea id="sv-input" rows="14" class="field-input mt-4 font-mono text-xs" placeholder='{"@context":"https://schema.org","@type":"FAQPage","mainEntity":[...]}'></textarea>
            <button id="sv-submit" type="button" class="btn-primary mt-4 w-full">Validasi & Preview</button>
        </div>

        <div>
            <div id="sv-error" class="hidden rounded-xl bg-red-50 p-4 text-sm text-red-700"></div>

            <div id="sv-checklist" class="card hidden p-6">
                <h3 class="text-sm font-semibold text-ink-900">Hasil Validasi</h3>
                <ul id="sv-checklist-items" class="mt-3 space-y-2 text-sm"></ul>
            </div>

            <div id="sv-preview-wrap" class="card mt-6 hidden p-6">
                <h3 class="text-sm font-semibold text-ink-900">Simulasi Tampilan di Google</h3>
                <div id="sv-preview" class="mt-4 rounded-xl border border-ink-100 bg-white p-4"></div>
            </div>
        </div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Kenapa Schema Markup Penting untuk SEO dan AIO?</h2>
        <p>Selain berpotensi menampilkan rich snippet di Google, schema markup yang terstruktur rapi juga memudahkan AI Overview, ChatGPT, dan Perplexity memahami dan mengutip konten Anda secara akurat.</p>

        <h3>Butuh Bantuan Memasang Schema Markup yang Tepat?</h3>
        <p>Tim <a href="{{ url('/layanan/jasa-seo-google-ai') }}">Jasa SEO Google &amp; AI Azolatekno</a> membantu merancang dan memasang structured data yang sesuai dengan jenis konten dan bisnis Anda. Butuh generate dari nol? Coba juga <a href="{{ url('/tools/generator-json-ld-schema-markup') }}">JSON-LD Schema Markup Generator</a>.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
@include('tools.partials.api-fetch-script')
<script>
(function () {
    const inputEl = document.getElementById('sv-input');
    const submitBtn = document.getElementById('sv-submit');
    const errorEl = document.getElementById('sv-error');
    const checklistWrap = document.getElementById('sv-checklist');
    const checklistItems = document.getElementById('sv-checklist-items');
    const previewWrap = document.getElementById('sv-preview-wrap');
    const previewEl = document.getElementById('sv-preview');

    function checkItem(label, ok) {
        return '<li class="flex items-start gap-2"><span class="mt-0.5">' + (ok ? '<span class="text-emerald-600">&#10003;</span>' : '<span class="text-red-500">&#10007;</span>') + '</span><span class="' + (ok ? 'text-ink-700' : 'text-red-600') + '">' + label + '</span></li>';
    }

    function validateSchema(obj) {
        const items = [];
        items.push(checkItem('Memiliki "@context": "https://schema.org"', typeof obj['@context'] === 'string' && obj['@context'].indexOf('schema.org') !== -1));

        const type = obj['@type'];
        items.push(checkItem('Memiliki "@type" yang jelas', !!type));

        if (type === 'FAQPage') {
            const entities = Array.isArray(obj.mainEntity) ? obj.mainEntity : [];
            items.push(checkItem('Memiliki minimal 1 mainEntity (pertanyaan)', entities.length > 0));
            const allValid = entities.every(function (q) { return q.name && q.acceptedAnswer && q.acceptedAnswer.text; });
            items.push(checkItem('Setiap pertanyaan punya "name" dan "acceptedAnswer.text"', entities.length > 0 && allValid));
        } else if (type === 'Article' || type === 'NewsArticle' || type === 'BlogPosting') {
            items.push(checkItem('Memiliki "headline"', !!obj.headline));
            items.push(checkItem('Memiliki "author"', !!obj.author));
            items.push(checkItem('Memiliki "datePublished"', !!obj.datePublished));
        } else if (type === 'Product') {
            items.push(checkItem('Memiliki "name"', !!obj.name));
            items.push(checkItem('Memiliki "offers" (harga)', !!obj.offers));
        } else if (type === 'LocalBusiness' || type === 'Organization') {
            items.push(checkItem('Memiliki "name"', !!obj.name));
            items.push(checkItem('Memiliki "url"', !!obj.url));
        } else if (type === 'BreadcrumbList') {
            const list = Array.isArray(obj.itemListElement) ? obj.itemListElement : [];
            items.push(checkItem('Memiliki minimal 2 itemListElement', list.length >= 2));
        }

        return items.join('');
    }

    function buildPreview(obj) {
        const type = obj['@type'];
        const title = obj.headline || obj.name || 'Judul Halaman Anda';
        const url = obj.url || 'https://domainanda.com/halaman-anda';
        const desc = obj.description || 'Deskripsi halaman akan tampil di sini sesuai meta description Anda.';

        let html = '<p class="text-xs text-emerald-700">' + azTool_escapeHtml(url) + '</p>';
        html += '<p class="mt-1 text-lg text-[#1a0dab]">' + azTool_escapeHtml(title) + '</p>';
        html += '<p class="mt-1 text-sm text-ink-500">' + azTool_escapeHtml(desc) + '</p>';

        if (type === 'FAQPage' && Array.isArray(obj.mainEntity)) {
            html += '<div class="mt-3 divide-y divide-ink-100 border-t border-ink-100">';
            obj.mainEntity.slice(0, 3).forEach(function (q) {
                html += '<div class="py-2"><p class="text-sm font-medium text-[#1a0dab]">' + azTool_escapeHtml(q.name || '') + '</p></div>';
            });
            html += '</div>';
        }

        return html;
    }

    function runValidate() {
        errorEl.classList.add('hidden');
        checklistWrap.classList.add('hidden');
        previewWrap.classList.add('hidden');

        const raw = inputEl.value.trim();
        if (!raw) return;

        let obj;
        try {
            obj = JSON.parse(raw);
        } catch (e) {
            errorEl.textContent = 'JSON tidak valid: ' + e.message;
            errorEl.classList.remove('hidden');
            return;
        }

        if (Array.isArray(obj)) obj = obj[0] || {};

        checklistItems.innerHTML = validateSchema(obj);
        checklistWrap.classList.remove('hidden');

        previewEl.innerHTML = buildPreview(obj);
        previewWrap.classList.remove('hidden');
    }

    submitBtn.addEventListener('click', runValidate);
})();
</script>
@endpush
