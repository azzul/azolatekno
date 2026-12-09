@extends('layouts.app')

@php
    $toolSlug = 'generator-slug-url-seo-friendly';
    $toolName = 'Generator Slug URL SEO Friendly';
    $faqs = [
        ['q' => 'Apa itu slug URL?', 'a' => 'Slug adalah bagian akhir dari sebuah URL yang biasanya mendeskripsikan isi halaman, contohnya "jasa-pembuatan-website" pada URL azolatekno.com/layanan/jasa-pembuatan-website.'],
        ['q' => 'Kenapa slug harus SEO friendly?', 'a' => 'Slug yang singkat, jelas, dan mengandung kata kunci utama membantu Google dan pengguna memahami isi halaman hanya dari URL-nya, serta membuat URL lebih mudah dibagikan dan diingat.'],
        ['q' => 'Berapa panjang slug yang ideal?', 'a' => 'Idealnya slug cukup singkat, sekitar 3-6 kata atau di bawah 60 karakter, dan langsung fokus pada kata kunci utama tanpa kata-kata yang tidak perlu.'],
        ['q' => 'Apakah boleh mengubah slug halaman yang sudah lama live dan sudah terindeks?', 'a' => 'Sebaiknya dihindari kecuali sangat diperlukan, karena mengubah slug URL yang sudah terindeks bisa memutus link lama. Jika terpaksa mengubah, pastikan memasang 301 redirect dari URL lama ke URL baru.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Generator Slug URL SEO Friendly',
    'heroSubtitle' => 'Ubah judul artikel atau halaman menjadi slug URL yang rapi, pendek, dan ramah SEO.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-2xl p-8 sm:p-10">
        <h2 class="text-xl">Buat Slug URL</h2>

        <div class="mt-6 space-y-5">
            <div>
                <label class="field-label">Judul Artikel / Halaman</label>
                <input type="text" id="sl-title" class="field-input" placeholder="cth: 10 Tips Memilih Jasa Pembuatan Website Terbaik di Jakarta">
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div>
                    <label class="field-label">Pemisah Kata</label>
                    <select id="sl-separator" class="field-input">
                        <option value="-">Strip (-)</option>
                        <option value="_">Underscore (_)</option>
                    </select>
                </div>
                <div>
                    <label class="field-label">Maks. Karakter</label>
                    <input type="number" id="sl-maxlen" class="field-input" value="60" min="10" max="200">
                </div>
                <div class="flex items-end pb-3">
                    <label class="flex items-center gap-2 text-sm text-ink-600">
                        <input type="checkbox" id="sl-stopwords">
                        Hapus kata umum (dan, di, untuk, dll)
                    </label>
                </div>
            </div>
        </div>

        <div class="mt-8 border-t border-ink-100 pt-6">
            <h3 class="text-sm font-semibold text-ink-900">Hasil Slug</h3>
            <div class="mt-3 flex items-center justify-between gap-3 rounded-2xl bg-ink-950 p-5">
                <code id="sl-output" class="break-all text-sm text-white">slug-akan-tampil-di-sini</code>
            </div>
            <button type="button" id="sl-copy" class="btn-outline mt-4 text-sm">Salin Slug</button>
        </div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Apa itu Slug URL SEO Friendly?</h2>
        <p>Slug URL SEO friendly adalah bagian akhir URL yang ditulis singkat, jelas, dan mengandung kata kunci utama halaman &mdash; tanpa karakter aneh, huruf kapital, atau kata-kata yang tidak perlu.</p>
        <p>Slug yang baik bukan hanya soal SEO, tapi juga pengalaman pengguna: URL yang rapi lebih mudah dibaca, diingat, dan dipercaya saat dibagikan di media sosial atau pesan WhatsApp.</p>

        <h3>Cara Menggunakan Generator Slug Ini</h3>
        <ul>
            <li>Masukkan judul artikel atau halaman Anda</li>
            <li>Pilih pemisah kata (strip lebih disarankan untuk SEO dibanding underscore)</li>
            <li>Atur batas maksimal karakter agar slug tidak terlalu panjang</li>
            <li>Aktifkan opsi hapus kata umum jika ingin slug lebih ringkas</li>
            <li>Salin hasil slug dan gunakan pada URL halaman Anda</li>
        </ul>

        <h3>Praktik Terbaik Membuat Slug</h3>
        <ul>
            <li>Gunakan huruf kecil semua dan pemisah strip (-), bukan underscore (_)</li>
            <li>Fokuskan pada 1 kata kunci utama, hindari mengulang kata yang sama</li>
            <li>Hindari angka atau ID yang tidak deskriptif, misalnya "/page?id=123"</li>
        </ul>

        <h3>Butuh Struktur URL Website yang Konsisten?</h3>
        <p>Struktur slug yang konsisten di seluruh halaman adalah bagian dari fondasi SEO teknis yang baik. Tim <a href="{{ url('/layanan/jasa-pembuatan-website') }}">Jasa Pembuatan Website Azolatekno</a> membantu merancang struktur URL yang rapi sejak awal, sehingga website Anda lebih siap bersaing di halaman pencarian Google.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
@include('tools.partials.copy-script')
<script>
(function () {
    const STOPWORDS = new Set(['yang','dan','di','ke','dari','ini','itu','untuk','dengan','pada','adalah','akan','atau','juga','tidak','ada','sudah','dalam','oleh','sebagai','karena','jika','maka','tersebut','dapat','bisa','secara','para','se','nya','yaitu','agar','saat','ketika','antara','the','a','an','of','in','on','for','to']);

    const titleEl = document.getElementById('sl-title');
    const sepEl = document.getElementById('sl-separator');
    const maxlenEl = document.getElementById('sl-maxlen');
    const stopwordsEl = document.getElementById('sl-stopwords');
    const output = document.getElementById('sl-output');
    const copyBtn = document.getElementById('sl-copy');

    function slugify() {
        const sep = sepEl.value;
        const maxLen = parseInt(maxlenEl.value, 10) || 60;
        let text = titleEl.value.normalize('NFD').replace(/[̀-ͯ]/g, '');
        text = text.toLowerCase().replace(/[^a-z0-9\s-]/g, ' ').trim();
        let parts = text.split(/[\s-]+/).filter(Boolean);

        if (stopwordsEl.checked) {
            parts = parts.filter(w => !STOPWORDS.has(w));
        }

        let slug = parts.join(sep);
        if (slug.length > maxLen) {
            slug = slug.slice(0, maxLen);
            const lastSep = slug.lastIndexOf(sep);
            if (lastSep > 0) slug = slug.slice(0, lastSep);
        }

        output.textContent = slug || 'slug-akan-tampil-di-sini';
    }

    [titleEl, sepEl, maxlenEl, stopwordsEl].forEach(el => el.addEventListener('input', slugify));
    sepEl.addEventListener('change', slugify);
    stopwordsEl.addEventListener('change', slugify);

    copyBtn.addEventListener('click', function () { azCopyText(output.textContent, copyBtn); });

    slugify();
})();
</script>
@endpush
