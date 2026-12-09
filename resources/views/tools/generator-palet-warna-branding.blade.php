@extends('layouts.app')

@php
    $toolSlug = 'generator-palet-warna-branding';
    $toolName = 'Generator Palet Warna Branding';
    $faqs = [
        ['q' => 'Berapa warna yang idealnya digunakan dalam satu branding?', 'a' => 'Umumnya 4-5 warna sudah cukup: satu warna utama (primary), satu warna pendukung (secondary), satu warna aksen, serta warna netral terang dan gelap untuk teks dan latar.'],
        ['q' => 'Apa perbedaan skema warna komplementer, analog, dan triadik?', 'a' => 'Komplementer memakai dua warna yang berlawanan di roda warna untuk kontras kuat, analog memakai warna yang berdekatan untuk kesan harmonis, sedangkan triadik memakai tiga warna berjarak sama untuk tampilan yang seimbang namun tetap hidup.'],
        ['q' => 'Apakah palet warna ini bisa langsung dipakai untuk logo?', 'a' => 'Palet ini cocok sebagai titik awal untuk logo, website, maupun materi promosi. Namun untuk logo final, sebaiknya tetap disesuaikan dengan desainer agar mempertimbangkan keterbacaan dan skalabilitas.'],
        ['q' => 'Apakah kode warna yang dihasilkan sudah dalam format HEX?', 'a' => 'Ya, semua warna ditampilkan dalam format HEX yang bisa langsung dipakai di CSS, Canva, Figma, atau software desain lainnya.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Generator Palet Warna Branding',
    'heroSubtitle' => 'Buat palet warna yang selaras untuk kebutuhan branding, logo, dan desain website dari satu warna dasar.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-2xl p-8 sm:p-10">
        <h2 class="text-xl">Buat Palet Warna</h2>

        <div class="mt-6 space-y-5">
            <div class="flex items-center gap-4">
                <div>
                    <label class="field-label">Warna Dasar</label>
                    <input type="color" id="pw-color" class="h-12 w-20 cursor-pointer rounded-lg border border-ink-100" value="#129a57">
                </div>
                <button type="button" id="pw-random" class="btn-outline mt-6 text-sm">Acak Warna Dasar</button>
            </div>
            <div>
                <label class="field-label">Skema Warna</label>
                <select id="pw-scheme" class="field-input">
                    <option value="complementary">Komplementer (kontras kuat)</option>
                    <option value="analogous">Analog (harmonis)</option>
                    <option value="triadic">Triadik (seimbang &amp; hidup)</option>
                    <option value="monochromatic">Monokromatik (satu warna, beberapa gradasi)</option>
                </select>
            </div>
            <button type="button" id="pw-generate" class="btn-primary w-full">Buat Palet</button>
        </div>

        <div id="pw-result" class="mt-8 hidden grid grid-cols-1 gap-3 border-t border-ink-100 pt-6 sm:grid-cols-5"></div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Kenapa Konsistensi Warna Penting dalam Branding?</h2>
        <p>Warna adalah salah satu elemen yang paling cepat dikenali dari sebuah brand, bahkan sebelum orang membaca nama atau logonya. Palet warna yang konsisten di logo, website, kemasan, dan media sosial membangun kepercayaan dan membuat brand Anda lebih mudah diingat.</p>

        <h3>Cara Menggunakan Generator Palet Warna Ini</h3>
        <ul>
            <li>Pilih warna dasar sesuai karakter brand Anda, atau klik "Acak Warna Dasar"</li>
            <li>Pilih skema warna: komplementer, analog, triadik, atau monokromatik</li>
            <li>Klik "Buat Palet" untuk melihat 5 warna yang selaras beserta kode HEX-nya</li>
            <li>Klik salah satu warna untuk menyalin kode HEX-nya</li>
        </ul>

        <h3>Fungsi Setiap Warna dalam Palet</h3>
        <ul>
            <li><strong>Primary:</strong> warna utama brand, dipakai paling dominan (logo, tombol utama)</li>
            <li><strong>Secondary:</strong> warna pendukung untuk elemen sekunder</li>
            <li><strong>Accent:</strong> warna aksen untuk menarik perhatian (tombol CTA, highlight)</li>
            <li><strong>Neutral Light &amp; Dark:</strong> untuk latar belakang dan teks agar tetap nyaman dibaca</li>
        </ul>

        <h3>Butuh Logo dan Website yang Selaras dengan Palet Ini?</h3>
        <p>Palet warna paling maksimal jika diterapkan konsisten di seluruh aset visual, termasuk website. Tim <a href="{{ url('/layanan/jasa-pembuatan-website') }}">Jasa Pembuatan Website Azolatekno</a> membantu menerjemahkan identitas warna brand Anda ke dalam desain website yang profesional.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
@include('tools.partials.copy-script')
<script>
(function () {
    const el = id => document.getElementById(id);
    const colorEl = el('pw-color');
    const schemeEl = el('pw-scheme');
    const generateBtn = el('pw-generate');
    const randomBtn = el('pw-random');
    const resultWrap = el('pw-result');

    function hexToHsl(hex) {
        let r = parseInt(hex.slice(1, 3), 16) / 255;
        let g = parseInt(hex.slice(3, 5), 16) / 255;
        let b = parseInt(hex.slice(5, 7), 16) / 255;
        const max = Math.max(r, g, b), min = Math.min(r, g, b);
        let h, s, l = (max + min) / 2;
        if (max === min) { h = s = 0; }
        else {
            const d = max - min;
            s = l > 0.5 ? d / (2 - max - min) : d / (max + min);
            switch (max) {
                case r: h = (g - b) / d + (g < b ? 6 : 0); break;
                case g: h = (b - r) / d + 2; break;
                default: h = (r - g) / d + 4;
            }
            h *= 60;
        }
        return { h, s: s * 100, l: l * 100 };
    }

    function hslToHex(h, s, l) {
        h = ((h % 360) + 360) % 360;
        s = Math.min(100, Math.max(0, s)) / 100;
        l = Math.min(100, Math.max(0, l)) / 100;
        const c = (1 - Math.abs(2 * l - 1)) * s;
        const x = c * (1 - Math.abs((h / 60) % 2 - 1));
        const m = l - c / 2;
        let r, g, b;
        if (h < 60) { r = c; g = x; b = 0; }
        else if (h < 120) { r = x; g = c; b = 0; }
        else if (h < 180) { r = 0; g = c; b = x; }
        else if (h < 240) { r = 0; g = x; b = c; }
        else if (h < 300) { r = x; g = 0; b = c; }
        else { r = c; g = 0; b = x; }
        const toHex = v => Math.round((v + m) * 255).toString(16).padStart(2, '0');
        return '#' + toHex(r) + toHex(g) + toHex(b);
    }

    function buildPalette(baseHex, scheme) {
        const { h, s, l } = hexToHsl(baseHex);
        let secondaryH, accentH;
        if (scheme === 'complementary') { secondaryH = h + 180; accentH = h + 150; }
        else if (scheme === 'analogous') { secondaryH = h + 30; accentH = h - 30; }
        else if (scheme === 'triadic') { secondaryH = h + 120; accentH = h + 240; }
        else { secondaryH = h; accentH = h; }

        const secondary = scheme === 'monochromatic' ? hslToHex(h, s, Math.min(l + 20, 85)) : hslToHex(secondaryH, s, l);
        const accent = scheme === 'monochromatic' ? hslToHex(h, s, Math.max(l - 20, 15)) : hslToHex(accentH, Math.max(s - 10, 20), l);
        const neutralLight = hslToHex(h, Math.max(s * 0.15, 5), 94);
        const neutralDark = hslToHex(h, Math.max(s * 0.2, 10), 16);

        return [
            { label: 'Primary', hex: baseHex },
            { label: 'Secondary', hex: secondary },
            { label: 'Accent', hex: accent },
            { label: 'Neutral Light', hex: neutralLight },
            { label: 'Neutral Dark', hex: neutralDark },
        ];
    }

    function render() {
        const palette = buildPalette(colorEl.value, schemeEl.value);
        resultWrap.innerHTML = palette.map(c => `
            <button type="button" class="pw-swatch overflow-hidden rounded-2xl border border-ink-100 text-left">
                <span class="block h-20 w-full" style="background:${c.hex}"></span>
                <span class="block px-3 py-2 text-xs">
                    <span class="block font-semibold text-ink-900">${c.label}</span>
                    <span class="text-ink-500">${c.hex}</span>
                </span>
            </button>
        `).join('');
        resultWrap.classList.remove('hidden');
        resultWrap.querySelectorAll('.pw-swatch').forEach((btn, i) => {
            btn.addEventListener('click', function () { azCopyText(palette[i].hex, btn); });
        });
    }

    randomBtn.addEventListener('click', function () {
        const randomHex = '#' + Math.floor(Math.random() * 0xffffff).toString(16).padStart(6, '0');
        colorEl.value = randomHex;
        render();
    });

    generateBtn.addEventListener('click', render);
    schemeEl.addEventListener('change', render);

    render();
})();
</script>
@endpush
