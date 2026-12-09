@extends('layouts.app')

@php
    $toolSlug = 'font-pairing-generator-branding';
    $toolName = 'Font Pairing Generator untuk Branding';
    $faqs = [
        ['q' => 'Apakah font ini gratis dipakai untuk logo dan website?', 'a' => 'Ya, semua font di sini berasal dari Google Fonts dan gratis dipakai untuk kebutuhan komersial, termasuk logo, branding, dan website bisnis.'],
        ['q' => 'Bagaimana cara memilih kombinasi font yang baik?', 'a' => 'Umumnya kombinasikan satu font dengan karakter kuat untuk judul (display/serif) dan satu font yang mudah dibaca untuk body text (sans-serif), agar ada kontras tapi tetap harmonis.'],
        ['q' => 'Bagaimana cara pakai font ini di website saya?', 'a' => 'Setelah menemukan kombinasi yang cocok, tambahkan link Google Fonts ke halaman HTML Anda, lalu terapkan font-family sesuai nama font pada CSS.'],
        ['q' => 'Apakah preview ini real-time?', 'a' => 'Ya, font benar-benar dimuat langsung dari Google Fonts sehingga preview yang Anda lihat sama persis dengan hasil akhirnya.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Font Pairing Generator untuk Branding',
    'heroSubtitle' => 'Coba kombinasi font judul dan body text dari Google Fonts secara langsung untuk kebutuhan branding dan desain website.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-3xl p-8 sm:p-10">
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="field-label">Font Judul</label>
                <select id="fp-heading" class="field-input"></select>
            </div>
            <div>
                <label class="field-label">Font Body Text</label>
                <select id="fp-body" class="field-input"></select>
            </div>
        </div>
        <button id="fp-random" type="button" class="btn-outline mt-4 w-full">Acak Kombinasi</button>

        <div class="mt-8 rounded-2xl border border-ink-100 bg-white p-8">
            <p id="fp-preview-heading" class="text-3xl text-ink-900">Nama Brand Anda</p>
            <p id="fp-preview-body" class="mt-3 text-sm leading-relaxed text-ink-600">Ini contoh body text untuk melihat bagaimana kombinasi font ini terlihat pada paragraf deskripsi produk, artikel blog, atau bio media sosial bisnis Anda. Pastikan tetap nyaman dibaca dalam ukuran normal.</p>
        </div>

        <div id="fp-code" class="mt-6 rounded-xl bg-ink-900 p-4 font-mono text-xs text-ink-100"></div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Kenapa Pemilihan Font Penting untuk Branding?</h2>
        <p>Font adalah bagian dari identitas visual brand yang sering diremehkan. Kombinasi font yang tepat membangun kesan profesional, sementara kombinasi yang salah bisa membuat brand terlihat tidak konsisten atau kurang meyakinkan.</p>

        <h3>Butuh Identitas Brand yang Lebih Menyeluruh?</h3>
        <p>Selain font, warna dan elemen visual lain juga penting. Coba juga <a href="{{ url('/tools/generator-palet-warna-branding') }}">Generator Palet Warna Branding</a>, atau konsultasikan kebutuhan branding lengkap Anda dengan tim <a href="{{ url('/layanan/jasa-pembuatan-website') }}">Azolatekno</a>.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
<script>
(function () {
    const FONTS = [
        { name: 'Inter', cat: 'Sans Serif' },
        { name: 'Roboto', cat: 'Sans Serif' },
        { name: 'Open Sans', cat: 'Sans Serif' },
        { name: 'Lato', cat: 'Sans Serif' },
        { name: 'Montserrat', cat: 'Sans Serif' },
        { name: 'Poppins', cat: 'Sans Serif' },
        { name: 'Nunito', cat: 'Sans Serif' },
        { name: 'Work Sans', cat: 'Sans Serif' },
        { name: 'Manrope', cat: 'Sans Serif' },
        { name: 'Plus Jakarta Sans', cat: 'Sans Serif' },
        { name: 'Playfair Display', cat: 'Serif' },
        { name: 'Merriweather', cat: 'Serif' },
        { name: 'Lora', cat: 'Serif' },
        { name: 'PT Serif', cat: 'Serif' },
        { name: 'Source Serif Pro', cat: 'Serif' },
        { name: 'Crimson Text', cat: 'Serif' },
        { name: 'Bebas Neue', cat: 'Display' },
        { name: 'Oswald', cat: 'Display' },
        { name: 'Abril Fatface', cat: 'Display' },
        { name: 'Righteous', cat: 'Display' },
        { name: 'Pacifico', cat: 'Display' },
        { name: 'JetBrains Mono', cat: 'Monospace' },
        { name: 'Source Code Pro', cat: 'Monospace' },
        { name: 'IBM Plex Mono', cat: 'Monospace' },
    ];

    const headingEl = document.getElementById('fp-heading');
    const bodyEl = document.getElementById('fp-body');
    const randomBtn = document.getElementById('fp-random');
    const previewHeading = document.getElementById('fp-preview-heading');
    const previewBody = document.getElementById('fp-preview-body');
    const codeEl = document.getElementById('fp-code');

    let groupsHtml = '';
    ['Display', 'Serif', 'Sans Serif', 'Monospace'].forEach(function (cat) {
        groupsHtml += '<optgroup label="' + cat + '">';
        FONTS.filter(function (f) { return f.cat === cat; }).forEach(function (f) {
            groupsHtml += '<option value="' + f.name + '">' + f.name + '</option>';
        });
        groupsHtml += '</optgroup>';
    });
    headingEl.innerHTML = groupsHtml;
    bodyEl.innerHTML = groupsHtml;
    headingEl.value = 'Playfair Display';
    bodyEl.value = 'Inter';

    const loadedFonts = new Set();
    function loadFont(name) {
        if (loadedFonts.has(name)) return;
        loadedFonts.add(name);
        const link = document.createElement('link');
        link.rel = 'stylesheet';
        link.href = 'https://fonts.googleapis.com/css2?family=' + name.replace(/ /g, '+') + ':wght@400;600;700&display=swap';
        document.head.appendChild(link);
    }

    function applyPreview() {
        const heading = headingEl.value;
        const body = bodyEl.value;
        loadFont(heading);
        loadFont(body);

        previewHeading.style.fontFamily = "'" + heading + "', sans-serif";
        previewBody.style.fontFamily = "'" + body + "', sans-serif";

        codeEl.textContent =
            '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=' + heading.replace(/ /g, '+') + ':wght@700&family=' + body.replace(/ /g, '+') + ':wght@400;600&display=swap">\n\n' +
            'h1, h2, h3 { font-family: \'' + heading + '\', sans-serif; }\n' +
            'body, p { font-family: \'' + body + '\', sans-serif; }';
    }

    randomBtn.addEventListener('click', function () {
        const displayLike = FONTS.filter(function (f) { return f.cat === 'Display' || f.cat === 'Serif'; });
        const sansLike = FONTS.filter(function (f) { return f.cat === 'Sans Serif'; });
        headingEl.value = displayLike[Math.floor(Math.random() * displayLike.length)].name;
        bodyEl.value = sansLike[Math.floor(Math.random() * sansLike.length)].name;
        applyPreview();
    });

    headingEl.addEventListener('change', applyPreview);
    bodyEl.addEventListener('change', applyPreview);

    applyPreview();
})();
</script>
@endpush
