@extends('layouts.app')

@php
    $toolSlug = 'visualisasi-internal-link-sitemap';
    $toolName = 'Visualisasi Struktur Sitemap Website';
    $faqs = [
        ['q' => 'URL apa yang harus dimasukkan?', 'a' => 'Masukkan URL sitemap.xml website Anda, contohnya https://domainanda.com/sitemap.xml. Sitemap index (yang berisi daftar sitemap lain) juga didukung.'],
        ['q' => 'Apakah tool ini mengunjungi setiap halaman satu per satu?', 'a' => 'Tidak. Untuk menjaga performa dan keamanan, tool ini hanya membaca daftar URL dari file sitemap.xml itu sendiri, tanpa mengunjungi setiap halaman secara individual.'],
        ['q' => 'Berapa maksimal URL yang bisa divisualisasikan?', 'a' => 'Hingga 300 entri pertama dari file sitemap. Kalau sitemap Anda lebih besar dari itu, hasil akan ditandai sebagai terpotong (truncated).'],
        ['q' => 'Untuk apa fitur ini dipakai?', 'a' => 'Membantu audit arsitektur informasi website — melihat apakah struktur URL sudah logis, ada kategori yang terlalu dalam, atau bagian situs yang timpang jumlah halamannya.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Visualisasi Struktur Sitemap Website',
    'heroSubtitle' => 'Masukkan URL sitemap.xml, lihat struktur halaman website tervisualisasi dalam bentuk pohon untuk audit arsitektur situs.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-3xl p-8 sm:p-10">
        <h2 class="text-xl">Masukkan URL Sitemap</h2>
        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            <input type="text" id="sg-url" class="field-input flex-1" placeholder="cth: azolatekno.com/sitemap.xml">
            <button id="sg-submit" type="button" class="btn-primary whitespace-nowrap">Visualisasikan</button>
        </div>

        <div id="sg-loading" class="mt-8 hidden text-center text-sm text-ink-500">
            <svg class="mx-auto h-6 w-6 animate-spin text-brand-600" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2.5" opacity="0.25"/><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
            <p class="mt-2">Sedang mengambil dan mengurai sitemap...</p>
        </div>

        <div id="sg-error" class="mt-6 hidden rounded-xl bg-red-50 p-4 text-sm text-red-700"></div>

        <div id="sg-meta" class="mt-6 hidden text-sm text-ink-500"></div>
        <div id="sg-result" class="mt-4 hidden rounded-2xl bg-ink-50 p-5 text-sm"></div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Kenapa Struktur URL Perlu Diaudit?</h2>
        <p>Struktur URL yang berantakan atau terlalu dalam (misalnya 5-6 tingkat folder) membuat Google lebih sulit memahami hierarki konten Anda, dan pengunjung lebih sulit bernavigasi. Visualisasi ini membantu melihat pola tersebut sekaligus.</p>

        <h3>Yang Perlu Dicek dari Hasil Visualisasi</h3>
        <ul>
            <li>Apakah ada kategori dengan jumlah halaman jauh lebih banyak dari yang lain (berpotensi butuh sub-kategori)</li>
            <li>Apakah ada halaman yang terlalu dalam strukturnya (lebih dari 3 tingkat dari homepage)</li>
            <li>Apakah penamaan folder/slug sudah konsisten dan deskriptif</li>
        </ul>

        <h3>Butuh Bantuan Merapikan Struktur Website?</h3>
        <p>Tim <a href="{{ url('/layanan/jasa-seo-google-ai') }}">Jasa SEO Azolatekno</a> juga membantu audit arsitektur informasi dan internal linking supaya struktur website Anda lebih mudah diindeks dan dinavigasi.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
@include('tools.partials.api-fetch-script')
<script>
(function () {
    const urlEl = document.getElementById('sg-url');
    const submitBtn = document.getElementById('sg-submit');
    const loadingEl = document.getElementById('sg-loading');
    const errorEl = document.getElementById('sg-error');
    const metaEl = document.getElementById('sg-meta');
    const resultEl = document.getElementById('sg-result');

    function renderTree(nodes, depth) {
        if (!nodes || !nodes.length) return '';
        let html = '<ul class="' + (depth === 0 ? '' : 'ml-5 border-l border-ink-200 pl-4') + ' space-y-1.5">';
        nodes.forEach(function (node) {
            html += '<li>';
            html += '<span class="font-medium text-ink-800">/' + azTool_escapeHtml(node.name) + '</span>';
            html += ' <span class="text-xs text-ink-400">(' + node.count + ')</span>';
            html += renderTree(node.children, depth + 1);
            html += '</li>';
        });
        html += '</ul>';
        return html;
    }

    async function runVisualize() {
        const rawUrl = urlEl.value.trim();
        if (!rawUrl) { urlEl.focus(); return; }

        errorEl.classList.add('hidden');
        metaEl.classList.add('hidden');
        resultEl.classList.add('hidden');
        loadingEl.classList.remove('hidden');
        submitBtn.disabled = true;
        submitBtn.textContent = 'Memproses...';

        try {
            const data = await azTool_postJson('{{ route('tools.api.sitemap-graph') }}', { url: rawUrl });

            metaEl.textContent = (data.is_index ? 'Sitemap index — ' : '') + data.total + ' URL ditemukan' + (data.truncated ? ' (ditampilkan 300 pertama)' : '');
            metaEl.classList.remove('hidden');

            resultEl.innerHTML = renderTree(data.tree, 0) || '<p class="text-ink-400">Tidak ada struktur yang bisa ditampilkan.</p>';
            resultEl.classList.remove('hidden');
        } catch (e) {
            errorEl.textContent = e.message;
            errorEl.classList.remove('hidden');
        } finally {
            loadingEl.classList.add('hidden');
            submitBtn.disabled = false;
            submitBtn.textContent = 'Visualisasikan';
        }
    }

    submitBtn.addEventListener('click', runVisualize);
    urlEl.addEventListener('keydown', function (e) { if (e.key === 'Enter') runVisualize(); });
})();
</script>
@endpush
