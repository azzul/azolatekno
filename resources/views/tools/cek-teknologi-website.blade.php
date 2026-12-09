@extends('layouts.app')

@php
    $toolSlug = 'cek-teknologi-website';
    $toolName = 'Cek Teknologi Website';
    $faqs = [
        ['q' => 'Bagaimana cara kerja pendeteksian ini?', 'a' => 'Sistem mengambil HTML dan header respons dari website yang Anda masukkan, lalu mencocokkannya dengan pola-pola khas dari CMS, framework, dan tools analytics yang umum dipakai — mirip cara kerja Wappalyzer.'],
        ['q' => 'Apakah semua teknologi bisa terdeteksi?', 'a' => 'Tidak semua. Teknologi yang jejaknya tersembunyi rapat di sisi server (misalnya bahasa backend tanpa header yang bocor) sulit terdeteksi hanya dari HTML publik.'],
        ['q' => 'Apakah tool ini bisa dipakai untuk cek website siapa saja?', 'a' => 'Ya, selama URL tersebut publik dan bisa diakses browser biasa. Tool ini tidak bisa mengakses halaman yang butuh login atau berada di jaringan privat/internal.'],
        ['q' => 'Untuk apa fitur ini biasanya dipakai?', 'a' => 'Paling umum untuk riset kompetitor (lihat platform apa yang mereka pakai) atau audit cepat sebelum menentukan strategi migrasi/redesign website.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Cek Teknologi Website',
    'heroSubtitle' => 'Deteksi CMS, framework, tools analytics, dan pixel iklan yang dipakai sebuah website hanya dari URL-nya.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-3xl p-8 sm:p-10">
        <h2 class="text-xl">Masukkan URL Website</h2>
        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            <input type="text" id="td-url" class="field-input flex-1" placeholder="cth: azolatekno.com atau https://kompetitor-anda.com">
            <button id="td-submit" type="button" class="btn-primary whitespace-nowrap">Deteksi Sekarang</button>
        </div>

        <div id="td-loading" class="mt-8 hidden text-center text-sm text-ink-500">
            <svg class="mx-auto h-6 w-6 animate-spin text-brand-600" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2.5" opacity="0.25"/><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
            <p class="mt-2">Sedang memeriksa website...</p>
        </div>

        <div id="td-error" class="mt-6 hidden rounded-xl bg-red-50 p-4 text-sm text-red-700"></div>

        <div id="td-result" class="mt-8 hidden space-y-6"></div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Kenapa Perlu Tahu Teknologi Website Kompetitor?</h2>
        <p>Mengetahui CMS dan tools yang dipakai kompetitor membantu Anda memahami skala investasi digital mereka, sekaligus jadi referensi saat menentukan platform yang tepat untuk website Anda sendiri.</p>

        <h3>Kategori yang Dideteksi</h3>
        <ul>
            <li><strong>CMS</strong> — WordPress, Shopify, Drupal, Joomla, Wix, Laravel</li>
            <li><strong>Framework/Library</strong> — Next.js, React, Vue.js, jQuery, Bootstrap, Tailwind CSS, Alpine.js</li>
            <li><strong>Analytics & Tracking</strong> — Google Analytics, Google Tag Manager, Meta Pixel, TikTok Pixel, Hotjar, Microsoft Clarity</li>
            <li><strong>Server</strong> — Cloudflare, Nginx, Apache, LiteSpeed</li>
        </ul>

        <h3>Mau Website dengan Teknologi yang Tepat untuk Bisnis Anda?</h3>
        <p>Pemilihan CMS dan stack teknologi yang salah bisa membuat website lambat dan sulit dikembangkan. Tim <a href="{{ url('/layanan/jasa-pembuatan-website') }}">Jasa Pembuatan Website Azolatekno</a> membantu Anda memilih teknologi yang sesuai kebutuhan dan skala bisnis.</p>
    </article>

    <div class="mx-auto mt-10 max-w-3xl">
        <x-affiliate-jagoanhosting
            title="Bangun Website dengan Stack Server Terbaik"
            description="Jagoan Hosting mendukung berbagai teknologi modern mulai dari WordPress, Laravel, Node.js, hingga Python dengan LiteSpeed Web Server. Dapatkan diskon ekstra 10% dengan kode promo Azolatekno."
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
    const urlEl = document.getElementById('td-url');
    const submitBtn = document.getElementById('td-submit');
    const loadingEl = document.getElementById('td-loading');
    const errorEl = document.getElementById('td-error');
    const resultEl = document.getElementById('td-result');

    const CATEGORY_LABELS = { cms: 'CMS', framework: 'Framework / Library', analytics: 'Analytics & Tracking', server: 'Server' };

    async function runCheck() {
        const rawUrl = urlEl.value.trim();
        if (!rawUrl) { urlEl.focus(); return; }

        errorEl.classList.add('hidden');
        resultEl.classList.add('hidden');
        resultEl.innerHTML = '';
        loadingEl.classList.remove('hidden');
        submitBtn.disabled = true;
        submitBtn.textContent = 'Memeriksa...';

        try {
            const data = await azTool_postJson('{{ route('tools.api.tech-detect') }}', { url: rawUrl });

            if (!data.has_result) {
                resultEl.innerHTML = '<p class="text-sm text-ink-500">Tidak ada teknologi umum yang terdeteksi dari halaman ini.</p>';
            } else {
                Object.keys(CATEGORY_LABELS).forEach(function (cat) {
                    const items = data.detected[cat];
                    if (!items || !items.length) return;
                    const wrap = document.createElement('div');
                    const chips = items.map(function (name) {
                        return '<span class="rounded-full bg-brand-50 px-3 py-1.5 text-sm font-medium text-brand-700">' + azTool_escapeHtml(name) + '</span>';
                    }).join(' ');
                    wrap.innerHTML = '<h3 class="text-sm font-semibold text-ink-900">' + CATEGORY_LABELS[cat] + '</h3><div class="mt-3 flex flex-wrap gap-2">' + chips + '</div>';
                    resultEl.appendChild(wrap);
                });
            }
            resultEl.classList.remove('hidden');
        } catch (e) {
            errorEl.textContent = e.message;
            errorEl.classList.remove('hidden');
        } finally {
            loadingEl.classList.add('hidden');
            submitBtn.disabled = false;
            submitBtn.textContent = 'Deteksi Sekarang';
        }
    }

    submitBtn.addEventListener('click', runCheck);
    urlEl.addEventListener('keydown', function (e) { if (e.key === 'Enter') runCheck(); });
})();
</script>
@endpush
