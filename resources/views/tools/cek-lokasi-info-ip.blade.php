@extends('layouts.app')

@php
    $toolSlug = 'cek-lokasi-info-ip';
    $toolName = 'Cek Lokasi & Info Alamat IP';
    $faqs = [
        ['q' => 'Kenapa lokasi yang ditampilkan kadang tidak 100% akurat?', 'a' => 'Data lokasi IP berasal dari database ISP dan biasanya akurat sampai level kota/wilayah, bukan alamat presisi. Ini normal dan berlaku untuk semua layanan IP lookup.'],
        ['q' => 'Apakah tool ini menyimpan IP saya?', 'a' => 'Hasil pencarian disimpan sementara di cache server selama 30 menit untuk mempercepat pengecekan berulang, lalu otomatis kedaluwarsa.'],
        ['q' => 'Untuk apa tool ini biasanya dipakai?', 'a' => 'Troubleshooting jaringan, verifikasi asal traffic mencurigakan, atau sekadar cek IP publik dan lokasi perkiraan Anda saat ini.'],
        ['q' => 'Bisakah saya cek IP orang lain?', 'a' => 'Bisa, selama itu alamat IP publik yang valid. Tool ini hanya menampilkan info jaringan umum (ISP, kota), bukan data pribadi seseorang.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Cek Lokasi & Info Alamat IP',
    'heroSubtitle' => 'Cek lokasi, ISP, dan info jaringan dari alamat IP Anda sendiri atau IP mana pun untuk kebutuhan troubleshooting.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-3xl p-8 sm:p-10">
        <h2 class="text-xl">Cek IP</h2>
        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            <input type="text" id="ip-input" class="field-input flex-1" placeholder="Kosongkan untuk cek IP Anda sendiri, atau isi IP lain (cth: 8.8.8.8)">
            <button id="ip-submit" type="button" class="btn-primary whitespace-nowrap">Cek Sekarang</button>
        </div>

        <div id="ip-loading" class="mt-8 hidden text-center text-sm text-ink-500">
            <svg class="mx-auto h-6 w-6 animate-spin text-brand-600" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2.5" opacity="0.25"/><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
        </div>

        <div id="ip-error" class="mt-6 hidden rounded-xl bg-red-50 p-4 text-sm text-red-700"></div>

        <div id="ip-result" class="mt-8 hidden grid grid-cols-2 gap-4 sm:grid-cols-3"></div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Kapan Info IP Ini Berguna?</h2>
        <p>Info lokasi dan ISP dari alamat IP membantu tim teknis melakukan troubleshooting jaringan, memverifikasi asal traffic yang mencurigakan di server, atau sekadar mengecek koneksi internet yang sedang Anda pakai.</p>

        <h3>Butuh Bantuan Teknis untuk Infrastruktur Website Anda?</h3>
        <p>Tim <a href="{{ url('/layanan/jasa-maintenance-website') }}">Jasa Maintenance Website Azolatekno</a> siap membantu troubleshooting dan menjaga performa server Anda.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
@include('tools.partials.api-fetch-script')
<script>
(function () {
    const inputEl = document.getElementById('ip-input');
    const submitBtn = document.getElementById('ip-submit');
    const loadingEl = document.getElementById('ip-loading');
    const errorEl = document.getElementById('ip-error');
    const resultEl = document.getElementById('ip-result');

    function field(label, value) {
        return '<div class="rounded-2xl bg-ink-50 p-4 text-center">' +
            '<p class="text-sm font-semibold text-ink-900">' + azTool_escapeHtml(value || '-') + '</p>' +
            '<p class="mt-1 text-xs text-ink-500">' + label + '</p>' +
            '</div>';
    }

    async function runLookup() {
        errorEl.classList.add('hidden');
        resultEl.classList.add('hidden');
        loadingEl.classList.remove('hidden');
        submitBtn.disabled = true;

        try {
            const data = await azTool_postJson('{{ route('tools.api.ip-lookup') }}', { ip: inputEl.value.trim() });

            resultEl.innerHTML =
                field('Alamat IP', data.ip) +
                field('Negara', data.country) +
                field('Wilayah', data.region) +
                field('Kota', data.city) +
                field('ISP', data.isp) +
                field('Organisasi', data.org);
            resultEl.classList.remove('hidden');
        } catch (e) {
            errorEl.textContent = e.message;
            errorEl.classList.remove('hidden');
        } finally {
            loadingEl.classList.add('hidden');
            submitBtn.disabled = false;
        }
    }

    submitBtn.addEventListener('click', runLookup);
    inputEl.addEventListener('keydown', function (e) { if (e.key === 'Enter') runLookup(); });
    runLookup();
})();
</script>
@endpush
