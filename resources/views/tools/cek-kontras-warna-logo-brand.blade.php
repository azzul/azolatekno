@extends('layouts.app')

@php
    $toolSlug = 'cek-kontras-warna-logo-brand';
    $toolName = 'Cek Kontras Warna Logo & Brand (WCAG)';
    $faqs = [
        ['q' => 'Apa itu rasio kontras WCAG?', 'a' => 'Rasio kontras adalah ukuran seberapa besar perbedaan kecerahan antara warna teks/elemen dengan warna latar belakangnya, dihitung dengan formula resmi dari Web Content Accessibility Guidelines (WCAG).'],
        ['q' => 'Berapa rasio kontras minimum yang direkomendasikan?', 'a' => 'WCAG level AA mensyaratkan minimal 4,5:1 untuk teks normal dan 3:1 untuk teks besar (di atas 18pt atau 14pt bold). Level AAA yang lebih ketat mensyaratkan 7:1 untuk teks normal.'],
        ['q' => 'Apakah ini hanya berlaku untuk teks?', 'a' => 'Prinsip yang sama juga relevan untuk logo dan elemen visual penting lainnya — kombinasi warna dengan kontras rendah membuat logo sulit dilihat, terutama bagi pengguna dengan gangguan penglihatan warna.'],
        ['q' => 'Apakah warna yang saya masukkan disimpan?', 'a' => 'Tidak, seluruh perhitungan dilakukan langsung di browser Anda.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Cek Kontras Warna Logo & Brand (WCAG)',
    'heroSubtitle' => 'Cek rasio kontras dua warna brand Anda sesuai standar aksesibilitas WCAG, penting untuk keterbacaan logo dan desain website.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-3xl p-8 sm:p-10">
        <div class="grid gap-6 sm:grid-cols-2">
            <div>
                <label class="field-label">Warna Teks / Elemen (Foreground)</label>
                <div class="mt-2 flex items-center gap-3">
                    <input type="color" id="cc-fg-picker" value="#129a57" class="h-11 w-14 cursor-pointer rounded-lg border border-ink-200">
                    <input type="text" id="cc-fg-hex" class="field-input" value="#129a57">
                </div>
            </div>
            <div>
                <label class="field-label">Warna Latar (Background)</label>
                <div class="mt-2 flex items-center gap-3">
                    <input type="color" id="cc-bg-picker" value="#ffffff" class="h-11 w-14 cursor-pointer rounded-lg border border-ink-200">
                    <input type="text" id="cc-bg-hex" class="field-input" value="#ffffff">
                </div>
            </div>
        </div>

        <div id="cc-preview" class="mt-8 flex items-center justify-center rounded-2xl border border-ink-100 p-10">
            <p id="cc-preview-text" class="text-2xl font-semibold">Azolatekno — Contoh Teks</p>
        </div>

        <div class="mt-8 flex flex-col items-center gap-2 border-t border-ink-100 pt-6 text-center">
            <p class="text-4xl font-semibold text-ink-900" id="cc-ratio">-</p>
            <p class="text-sm text-ink-500">Rasio Kontras</p>
        </div>

        <div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-4">
            <div class="rounded-xl bg-ink-50 p-3 text-center">
                <p class="text-xs text-ink-500">AA Teks Normal</p>
                <p class="mt-1 text-sm font-semibold" id="cc-aa-normal">-</p>
            </div>
            <div class="rounded-xl bg-ink-50 p-3 text-center">
                <p class="text-xs text-ink-500">AA Teks Besar</p>
                <p class="mt-1 text-sm font-semibold" id="cc-aa-large">-</p>
            </div>
            <div class="rounded-xl bg-ink-50 p-3 text-center">
                <p class="text-xs text-ink-500">AAA Teks Normal</p>
                <p class="mt-1 text-sm font-semibold" id="cc-aaa-normal">-</p>
            </div>
            <div class="rounded-xl bg-ink-50 p-3 text-center">
                <p class="text-xs text-ink-500">AAA Teks Besar</p>
                <p class="mt-1 text-sm font-semibold" id="cc-aaa-large">-</p>
            </div>
        </div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Kenapa Kontras Warna Penting untuk Brand?</h2>
        <p>Kombinasi warna dengan kontras rendah membuat logo dan teks brand Anda sulit terbaca, terutama di layar mobile dengan kecerahan rendah atau bagi pengguna dengan gangguan penglihatan warna (color blindness). Ini berpengaruh langsung pada kredibilitas dan pengalaman pengguna.</p>

        <h3>Tips Memilih Kombinasi Warna Brand</h3>
        <ul>
            <li>Selalu cek kontras warna utama logo terhadap latar putih maupun gelap</li>
            <li>Untuk teks di website, usahakan minimal memenuhi standar AA (4,5:1)</li>
            <li>Hindari kombinasi warna senada dengan kecerahan yang mirip (misal hijau muda di atas hijau tua)</li>
        </ul>

        <h3>Butuh Bantuan Merancang Palet Warna Brand?</h3>
        <p>Coba juga <a href="{{ url('/tools/generator-palet-warna-branding') }}">Generator Palet Warna Branding</a> kami, atau konsultasikan langsung dengan tim <a href="{{ url('/layanan/jasa-pembuatan-website') }}">Azolatekno</a> untuk identitas brand yang lebih menyeluruh.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
<script>
(function () {
    const fgPicker = document.getElementById('cc-fg-picker');
    const fgHex = document.getElementById('cc-fg-hex');
    const bgPicker = document.getElementById('cc-bg-picker');
    const bgHex = document.getElementById('cc-bg-hex');
    const previewWrap = document.getElementById('cc-preview');
    const previewText = document.getElementById('cc-preview-text');
    const ratioEl = document.getElementById('cc-ratio');

    function hexToRgb(hex) {
        const clean = hex.replace('#', '').trim();
        if (!/^[0-9a-fA-F]{6}$/.test(clean)) return null;
        return {
            r: parseInt(clean.substring(0, 2), 16),
            g: parseInt(clean.substring(2, 4), 16),
            b: parseInt(clean.substring(4, 6), 16),
        };
    }

    function relativeLuminance(rgb) {
        const channel = function (c) {
            c = c / 255;
            return c <= 0.03928 ? c / 12.92 : Math.pow((c + 0.055) / 1.055, 2.4);
        };
        return 0.2126 * channel(rgb.r) + 0.7152 * channel(rgb.g) + 0.0722 * channel(rgb.b);
    }

    function contrastRatio(rgb1, rgb2) {
        const l1 = relativeLuminance(rgb1);
        const l2 = relativeLuminance(rgb2);
        const lighter = Math.max(l1, l2);
        const darker = Math.min(l1, l2);
        return (lighter + 0.05) / (darker + 0.05);
    }

    function badge(pass) {
        return pass
            ? '<span class="text-emerald-600">&#10003; Lolos</span>'
            : '<span class="text-red-500">&#10007; Tidak Lolos</span>';
    }

    function update() {
        const fgRgb = hexToRgb(fgHex.value);
        const bgRgb = hexToRgb(bgHex.value);
        if (!fgRgb || !bgRgb) return;

        fgPicker.value = fgHex.value.length === 7 ? fgHex.value : fgPicker.value;
        bgPicker.value = bgHex.value.length === 7 ? bgHex.value : bgPicker.value;

        previewWrap.style.backgroundColor = bgHex.value;
        previewText.style.color = fgHex.value;

        const ratio = contrastRatio(fgRgb, bgRgb);
        ratioEl.textContent = ratio.toFixed(2) + ':1';

        document.getElementById('cc-aa-normal').innerHTML = badge(ratio >= 4.5);
        document.getElementById('cc-aa-large').innerHTML = badge(ratio >= 3);
        document.getElementById('cc-aaa-normal').innerHTML = badge(ratio >= 7);
        document.getElementById('cc-aaa-large').innerHTML = badge(ratio >= 4.5);
    }

    fgPicker.addEventListener('input', function () { fgHex.value = fgPicker.value; update(); });
    bgPicker.addEventListener('input', function () { bgHex.value = bgPicker.value; update(); });
    fgHex.addEventListener('input', update);
    bgHex.addEventListener('input', update);

    update();
})();
</script>
@endpush
