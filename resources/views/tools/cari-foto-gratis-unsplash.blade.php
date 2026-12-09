@extends('layouts.app')

@php
    $toolSlug = 'cari-foto-gratis-unsplash';
    $toolName = 'Cari Foto Gratis untuk Konten';
    $faqs = [
        ['q' => 'Apakah foto dari sini benar-benar gratis dipakai untuk bisnis?', 'a' => 'Ya. Semua foto dari Unsplash gratis dipakai untuk keperluan komersial maupun non-komersial tanpa perlu izin tambahan, termasuk untuk konten bisnis Anda.'],
        ['q' => 'Apakah saya perlu mencantumkan kredit fotografer?', 'a' => 'Tidak wajib secara hukum, tapi sangat dianjurkan sebagai etika — cantumkan nama fotografer jika memungkinkan, link-nya sudah kami sediakan di setiap hasil.'],
        ['q' => 'Kenapa hasil pencarian terkadang tidak muncul?', 'a' => 'Coba gunakan kata kunci dalam Bahasa Inggris untuk hasil yang lebih banyak, karena database Unsplash didominasi tag berbahasa Inggris.'],
        ['q' => 'Apakah foto ini disimpan di server Azolatekno?', 'a' => 'Tidak, foto ditampilkan langsung dari server Unsplash. Anda perlu mengunduh manual foto yang ingin dipakai.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Cari Foto Gratis untuk Konten',
    'heroSubtitle' => 'Cari foto stok berkualitas tinggi dan bebas hak cipta dari Unsplash untuk kebutuhan konten website dan media sosial.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-5xl p-8 sm:p-10">
        <h2 class="text-xl">Cari Foto</h2>
        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            <input type="text" id="us-query" class="field-input flex-1" placeholder="cth: kopi, kantor, umkm, makanan (Bahasa Inggris lebih banyak hasil)">
            <button id="us-submit" type="button" class="btn-primary whitespace-nowrap">Cari Sekarang</button>
        </div>

        <div id="us-loading" class="mt-8 hidden text-center text-sm text-ink-500">
            <svg class="mx-auto h-6 w-6 animate-spin text-brand-600" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2.5" opacity="0.25"/><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
        </div>

        <div id="us-error" class="mt-6 hidden rounded-xl bg-red-50 p-4 text-sm text-red-700"></div>

        <div id="us-result" class="mt-8 hidden grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4"></div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Kenapa Pakai Foto Stok yang Tepat Penting?</h2>
        <p>Visual berkualitas tinggi langsung mempengaruhi kesan profesional bisnis Anda, baik di website maupun media sosial. Foto stok gratis dari sumber terpercaya jadi solusi cepat tanpa perlu sesi foto sendiri.</p>

        <h3>Butuh Konten Visual yang Lebih Konsisten?</h3>
        <p>Selain foto stok, tim <a href="{{ url('/layanan/optimasi-media-sosial') }}">Jasa Social Media Optimization Azolatekno</a> membantu merancang konten visual yang konsisten dengan identitas brand Anda.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
@include('tools.partials.api-fetch-script')
<script>
(function () {
    const queryEl = document.getElementById('us-query');
    const submitBtn = document.getElementById('us-submit');
    const loadingEl = document.getElementById('us-loading');
    const errorEl = document.getElementById('us-error');
    const resultEl = document.getElementById('us-result');

    async function runSearch() {
        const query = queryEl.value.trim();
        if (!query) { queryEl.focus(); return; }

        errorEl.classList.add('hidden');
        resultEl.classList.add('hidden');
        resultEl.innerHTML = '';
        loadingEl.classList.remove('hidden');
        submitBtn.disabled = true;
        submitBtn.textContent = 'Mencari...';

        try {
            const data = await azTool_postJson('{{ route('tools.api.unsplash-search') }}', { query: query });

            if (!data.photos || !data.photos.length) {
                resultEl.innerHTML = '<p class="col-span-full text-sm text-ink-400">Tidak ada hasil untuk kata kunci ini, coba kata kunci lain.</p>';
            } else {
                resultEl.innerHTML = data.photos.map(function (p) {
                    return '<div class="overflow-hidden rounded-2xl bg-ink-50">' +
                        '<a href="' + azTool_escapeHtml(p.unsplash_url || '#') + '" target="_blank" rel="noopener noreferrer">' +
                        '<img src="' + azTool_escapeHtml(p.thumb) + '" alt="' + azTool_escapeHtml(p.alt) + '" class="h-40 w-full object-cover" loading="lazy">' +
                        '</a>' +
                        '<div class="p-3">' +
                        '<a href="' + azTool_escapeHtml(p.photographer_url || '#') + '" target="_blank" rel="noopener noreferrer" class="text-xs text-ink-500 hover:text-brand-700">Foto oleh ' + azTool_escapeHtml(p.photographer) + '</a>' +
                        '</div></div>';
                }).join('');
            }
            resultEl.classList.remove('hidden');
        } catch (e) {
            errorEl.textContent = e.message;
            errorEl.classList.remove('hidden');
        } finally {
            loadingEl.classList.add('hidden');
            submitBtn.disabled = false;
            submitBtn.textContent = 'Cari Sekarang';
        }
    }

    submitBtn.addEventListener('click', runSearch);
    queryEl.addEventListener('keydown', function (e) { if (e.key === 'Enter') runSearch(); });
})();
</script>
@endpush
