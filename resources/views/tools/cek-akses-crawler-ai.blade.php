@extends('layouts.app')

@php
    $toolSlug = 'cek-akses-crawler-ai';
    $toolName = 'Cek Akses Crawler AI';
    $faqs = [
        ['q' => 'Apa itu crawler AI?', 'a' => 'Crawler AI adalah bot milik perusahaan AI seperti OpenAI, Anthropic, Google, dan Perplexity yang membaca halaman web, baik untuk melatih model maupun untuk mencari jawaban saat pengguna bertanya.'],
        ['q' => 'Kalau situs saya memblokir GPTBot atau ClaudeBot, apakah saya hilang dari jawaban AI?', 'a' => 'Tidak selalu. Bot pelatihan (misalnya GPTBot dan ClaudeBot) berbeda dari bot pencarian atau akses atas permintaan pengguna (misalnya OAI-SearchBot dan ChatGPT-User). Memblokir bot pelatihan hanya mencegah konten dipakai melatih model, sedangkan memblokir bot pencarian membuat konten sulit dikutip dalam jawaban.'],
        ['q' => 'Bagaimana cara tool ini membaca aturannya?', 'a' => 'Tool mengambil file robots.txt di situs yang Anda masukkan, membaca grup User-agent beserta aturan Allow dan Disallow, lalu menilai apakah halaman utama (/) boleh diakses tiap bot. Aturan khusus untuk sebuah bot lebih diutamakan daripada aturan umum (*).'],
        ['q' => 'Apakah robots.txt benar-benar memaksa bot patuh?', 'a' => 'Tidak. robots.txt adalah permintaan sopan yang dipatuhi bot yang baik. Untuk pembatasan yang pasti, gunakan pengaturan server atau firewall.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Cek Akses Crawler AI',
    'heroSubtitle' => 'Lihat apakah robots.txt situs Anda memblokir GPTBot, ClaudeBot, PerplexityBot, Google-Extended, dan crawler AI lainnya.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-4xl p-8 sm:p-10">
        <h2 class="text-xl">Masukkan URL Situs</h2>
        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            <input type="text" id="cc-url" class="field-input flex-1" placeholder="cth: azolatekno.com">
            <button id="cc-submit" type="button" class="btn-primary whitespace-nowrap">Cek Sekarang</button>
        </div>

        <div id="cc-loading" class="mt-8 hidden text-center text-sm text-ink-500">
            <svg class="mx-auto h-6 w-6 animate-spin text-brand-600" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2.5" opacity="0.25"/><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
            <p class="mt-2">Membaca robots.txt...</p>
        </div>
        <div id="cc-error" class="mt-6 hidden rounded-xl bg-red-50 p-4 text-sm text-red-700"></div>

        <div id="cc-result" class="mt-8 hidden">
            <p id="cc-summary" class="text-sm text-ink-600"></p>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full min-w-[560px] text-left text-sm">
                    <thead><tr class="border-b border-ink-100 text-ink-500"><th class="py-2 pr-4">Bot</th><th class="py-2 pr-4">Jenis</th><th class="py-2 pr-4">Status</th><th class="py-2">Sumber aturan</th></tr></thead>
                    <tbody id="cc-rows" class="divide-y divide-ink-100"></tbody>
                </table>
            </div>
            <p id="cc-sitemaps" class="mt-4 text-xs text-ink-400"></p>
        </div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Kenapa akses crawler AI penting untuk AIO?</h2>
        <p>Asisten AI seperti ChatGPT, Claude, dan Perplexity hanya bisa mengutip situs yang crawler-nya diizinkan masuk. Satu baris Disallow yang salah di robots.txt bisa membuat bisnis Anda tidak pernah muncul sebagai sumber jawaban, walau kontennya bagus.</p>

        <h3>Cara membaca hasilnya</h3>
        <ul>
            <li><strong>Diizinkan</strong> berarti halaman utama boleh dibaca bot tersebut</li>
            <li><strong>Diblokir</strong> berarti ada aturan Disallow yang mencakup seluruh situs</li>
            <li><strong>Sebagian dibatasi</strong> berarti ada folder tertentu yang ditutup, tetapi halaman utama masih boleh</li>
        </ul>

        <h3>Mau situs yang ramah AI dan mesin pencari?</h3>
        <p>Cek juga kesiapan menyeluruh lewat <a href="{{ url('/tools/ai-readiness-audit') }}">AI Readiness Audit</a>, atau konsultasikan strategi AIO dengan <a href="{{ url('/layanan/jasa-seo-google-ai') }}">Jasa SEO Google &amp; AI Azolatekno</a>.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
@include('tools.partials.api-fetch-script')
<script>
(function () {
    const urlEl = document.getElementById('cc-url');
    const submitBtn = document.getElementById('cc-submit');
    const loadingEl = document.getElementById('cc-loading');
    const errorEl = document.getElementById('cc-error');
    const resultEl = document.getElementById('cc-result');
    const rowsEl = document.getElementById('cc-rows');

    const BADGE = {
        allowed: '<span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700">Diizinkan</span>',
        blocked: '<span class="rounded-full bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700">Diblokir</span>',
        partial: '<span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-700">Sebagian dibatasi</span>',
    };

    async function run() {
        const url = urlEl.value.trim();
        if (!url) { urlEl.focus(); return; }

        errorEl.classList.add('hidden');
        resultEl.classList.add('hidden');
        loadingEl.classList.remove('hidden');
        submitBtn.disabled = true;

        try {
            const data = await azTool_postJson('{{ route('tools.api.ai-crawler-check') }}', { url: url });

            rowsEl.innerHTML = data.bots.map(function (b) {
                return '<tr><td class="py-2.5 pr-4"><p class="font-medium text-ink-900">' + azTool_escapeHtml(b.name) + '</p><p class="text-xs text-ink-400">' + azTool_escapeHtml(b.vendor) + '</p></td>' +
                    '<td class="py-2.5 pr-4 text-ink-600">' + azTool_escapeHtml(b.type) + '</td>' +
                    '<td class="py-2.5 pr-4">' + BADGE[b.status] + '</td>' +
                    '<td class="py-2.5 text-ink-500">' + azTool_escapeHtml(b.source) + '</td></tr>';
            }).join('');

            const blocked = data.bots.filter(function (b) { return b.status === 'blocked'; }).length;
            document.getElementById('cc-summary').textContent = data.robots_found
                ? (blocked + ' dari ' + data.bots.length + ' bot diblokir untuk halaman utama di ' + data.origin + '.')
                : (data.note || 'robots.txt tidak ditemukan.');
            document.getElementById('cc-sitemaps').textContent = data.sitemaps.length ? ('Sitemap yang dideklarasikan: ' + data.sitemaps.join(', ')) : '';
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
