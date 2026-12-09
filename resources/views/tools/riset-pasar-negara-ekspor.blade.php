@extends('layouts.app')

@php
    $toolSlug = 'riset-pasar-negara-ekspor';
    $toolName = 'Riset Pasar Negara Tujuan Ekspor';
    $faqs = [
        ['q' => 'Data apa saja yang ditampilkan?', 'a' => 'Mata uang resmi, bahasa yang dipakai, jumlah populasi, kawasan/regional, dan zona waktu — data dasar yang berguna sebagai titik awal riset pasar sebelum ekspansi.'],
        ['q' => 'Apakah ini cukup untuk riset pasar lengkap?', 'a' => 'Tidak, ini hanya data dasar untuk orientasi awal. Riset pasar yang serius tetap perlu analisis kompetitor, regulasi impor, dan preferensi konsumen lokal secara mendalam.'],
        ['q' => 'Kenapa perlu tahu bahasa dan mata uang negara tujuan?', 'a' => 'Bahasa mempengaruhi strategi konten dan customer service, sementara mata uang mempengaruhi strategi harga dan metode pembayaran yang perlu disiapkan.'],
        ['q' => 'Data ini dari mana?', 'a' => 'Dari World Countries, database terbuka open source berisi data dasar semua negara di dunia.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Riset Pasar Negara Tujuan Ekspor',
    'heroSubtitle' => 'Cari data dasar sebuah negara (mata uang, bahasa, populasi, kawasan) untuk riset awal ekspansi bisnis ke pasar luar negeri.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-3xl p-8 sm:p-10">
        <h2 class="text-xl">Cari Negara</h2>
        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            <input type="text" id="rc-query" class="field-input flex-1" placeholder="cth: Malaysia, Jepang, Singapura">
            <button id="rc-submit" type="button" class="btn-primary whitespace-nowrap">Cari Sekarang</button>
        </div>

        <div id="rc-loading" class="mt-8 hidden text-center text-sm text-ink-500">
            <svg class="mx-auto h-6 w-6 animate-spin text-brand-600" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2.5" opacity="0.25"/><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
        </div>
        <div id="rc-error" class="mt-6 hidden rounded-xl bg-red-50 p-4 text-sm text-red-700"></div>

        <div id="rc-result" class="mt-8 hidden"></div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Langkah Awal Sebelum Ekspansi ke Pasar Luar Negeri</h2>
        <p>Sebelum masuk ke riset mendalam, memahami data dasar negara tujuan — bahasa, mata uang, populasi — membantu Anda menentukan prioritas pasar dan menyiapkan strategi komunikasi yang tepat sejak awal.</p>

        <h3>Siap Menjangkau Pasar Internasional?</h3>
        <p>Tim <a href="{{ url('/layanan/jasa-seo-google-ai') }}">Jasa SEO Google &amp; AI Azolatekno</a> membantu menyusun strategi konten multi-bahasa yang menjangkau audiens internasional.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
<script>
(function () {
    const queryEl = document.getElementById('rc-query');
    const submitBtn = document.getElementById('rc-submit');
    const loadingEl = document.getElementById('rc-loading');
    const errorEl = document.getElementById('rc-error');
    const resultEl = document.getElementById('rc-result');

    function escapeHtml(str) {
        return String(str).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    function field(label, value) {
        return '<div class="rounded-2xl bg-ink-50 p-4"><p class="text-sm font-semibold text-ink-900">' + escapeHtml(value || '-') + '</p><p class="mt-1 text-xs text-ink-500">' + label + '</p></div>';
    }

    let countriesCache = null;
    async function loadCountries() {
        if (countriesCache) return countriesCache;
        const res = await fetch('https://cdn.jsdelivr.net/npm/world-countries@5/countries.json');
        if (!res.ok) throw new Error('fetch_failed');
        countriesCache = await res.json();
        return countriesCache;
    }

    async function runSearch() {
        const query = queryEl.value.trim().toLowerCase();
        if (!query) { queryEl.focus(); return; }

        errorEl.classList.add('hidden');
        resultEl.classList.add('hidden');
        loadingEl.classList.remove('hidden');
        submitBtn.disabled = true;

        try {
            const countries = await loadCountries();
            const c = countries.find(function (x) { return x.name.common.toLowerCase() === query; }) ||
                countries.find(function (x) { return x.name.common.toLowerCase().startsWith(query); }) ||
                countries.find(function (x) { return x.name.common.toLowerCase().includes(query); });

            if (!c) throw new Error('not_found');

            const languages = c.languages ? Object.values(c.languages).join(', ') : '-';
            const currencies = c.currencies ? Object.entries(c.currencies).map(function (e) { return e[1].name + ' (' + e[0] + ')'; }).join(', ') : '-';
            const phoneCode = (c.idd && c.idd.root) ? c.idd.root + (c.idd.suffixes && c.idd.suffixes[0] ? c.idd.suffixes[0] : '') : '-';

            resultEl.innerHTML =
                '<div class="flex items-center gap-3">' +
                '<span class="text-3xl">' + (c.flag || '') + '</span>' +
                '<h3 class="text-lg font-semibold text-ink-900">' + escapeHtml(c.name.common) + '</h3>' +
                '</div>' +
                '<div class="mt-5 grid gap-4 sm:grid-cols-2">' +
                field('Ibu Kota', c.capital ? c.capital[0] : '-') +
                field('Kawasan', c.region + (c.subregion ? ' (' + c.subregion + ')' : '')) +
                field('Luas Wilayah', c.area ? c.area.toLocaleString('id-ID') + ' km²' : '-') +
                field('Kode Telepon', phoneCode) +
                field('Bahasa', languages) +
                field('Mata Uang', currencies) +
                '</div>';
            resultEl.classList.remove('hidden');
        } catch (e) {
            errorEl.textContent = 'Negara tidak ditemukan, coba nama lain (Bahasa Inggris lebih akurat).';
            errorEl.classList.remove('hidden');
        } finally {
            loadingEl.classList.add('hidden');
            submitBtn.disabled = false;
        }
    }

    submitBtn.addEventListener('click', runSearch);
    queryEl.addEventListener('keydown', function (e) { if (e.key === 'Enter') runSearch(); });
})();
</script>
@endpush
