@extends('layouts.app')

@php
    $toolSlug = 'terbilang-rupiah';
    $toolName = 'Terbilang Rupiah';
    $faqs = [
        ['q' => 'Apa itu terbilang?', 'a' => 'Terbilang adalah penulisan angka dengan huruf, misalnya 1.250.000 menjadi "satu juta dua ratus lima puluh ribu rupiah". Penulisan ini lazim di kuitansi, invoice, dan surat perjanjian untuk mencegah salah baca atau perubahan angka.'],
        ['q' => 'Format angka apa yang diterima?', 'a' => 'Angka biasa seperti 1500000, atau format Indonesia dengan titik pemisah ribuan dan koma desimal seperti 1.500.000,50. Awalan Rp dan spasi diabaikan otomatis.'],
        ['q' => 'Sampai berapa besar angka yang didukung?', 'a' => 'Sampai 18 digit, atau ratusan kuadriliun. Angka sebesar itu tetap dibaca dengan satuan ribu, juta, miliar, dan triliun.'],
        ['q' => 'Apakah angka saya disimpan?', 'a' => 'Tidak. Perhitungan berjalan di browser Anda dan tidak ada data yang dikirim ke server.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Terbilang Rupiah',
    'heroSubtitle' => 'Ubah angka menjadi tulisan huruf berbahasa Indonesia untuk kuitansi, invoice, dan surat perjanjian.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-3xl p-8 sm:p-10">
        <label for="tb-input" class="field-label">Masukkan angka</label>
        <input type="text" id="tb-input" inputmode="decimal" class="field-input text-lg" placeholder="cth: 1.250.000" autocomplete="off">
        <div class="mt-4 flex flex-wrap gap-5 text-sm text-ink-600">
            <label class="flex items-center gap-2"><input type="checkbox" id="tb-rupiah" checked> Tambahkan kata "rupiah"</label>
            <label class="flex items-center gap-2"><input type="checkbox" id="tb-caps" checked> Huruf besar di awal</label>
        </div>

        <div id="tb-result" class="mt-8 hidden rounded-2xl bg-brand-50 p-6">
            <p id="tb-number" class="text-sm text-ink-500"></p>
            <p id="tb-words" class="mt-2 break-words text-xl font-semibold text-brand-700"></p>
            <button id="tb-copy" type="button" class="btn-primary mt-5">Salin teks</button>
        </div>
        <p id="tb-error" class="mt-4 hidden text-sm text-red-600"></p>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Kenapa nominal ditulis dengan huruf?</h2>
        <p>Angka mudah diubah atau salah dibaca, sedangkan tulisan huruf lebih sulit dimanipulasi. Karena itu kuitansi, invoice, dan perjanjian biasanya mencantumkan nominal dalam angka sekaligus terbilang.</p>

        <h3>Aturan penulisan yang dipakai</h3>
        <ul>
            <li>11 ditulis "sebelas", 100 ditulis "seratus", dan 1.000 ditulis "seribu"</li>
            <li>Angka lain memakai "satu juta", "satu miliar", dan seterusnya</li>
            <li>Bagian desimal dibaca per angka setelah kata "koma"</li>
        </ul>

        <h3>Butuh dokumen bisnis yang rapi?</h3>
        <p>Buat dokumen lengkapnya lewat <a href="{{ url('/tools/invoice-generator-online-gratis-pdf') }}">Invoice Generator</a> atau <a href="{{ url('/tools/quotation-penawaran-harga-online-gratis') }}">Quotation Online</a> kami, atau bangun sistem usaha profesional lewat <a href="{{ url('/layanan/paket-web-hosting-seo') }}">Paket Web + Hosting + SEO</a> dari Azolatekno.</p>
    </article>

    @include('tools.partials.promo-layanan-banner')

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
@include('tools.partials.copy-script')
<script>
(function () {
    const SATUAN = ['', 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'delapan', 'sembilan', 'sepuluh', 'sebelas'];
    const DIGIT = ['nol', 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'delapan', 'sembilan'];
    const UNITS = [[10n ** 12n, 'triliun'], [10n ** 9n, 'miliar'], [10n ** 6n, 'juta'], [1000n, 'ribu']];

    function say(n) {
        if (n < 12n) return SATUAN[Number(n)];
        if (n < 20n) return SATUAN[Number(n - 10n)] + ' belas';
        if (n < 100n) { const r = n % 10n; return SATUAN[Number(n / 10n)] + ' puluh' + (r ? ' ' + SATUAN[Number(r)] : ''); }
        if (n < 200n) return 'seratus' + (n > 100n ? ' ' + say(n - 100n) : '');
        if (n < 1000n) { const r = n % 100n; return SATUAN[Number(n / 100n)] + ' ratus' + (r ? ' ' + say(r) : ''); }
        if (n < 2000n) return 'seribu' + (n > 1000n ? ' ' + say(n - 1000n) : '');
        for (const [v, name] of UNITS) {
            if (n >= v) { const r = n % v; return say(n / v) + ' ' + name + (r ? ' ' + say(r) : ''); }
        }
        return '';
    }

    function parse(raw) {
        let s = raw.replace(/rp\.?/ig, '').replace(/\s+/g, '');
        let neg = false;
        if (s.startsWith('-')) { neg = true; s = s.slice(1); }
        if (!s) return null;

        let intPart, decPart = '';
        if (s.includes(',')) {
            const i = s.lastIndexOf(',');
            intPart = s.slice(0, i).replace(/\./g, '');
            decPart = s.slice(i + 1);
        } else if (/^\d{1,3}(\.\d{3})+$/.test(s)) {
            intPart = s.replace(/\./g, '');
        } else if ((s.match(/\./g) || []).length === 1) {
            const i = s.indexOf('.');
            intPart = s.slice(0, i);
            decPart = s.slice(i + 1);
        } else {
            intPart = s;
        }
        if (!/^\d+$/.test(intPart || '0') || (decPart && !/^\d+$/.test(decPart))) return null;
        intPart = intPart.replace(/^0+(?=\d)/, '') || '0';
        if (intPart.length > 18) return { tooLong: true };
        return { neg: neg, int: BigInt(intPart), intStr: intPart, dec: decPart };
    }

    function toWords(p, withRupiah, caps) {
        let words = p.int === 0n ? 'nol' : say(p.int);
        if (p.dec && /[1-9]/.test(p.dec)) {
            words += ' koma ' + p.dec.replace(/0+$/, '').split('').map(function (d) { return DIGIT[Number(d)]; }).join(' ');
        }
        if (p.neg && (p.int !== 0n || /[1-9]/.test(p.dec))) words = 'minus ' + words;
        if (withRupiah) words += ' rupiah';
        return caps ? words.charAt(0).toUpperCase() + words.slice(1) : words;
    }

    const inputEl = document.getElementById('tb-input');
    const resultEl = document.getElementById('tb-result');
    const errorEl = document.getElementById('tb-error');

    function update() {
        const raw = inputEl.value.trim();
        errorEl.classList.add('hidden');
        if (!raw) { resultEl.classList.add('hidden'); return; }

        const p = parse(raw);
        if (!p || p.tooLong) {
            resultEl.classList.add('hidden');
            errorEl.textContent = p && p.tooLong ? 'Angka terlalu besar, maksimal 18 digit.' : 'Format angka tidak dikenali. Contoh: 1.250.000 atau 1500000,50.';
            errorEl.classList.remove('hidden');
            return;
        }
        document.getElementById('tb-number').textContent = (p.neg ? '-' : '') + 'Rp' + p.int.toLocaleString('id-ID') + (p.dec ? ',' + p.dec : '');
        document.getElementById('tb-words').textContent = toWords(p, document.getElementById('tb-rupiah').checked, document.getElementById('tb-caps').checked);
        resultEl.classList.remove('hidden');
    }

    ['input', 'change'].forEach(function (ev) {
        inputEl.addEventListener(ev, update);
        document.getElementById('tb-rupiah').addEventListener(ev, update);
        document.getElementById('tb-caps').addEventListener(ev, update);
    });
    document.getElementById('tb-copy').addEventListener('click', function () {
        azCopyText(document.getElementById('tb-words').textContent, document.getElementById('tb-copy'));
    });
})();
</script>
@endpush
