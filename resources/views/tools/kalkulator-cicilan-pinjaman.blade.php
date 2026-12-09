@extends('layouts.app')

@php
    $toolSlug = 'kalkulator-cicilan-pinjaman';
    $toolName = 'Kalkulator Cicilan Pinjaman';
    $faqs = [
        ['q' => 'Apa beda bunga flat dan bunga anuitas?', 'a' => 'Bunga flat dihitung dari pokok awal untuk seluruh tenor sehingga cicilan tetap sama, tetapi bunga efektifnya lebih tinggi. Bunga anuitas dihitung dari sisa pokok tiap bulan, cicilan tetap sama, dengan porsi bunga mengecil dan porsi pokok membesar seiring waktu.'],
        ['q' => 'Rumus apa yang dipakai?', 'a' => 'Anuitas memakai cicilan = pokok x r / (1 - (1 + r)^-n) dengan r bunga per bulan dan n jumlah bulan. Flat memakai (pokok + pokok x bunga per tahun x tahun) dibagi jumlah bulan.'],
        ['q' => 'Apakah hasilnya sama dengan penawaran bank?', 'a' => 'Belum tentu. Bank bisa menambah biaya provisi, administrasi, dan asuransi. Hasil di sini adalah estimasi cicilan pokok dan bunga murni.'],
        ['q' => 'Kenapa cicilan flat terlihat lebih murah?', 'a' => 'Karena bunga flat tampak kecil, padahal bunga dihitung dari pokok awal terus menerus. Bandingkan total bunga kedua metode di bawah untuk melihat selisihnya.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Kalkulator Cicilan Pinjaman',
    'heroSubtitle' => 'Hitung cicilan bulanan, total bunga, dan jadwal angsuran dengan metode anuitas atau flat.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-3xl p-8 sm:p-10">
        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="ci-pokok" class="field-label">Pokok pinjaman (Rp)</label>
                <input type="number" id="ci-pokok" class="field-input" min="0" placeholder="cth: 50000000">
            </div>
            <div>
                <label for="ci-bunga" class="field-label">Bunga per tahun (%)</label>
                <input type="number" id="ci-bunga" class="field-input" min="0" step="0.1" placeholder="cth: 12">
            </div>
            <div>
                <label for="ci-tenor" class="field-label">Tenor (bulan)</label>
                <input type="number" id="ci-tenor" class="field-input" min="1" step="1" placeholder="cth: 24">
            </div>
            <div>
                <label for="ci-metode" class="field-label">Metode bunga</label>
                <select id="ci-metode" class="field-input">
                    <option value="anuitas">Anuitas (bunga dari sisa pokok)</option>
                    <option value="flat">Flat (bunga dari pokok awal)</option>
                </select>
            </div>
        </div>

        <div id="ci-result" class="mt-8 hidden border-t border-ink-100 pt-6">
            <div class="grid gap-4 sm:grid-cols-3">
                <div class="rounded-2xl bg-brand-50 p-4 text-center"><p id="ci-cicilan" class="text-xl font-semibold text-brand-700">Rp0</p><p class="text-xs text-ink-500">Cicilan per bulan</p></div>
                <div class="rounded-2xl bg-ink-50 p-4 text-center"><p id="ci-bunga-total" class="text-lg font-semibold text-ink-900">Rp0</p><p class="text-xs text-ink-500">Total bunga</p></div>
                <div class="rounded-2xl bg-ink-50 p-4 text-center"><p id="ci-total" class="text-lg font-semibold text-ink-900">Rp0</p><p class="text-xs text-ink-500">Total pembayaran</p></div>
            </div>
            <p id="ci-compare" class="mt-4 text-center text-xs text-ink-500"></p>
            <div class="mt-6 overflow-x-auto">
                <table class="w-full min-w-[420px] text-right text-sm">
                    <thead><tr class="border-b border-ink-100 text-ink-500"><th class="py-2 text-left">Bulan</th><th class="py-2">Cicilan</th><th class="py-2">Pokok</th><th class="py-2">Bunga</th><th class="py-2">Sisa</th></tr></thead>
                    <tbody id="ci-rows" class="divide-y divide-ink-100"></tbody>
                </table>
            </div>
            <button id="ci-more" type="button" class="btn-outline mt-4 hidden w-full">Tampilkan semua bulan</button>
        </div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Kenapa menghitung cicilan sebelum meminjam?</h2>
        <p>Cicilan yang terasa ringan bisa menyembunyikan total bunga yang besar. Dengan membandingkan metode flat dan anuitas, Anda tahu berapa sebenarnya biaya pinjaman dan apakah arus kas usaha sanggup menanggungnya.</p>

        <h3>Tips sebelum mengajukan pinjaman usaha</h3>
        <ul>
            <li>Pastikan cicilan tidak melebihi sepertiga dari penghasilan bersih bulanan</li>
            <li>Tanyakan semua biaya di luar bunga, seperti provisi dan asuransi</li>
            <li>Cek titik impas usaha lewat <a href="{{ url('/tools/kalkulator-bep-titik-impas') }}">Kalkulator BEP</a> sebelum menambah beban cicilan</li>
        </ul>

        <h3>Butuh website atau toko online untuk menambah penghasilan?</h3>
        <p>Lihat <a href="{{ url('/jasa-pembuatan-website-toko-online') }}">jasa pembuatan website toko online Azolatekno</a>.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
<script>
(function () {
    const $ = function (id) { return document.getElementById(id); };
    const rp = function (n) { return 'Rp' + Math.round(n).toLocaleString('id-ID'); };
    let showAll = false;

    function schedule(p, annual, n, method) {
        const rows = [];
        if (method === 'flat') {
            const interest = p * (annual / 100) * (n / 12);
            const pay = (p + interest) / n;
            let rest = p;
            for (let m = 1; m <= n; m++) {
                const pokok = p / n, bunga = interest / n;
                rest -= pokok;
                rows.push({ m: m, pay: pay, pokok: pokok, bunga: bunga, rest: Math.max(0, rest) });
            }
            return { pay: pay, total: p + interest, interest: interest, rows: rows };
        }
        const r = annual / 100 / 12;
        const pay = r === 0 ? p / n : p * r / (1 - Math.pow(1 + r, -n));
        let rest = p;
        for (let m = 1; m <= n; m++) {
            const bunga = rest * r, pokok = pay - bunga;
            rest -= pokok;
            rows.push({ m: m, pay: pay, pokok: pokok, bunga: bunga, rest: Math.max(0, rest) });
        }
        return { pay: pay, total: pay * n, interest: pay * n - p, rows: rows };
    }

    function update() {
        const p = parseFloat($('ci-pokok').value) || 0;
        const annual = parseFloat($('ci-bunga').value);
        const n = Math.floor(parseFloat($('ci-tenor').value) || 0);
        if (p <= 0 || isNaN(annual) || annual < 0 || n < 1) { $('ci-result').classList.add('hidden'); return; }

        const method = $('ci-metode').value;
        const res = schedule(p, annual, n, method);
        const other = schedule(p, annual, n, method === 'flat' ? 'anuitas' : 'flat');

        $('ci-cicilan').textContent = rp(res.pay);
        $('ci-bunga-total').textContent = rp(res.interest);
        $('ci-total').textContent = rp(res.total);
        $('ci-compare').textContent = 'Sebagai pembanding, metode ' + (method === 'flat' ? 'anuitas' : 'flat') + ' menghasilkan total bunga ' + rp(other.interest) + ' dengan cicilan ' + rp(other.pay) + ' per bulan.';

        const visible = showAll ? res.rows : res.rows.slice(0, 12);
        $('ci-rows').innerHTML = visible.map(function (r) {
            return '<tr><td class="py-2 text-left text-ink-600">' + r.m + '</td><td class="py-2">' + rp(r.pay) + '</td><td class="py-2">' + rp(r.pokok) + '</td><td class="py-2">' + rp(r.bunga) + '</td><td class="py-2">' + rp(r.rest) + '</td></tr>';
        }).join('');
        $('ci-more').classList.toggle('hidden', res.rows.length <= 12);
        $('ci-more').textContent = showAll ? 'Tampilkan 12 bulan pertama saja' : 'Tampilkan semua bulan (' + res.rows.length + ')';
        $('ci-result').classList.remove('hidden');
    }

    ['ci-pokok', 'ci-bunga', 'ci-tenor'].forEach(function (id) { $(id).addEventListener('input', update); });
    $('ci-metode').addEventListener('change', update);
    $('ci-more').addEventListener('click', function () { showAll = !showAll; update(); });
})();
</script>
@endpush
