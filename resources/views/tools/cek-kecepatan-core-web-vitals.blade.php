@extends('layouts.app')

@php
    $toolSlug = 'cek-kecepatan-core-web-vitals';
    $toolName = 'Cek Kecepatan & Core Web Vitals Website';
    $faqs = [
        ['q' => 'Data yang ditampilkan berasal dari mana?', 'a' => 'Langsung dari Google PageSpeed Insights API — sumber data resmi yang sama dengan yang dipakai Google untuk menilai pengalaman halaman (page experience) di hasil pencarian.'],
        ['q' => 'Apa itu Core Web Vitals?', 'a' => 'Core Web Vitals adalah tiga metrik utama Google untuk menilai pengalaman pengguna: LCP (kecepatan konten utama tampil), CLS (kestabilan tata letak saat dimuat), dan INP (responsivitas terhadap interaksi pengguna).'],
        ['q' => 'Kenapa skor mobile dan desktop bisa berbeda jauh?', 'a' => 'Google mensimulasikan koneksi 4G yang lebih lambat dan perangkat dengan CPU terbatas untuk skor mobile, sehingga umumnya skor mobile lebih rendah dibanding desktop untuk website yang sama.'],
        ['q' => 'Skor berapa yang dianggap baik?', 'a' => 'Skor performa 90-100 dianggap baik (hijau), 50-89 perlu perbaikan (kuning), dan di bawah 50 buruk (merah). Target Azolatekno untuk setiap proyek klien adalah skor 90+.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Cek Kecepatan & Core Web Vitals Website',
    'heroSubtitle' => 'Analisis skor performa, LCP, CLS, dan INP website mana pun langsung dari data resmi Google PageSpeed Insights.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-3xl p-8 sm:p-10">
        <h2 class="text-xl">Masukkan URL Website</h2>
        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            <input type="text" id="psi-url" class="field-input flex-1" placeholder="cth: azolatekno.com atau https://domainanda.com">
            <select id="psi-strategy" class="field-input sm:w-40">
                <option value="mobile">Mobile</option>
                <option value="desktop">Desktop</option>
            </select>
            <button id="psi-submit" type="button" class="btn-primary whitespace-nowrap">Cek Sekarang</button>
        </div>
        <p class="mt-3 text-xs text-ink-400">Proses analisis butuh waktu 10-20 detik karena data diambil langsung dari server Google.</p>

        <div id="psi-loading" class="mt-8 hidden text-center text-sm text-ink-500">
            <svg class="mx-auto h-6 w-6 animate-spin text-brand-600" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2.5" opacity="0.25"/><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
            <p class="mt-2">Sedang menganalisis, mohon tunggu...</p>
        </div>

        <div id="psi-error" class="mt-6 hidden rounded-xl bg-red-50 p-4 text-sm text-red-700"></div>

        <div id="psi-result" class="mt-8 hidden">
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-4" id="psi-scores"></div>
            <div class="mt-8 grid gap-4 sm:grid-cols-3">
                <div class="rounded-2xl bg-ink-50 p-4"><p class="text-xs text-ink-500">Largest Contentful Paint</p><p class="mt-1 text-lg font-semibold text-ink-900" id="psi-lcp">-</p></div>
                <div class="rounded-2xl bg-ink-50 p-4"><p class="text-xs text-ink-500">Cumulative Layout Shift</p><p class="mt-1 text-lg font-semibold text-ink-900" id="psi-cls">-</p></div>
                <div class="rounded-2xl bg-ink-50 p-4"><p class="text-xs text-ink-500">Interaction to Next Paint</p><p class="mt-1 text-lg font-semibold text-ink-900" id="psi-inp">-</p></div>
                <div class="rounded-2xl bg-ink-50 p-4"><p class="text-xs text-ink-500">First Contentful Paint</p><p class="mt-1 text-lg font-semibold text-ink-900" id="psi-fcp">-</p></div>
                <div class="rounded-2xl bg-ink-50 p-4"><p class="text-xs text-ink-500">Speed Index</p><p class="mt-1 text-lg font-semibold text-ink-900" id="psi-si">-</p></div>
            </div>
        </div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Kenapa Kecepatan Website Penting?</h2>
        <p>Kecepatan website adalah salah satu faktor ranking resmi Google sejak Page Experience Update. Website yang lambat tidak hanya menurunkan posisi di hasil pencarian, tapi juga membuat calon pelanggan meninggalkan halaman sebelum sempat melihat penawaran Anda.</p>

        <h3>Cara Membaca Hasil Core Web Vitals</h3>
        <ul>
            <li><strong>LCP (Largest Contentful Paint)</strong> — idealnya di bawah 2,5 detik. Mengukur seberapa cepat elemen terbesar (biasanya gambar hero atau judul) selesai dimuat.</li>
            <li><strong>CLS (Cumulative Layout Shift)</strong> — idealnya di bawah 0,1. Mengukur seberapa stabil tata letak halaman saat dimuat (elemen tidak tiba-tiba bergeser).</li>
            <li><strong>INP (Interaction to Next Paint)</strong> — idealnya di bawah 200 milidetik. Mengukur seberapa responsif halaman terhadap klik atau ketukan pengguna.</li>
        </ul>

        <h3>Butuh Website dengan Skor 90+?</h3>
        <p>Tim Azolatekno merancang setiap website dengan optimasi gambar WebP, lazy loading, dan minifikasi CSS/JS sejak awal pengerjaan. Pelajari lebih lanjut di <a href="{{ url('/layanan/jasa-pembuatan-website') }}">Jasa Pembuatan Website Azolatekno</a>.</p>
    </article>

    <div class="mx-auto mt-10 max-w-3xl">
        <x-affiliate-jagoanhosting
            title="Website Lambat Karena Server Hosting Lemot?"
            description="Tingkatkan performa Core Web Vitals dan kecepatan akses website Anda dengan Cloud Hosting LiteSpeed Enterprise dari Jagoan Hosting. Dapatkan diskon ekstra 10% dengan kode promo Azolatekno."
        />
    </div>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
@include('tools.partials.api-fetch-script')
<script>
(function () {
    const urlEl = document.getElementById('psi-url');
    const strategyEl = document.getElementById('psi-strategy');
    const submitBtn = document.getElementById('psi-submit');
    const loadingEl = document.getElementById('psi-loading');
    const errorEl = document.getElementById('psi-error');
    const resultEl = document.getElementById('psi-result');
    const scoresEl = document.getElementById('psi-scores');

    function scoreColor(score) {
        if (score === null || score === undefined) return { bg: 'bg-ink-50', text: 'text-ink-400' };
        if (score >= 90) return { bg: 'bg-emerald-50', text: 'text-emerald-600' };
        if (score >= 50) return { bg: 'bg-amber-50', text: 'text-amber-600' };
        return { bg: 'bg-red-50', text: 'text-red-600' };
    }

    function renderScores(scores) {
        const labels = { performance: 'Performa', seo: 'SEO', accessibility: 'Aksesibilitas', best_practices: 'Best Practices' };
        scoresEl.innerHTML = '';
        Object.keys(labels).forEach(function (key) {
            const val = scores[key];
            const c = scoreColor(val);
            const div = document.createElement('div');
            div.className = 'rounded-2xl ' + c.bg + ' p-4 text-center';
            div.innerHTML = '<p class="text-2xl font-semibold ' + c.text + '">' + (val === null ? '-' : val) + '</p><p class="mt-1 text-xs text-ink-500">' + labels[key] + '</p>';
            scoresEl.appendChild(div);
        });
    }

    async function runCheck() {
        const rawUrl = urlEl.value.trim();
        if (!rawUrl) { urlEl.focus(); return; }

        errorEl.classList.add('hidden');
        resultEl.classList.add('hidden');
        loadingEl.classList.remove('hidden');
        submitBtn.disabled = true;
        submitBtn.textContent = 'Menganalisis...';

        try {
            const data = await azTool_postJson('{{ route('tools.api.pagespeed') }}', {
                url: rawUrl,
                strategy: strategyEl.value,
            });

            renderScores(data.scores || {});
            document.getElementById('psi-lcp').textContent = data.metrics.lcp || '-';
            document.getElementById('psi-cls').textContent = data.metrics.cls || '-';
            document.getElementById('psi-inp').textContent = data.metrics.inp || '-';
            document.getElementById('psi-fcp').textContent = data.metrics.fcp || '-';
            document.getElementById('psi-si').textContent = data.metrics.speed_index || '-';
            resultEl.classList.remove('hidden');
        } catch (e) {
            errorEl.textContent = e.message;
            errorEl.classList.remove('hidden');
        } finally {
            loadingEl.classList.add('hidden');
            submitBtn.disabled = false;
            submitBtn.textContent = 'Cek Sekarang';
        }
    }

    submitBtn.addEventListener('click', runCheck);
    urlEl.addEventListener('keydown', function (e) { if (e.key === 'Enter') runCheck(); });
})();
</script>
@endpush
