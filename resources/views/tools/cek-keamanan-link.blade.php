@extends('layouts.app')

@php
    $toolSlug = 'cek-keamanan-link';
    $toolName = 'Cek Keamanan Link';
    $faqs = [
        ['q' => 'Data cek keamanan link ini dari mana?', 'a' => 'Dari URLhaus, database publik yang dikelola abuse.ch berisi laporan link malware dan phishing dari komunitas keamanan siber di seluruh dunia.'],
        ['q' => 'Kalau link saya tidak ditemukan di database, apakah pasti aman?', 'a' => 'Tidak sepenuhnya. Artinya link tersebut belum pernah dilaporkan ke URLhaus, bukan jaminan 100% aman. Tetap berhati-hati dengan link dari sumber yang tidak dikenal.'],
        ['q' => 'Untuk apa tool ini biasanya dipakai?', 'a' => 'Mengecek link sebelum dibagikan ke pelanggan lewat WhatsApp/email, atau memverifikasi link yang dikirim orang lain ke Anda sebelum diklik.'],
        ['q' => 'Apakah URL yang saya cek disimpan?', 'a' => 'Hasil cek disimpan sementara di cache server selama 1 jam untuk mempercepat pengecekan berulang pada URL yang sama, lalu otomatis kedaluwarsa.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Cek Keamanan Link',
    'heroSubtitle' => 'Cek apakah sebuah link terindikasi malware atau phishing sebelum dibagikan ke pelanggan, memakai database URLhaus.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-3xl p-8 sm:p-10">
        <h2 class="text-xl">Masukkan URL yang Ingin Dicek</h2>
        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            <input type="text" id="uh-url" class="field-input flex-1" placeholder="cth: https://contoh-link-mencurigakan.com">
            <button id="uh-submit" type="button" class="btn-primary whitespace-nowrap">Cek Sekarang</button>
        </div>

        <div id="uh-loading" class="mt-8 hidden text-center text-sm text-ink-500">
            <svg class="mx-auto h-6 w-6 animate-spin text-brand-600" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2.5" opacity="0.25"/><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
            <p class="mt-2">Sedang memeriksa database URLhaus...</p>
        </div>

        <div id="uh-error" class="mt-6 hidden rounded-xl bg-red-50 p-4 text-sm text-red-700"></div>

        <div id="uh-result" class="mt-8 hidden"></div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Kenapa Perlu Cek Keamanan Link?</h2>
        <p>Link berbahaya sering disamarkan sebagai promo, undangan, atau notifikasi resmi untuk menipu pelanggan Anda. Mengecek link sebelum dibagikan membantu menjaga kepercayaan pelanggan terhadap brand Anda.</p>

        <h3>Butuh Website yang Aman dari Awal?</h3>
        <p>Selain mengecek link satu per satu, pastikan website bisnis Anda sendiri dibangun dengan standar keamanan yang benar. Tim <a href="{{ url('/layanan/jasa-maintenance-website') }}">Jasa Maintenance Website Azolatekno</a> membantu menjaga website Anda tetap aman dan update.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
@include('tools.partials.api-fetch-script')
<script>
(function () {
    const urlEl = document.getElementById('uh-url');
    const submitBtn = document.getElementById('uh-submit');
    const loadingEl = document.getElementById('uh-loading');
    const errorEl = document.getElementById('uh-error');
    const resultEl = document.getElementById('uh-result');

    async function runCheck() {
        const rawUrl = urlEl.value.trim();
        if (!rawUrl) { urlEl.focus(); return; }

        errorEl.classList.add('hidden');
        resultEl.classList.add('hidden');
        loadingEl.classList.remove('hidden');
        submitBtn.disabled = true;
        submitBtn.textContent = 'Memeriksa...';

        try {
            const data = await azTool_postJson('{{ route('tools.api.urlhaus-check') }}', { url: rawUrl });

            if (data.flagged) {
                resultEl.innerHTML =
                    '<div class="rounded-2xl bg-red-50 p-6">' +
                    '<p class="flex items-center gap-2 text-lg font-semibold text-red-700"><svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6z"/><line x1="12" y1="8" x2="12" y2="13"/><circle cx="12" cy="16.5" r="1" fill="currentColor" stroke="none"/></svg> Link Ini Terindikasi Berbahaya</p>' +
                    '<p class="mt-3 text-sm text-red-600">Jenis ancaman: ' + azTool_escapeHtml(data.threat || 'tidak diketahui') + '</p>' +
                    '<p class="mt-1 text-sm text-red-600">Status: ' + azTool_escapeHtml(data.url_status || '-') + '</p>' +
                    (data.date_added ? '<p class="mt-1 text-sm text-red-600">Dilaporkan pada: ' + azTool_escapeHtml(data.date_added) + '</p>' : '') +
                    '<p class="mt-4 text-sm font-semibold text-red-700">Jangan klik atau bagikan link ini ke pelanggan Anda.</p>' +
                    '</div>';
            } else {
                resultEl.innerHTML =
                    '<div class="rounded-2xl bg-emerald-50 p-6">' +
                    '<p class="flex items-center gap-2 text-lg font-semibold text-emerald-700"><svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6z"/><polyline points="9 12 11 14 15.5 9.5"/></svg> Tidak Ditemukan di Database URLhaus</p>' +
                    '<p class="mt-3 text-sm text-emerald-600">Link ini belum pernah dilaporkan sebagai malware/phishing. Tetap berhati-hati jika sumbernya tidak dikenal.</p>' +
                    '</div>';
            }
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
