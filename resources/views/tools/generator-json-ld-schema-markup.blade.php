@extends('layouts.app')

@php
    $toolSlug = 'generator-json-ld-schema-markup';
    $toolName = 'JSON-LD Schema Markup Generator';
    $faqs = [
        ['q' => 'Apa itu JSON-LD schema markup?', 'a' => 'JSON-LD adalah format structured data yang ditulis dalam sintaks JSON dan disisipkan ke halaman website, membantu Google dan platform AI memahami konten halaman secara lebih terstruktur.'],
        ['q' => 'Kenapa FAQ schema penting untuk AIO?', 'a' => 'Format tanya-jawab pada FAQ schema sangat disukai AI Overview, ChatGPT, dan Perplexity karena jawabannya sudah terstruktur dan mudah dikutip langsung sebagai jawaban.'],
        ['q' => 'Di mana kode JSON-LD ini harus ditempatkan?', 'a' => 'Tempelkan kode yang dihasilkan di dalam tag <script type="application/ld+json"> pada bagian <head> atau sebelum tag penutup </body> halaman website Anda.'],
        ['q' => 'Apakah saya perlu memvalidasi schema setelah dipasang?', 'a' => 'Sangat disarankan. Gunakan Rich Results Test dari Google untuk memastikan schema yang dipasang valid dan berpotensi memunculkan rich snippet di hasil pencarian.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'JSON-LD Schema Markup Generator',
    'heroSubtitle' => 'Buat structured data FAQPage, LocalBusiness, Article, atau Product tanpa perlu menulis kode JSON secara manual.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-3xl p-8 sm:p-10">
        <h2 class="text-xl">Buat Schema Markup</h2>

        <div class="mt-6">
            <label class="field-label">Jenis Schema</label>
            <select id="js-type" class="field-input">
                <option value="faq">FAQPage</option>
                <option value="localbusiness">LocalBusiness</option>
                <option value="article">Article</option>
                <option value="product">Product</option>
            </select>
        </div>

        {{-- FAQ fields --}}
        <div id="js-faq-fields" class="mt-6 space-y-4">
            <label class="field-label">Daftar Pertanyaan &amp; Jawaban</label>
            <div id="js-faq-rows" class="space-y-3"></div>
            <button type="button" id="js-faq-add" class="btn-outline text-sm">+ Tambah Pertanyaan</button>
        </div>

        {{-- LocalBusiness fields --}}
        <div id="js-lb-fields" class="mt-6 hidden space-y-4">
            <input type="text" id="lb-name" class="field-input" placeholder="Nama Usaha">
            <textarea id="lb-desc" rows="2" class="field-input" placeholder="Deskripsi singkat usaha"></textarea>
            <input type="text" id="lb-address" class="field-input" placeholder="Alamat Lengkap (Jalan, No.)">
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                <input type="text" id="lb-city" class="field-input" placeholder="Kota">
                <input type="text" id="lb-region" class="field-input" placeholder="Provinsi">
                <input type="text" id="lb-postal" class="field-input" placeholder="Kode Pos">
            </div>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <input type="text" id="lb-phone" class="field-input" placeholder="Nomor Telepon (+62...)">
                <input type="text" id="lb-url" class="field-input" placeholder="URL Website">
            </div>
        </div>

        {{-- Article fields --}}
        <div id="js-article-fields" class="mt-6 hidden space-y-4">
            <input type="text" id="ar-headline" class="field-input" placeholder="Judul Artikel">
            <textarea id="ar-desc" rows="2" class="field-input" placeholder="Ringkasan artikel"></textarea>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <input type="text" id="ar-author" class="field-input" placeholder="Nama Penulis">
                <input type="date" id="ar-date" class="field-input">
            </div>
            <input type="text" id="ar-image" class="field-input" placeholder="URL Gambar Utama">
            <input type="text" id="ar-url" class="field-input" placeholder="URL Artikel">
        </div>

        {{-- Product fields --}}
        <div id="js-product-fields" class="mt-6 hidden space-y-4">
            <input type="text" id="pr-name" class="field-input" placeholder="Nama Produk/Layanan">
            <textarea id="pr-desc" rows="2" class="field-input" placeholder="Deskripsi produk/layanan"></textarea>
            <input type="text" id="pr-image" class="field-input" placeholder="URL Gambar Produk">
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                <input type="number" id="pr-price" class="field-input" placeholder="Harga (angka saja)">
                <input type="text" id="pr-currency" class="field-input" placeholder="Mata Uang" value="IDR">
                <select id="pr-availability" class="field-input">
                    <option value="https://schema.org/InStock">Tersedia</option>
                    <option value="https://schema.org/OutOfStock">Habis</option>
                </select>
            </div>
            <input type="text" id="pr-url" class="field-input" placeholder="URL Halaman Produk">
        </div>

        <div class="mt-8 border-t border-ink-100 pt-6">
            <h3 class="text-sm font-semibold text-ink-900">Hasil Kode JSON-LD</h3>
            <pre id="js-output" class="mt-3 max-h-96 overflow-auto rounded-2xl bg-ink-950 p-5 text-xs leading-relaxed text-white"></pre>
            <button type="button" id="js-copy" class="btn-outline mt-4 text-sm">Salin Kode</button>
        </div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Apa itu Structured Data (Schema Markup)?</h2>
        <p>Structured data adalah kode tambahan berformat standar (paling umum JSON-LD) yang membantu mesin pencari dan platform AI memahami konteks sebuah halaman secara lebih presisi &mdash; misalnya membedakan mana yang merupakan pertanyaan-jawaban, mana yang alamat usaha, atau mana yang harga produk.</p>
        <p>Selain berpotensi memunculkan rich snippet di Google (bintang rating, FAQ dropdown, dsb), structured data juga menjadi salah satu sinyal penting untuk <strong>AIO (AI/Answer Engine Optimization)</strong> karena format datanya mudah "dibaca" oleh sistem AI seperti Google AI Overview.</p>

        <h3>Cara Menggunakan Generator Ini</h3>
        <ul>
            <li>Pilih jenis schema yang sesuai kebutuhan halaman Anda</li>
            <li>Isi kolom-kolom yang tersedia sesuai jenis schema tersebut</li>
            <li>Salin kode JSON-LD yang dihasilkan</li>
            <li>Tempelkan ke dalam tag <code>&lt;script type="application/ld+json"&gt;</code> di halaman website Anda</li>
            <li>Validasi hasilnya menggunakan Rich Results Test dari Google</li>
        </ul>

        <h3>Kapan Menggunakan Masing-masing Schema?</h3>
        <ul>
            <li><strong>FAQPage:</strong> untuk bagian tanya-jawab di halaman layanan, produk, atau blog</li>
            <li><strong>LocalBusiness:</strong> untuk halaman kontak/tentang kami agar informasi usaha lokal Anda terbaca jelas oleh Google</li>
            <li><strong>Article:</strong> untuk halaman blog/artikel</li>
            <li><strong>Product:</strong> untuk halaman produk atau paket layanan dengan harga</li>
        </ul>

        <h3>Butuh Implementasi Structured Data Menyeluruh?</h3>
        <p>Idealnya structured data terpasang otomatis di setiap halaman, bukan ditempel manual satu per satu. Tim <a href="{{ url('/layanan/jasa-seo-google-ai') }}">Jasa SEO Google &amp; AI Azolatekno</a> membantu memasang structured data secara menyeluruh dan konsisten di seluruh halaman website Anda.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
@include('tools.partials.copy-script')
<script>
(function () {
    const typeEl = document.getElementById('js-type');
    const sections = {
        faq: document.getElementById('js-faq-fields'),
        localbusiness: document.getElementById('js-lb-fields'),
        article: document.getElementById('js-article-fields'),
        product: document.getElementById('js-product-fields'),
    };
    const output = document.getElementById('js-output');
    const copyBtn = document.getElementById('js-copy');
    const faqRows = document.getElementById('js-faq-rows');
    const faqAddBtn = document.getElementById('js-faq-add');

    function addFaqRow(q, a) {
        const row = document.createElement('div');
        row.className = 'js-faq-row space-y-2 rounded-2xl bg-ink-50 p-4';
        row.innerHTML = `
            <input type="text" class="field-input js-faq-q" placeholder="Pertanyaan" value="${(q || '').replace(/"/g, '&quot;')}">
            <textarea rows="2" class="field-input js-faq-a" placeholder="Jawaban">${a || ''}</textarea>
            <button type="button" class="btn-outline js-faq-remove text-sm">Hapus</button>
        `;
        row.querySelectorAll('input, textarea').forEach(el => el.addEventListener('input', render));
        row.querySelector('.js-faq-remove').addEventListener('click', function () { row.remove(); render(); });
        faqRows.appendChild(row);
    }
    faqAddBtn.addEventListener('click', function () { addFaqRow('', ''); render(); });

    function switchType() {
        Object.keys(sections).forEach(key => {
            sections[key].classList.toggle('hidden', key !== typeEl.value);
        });
        render();
    }
    typeEl.addEventListener('change', switchType);

    function render() {
        let obj = {};
        const type = typeEl.value;

        if (type === 'faq') {
            const items = Array.from(faqRows.querySelectorAll('.js-faq-row'))
                .map(r => ({ q: r.querySelector('.js-faq-q').value.trim(), a: r.querySelector('.js-faq-a').value.trim() }))
                .filter(i => i.q && i.a);
            obj = {
                '@context': 'https://schema.org',
                '@type': 'FAQPage',
                'mainEntity': items.map(i => ({
                    '@type': 'Question',
                    'name': i.q,
                    'acceptedAnswer': { '@type': 'Answer', 'text': i.a },
                })),
            };
        } else if (type === 'localbusiness') {
            obj = {
                '@context': 'https://schema.org',
                '@type': 'LocalBusiness',
                'name': val('lb-name'),
                'description': val('lb-desc'),
                'address': {
                    '@type': 'PostalAddress',
                    'streetAddress': val('lb-address'),
                    'addressLocality': val('lb-city'),
                    'addressRegion': val('lb-region'),
                    'postalCode': val('lb-postal'),
                    'addressCountry': 'ID',
                },
                'telephone': val('lb-phone'),
                'url': val('lb-url'),
            };
        } else if (type === 'article') {
            obj = {
                '@context': 'https://schema.org',
                '@type': 'Article',
                'headline': val('ar-headline'),
                'description': val('ar-desc'),
                'author': { '@type': 'Person', 'name': val('ar-author') },
                'datePublished': val('ar-date'),
                'image': val('ar-image'),
                'mainEntityOfPage': val('ar-url'),
            };
        } else if (type === 'product') {
            obj = {
                '@context': 'https://schema.org',
                '@type': 'Product',
                'name': val('pr-name'),
                'description': val('pr-desc'),
                'image': val('pr-image'),
                'offers': {
                    '@type': 'Offer',
                    'price': val('pr-price'),
                    'priceCurrency': val('pr-currency') || 'IDR',
                    'availability': val('pr-availability'),
                    'url': val('pr-url'),
                },
            };
        }

        output.textContent = '<script type="application/ld+json">\n' + JSON.stringify(obj, null, 2) + '\n<' + '/script>';
    }

    function val(id) {
        const el = document.getElementById(id);
        return el ? el.value.trim() : '';
    }

    document.querySelectorAll('#js-lb-fields input, #js-lb-fields textarea, #js-article-fields input, #js-article-fields textarea, #js-product-fields input, #js-product-fields textarea, #js-product-fields select')
        .forEach(el => el.addEventListener('input', render));

    copyBtn.addEventListener('click', function () { azCopyText(output.textContent, copyBtn); });

    addFaqRow('Apa itu ' + 'layanan Anda?', 'Jawaban singkat dan jelas di sini.');
    switchType();
})();
</script>
@endpush
