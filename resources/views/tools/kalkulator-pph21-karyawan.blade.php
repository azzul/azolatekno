@extends('layouts.app')

@php
    $toolSlug = 'kalkulator-pph21-karyawan';
    $toolName = 'Kalkulator PPh 21 Karyawan';
    $faqs = [
        ['q' => 'Bagaimana PPh 21 tahunan dihitung?', 'a' => 'Penghasilan bruto setahun dikurangi biaya jabatan (5% dari bruto, maksimal Rp6 juta setahun), iuran pensiun atau JHT yang dibayar karyawan, lalu PTKP. Sisanya disebut PKP dan dikenai tarif progresif Pasal 17: 5% sampai Rp60 juta, 15% sampai Rp250 juta, 25% sampai Rp500 juta, 30% sampai Rp5 miliar, dan 35% di atasnya.'],
        ['q' => 'Apa beda hasil ini dengan potongan di slip gaji bulanan?', 'a' => 'Sejak 2024 potongan Januari sampai November memakai tarif efektif rata-rata (TER) per bulan, lalu disesuaikan di Desember. Hasil di halaman ini adalah total pajak setahun yang menjadi tujuan akhir penyesuaian itu, jadi angka bulanan di slip bisa berbeda, tetapi totalnya setahun mendekati hasil di sini.'],
        ['q' => 'Berapa nilai PTKP yang dipakai?', 'a' => 'Rp54.000.000 untuk wajib pajak tidak kawin tanpa tanggungan (TK/0), ditambah Rp4.500.000 bila kawin dan Rp4.500.000 untuk tiap tanggungan, maksimal tiga tanggungan.'],
        ['q' => 'Apa dampaknya bila tidak punya NPWP?', 'a' => 'Tarif pajak menjadi 20% lebih tinggi dari tarif normal. Centang opsi "Tidak punya NPWP" untuk melihat bedanya.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Kalkulator PPh 21 Karyawan',
    'heroSubtitle' => 'Hitung estimasi pajak penghasilan karyawan tetap setahun dan rata-rata per bulan dengan tarif progresif Pasal 17.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-3xl p-8 sm:p-10">
        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="pp-gaji" class="field-label">Gaji bruto per bulan (Rp)</label>
                <input type="number" id="pp-gaji" class="field-input" min="0" placeholder="cth: 10000000">
            </div>
            <div>
                <label for="pp-bonus" class="field-label">Bonus/THR setahun (Rp, opsional)</label>
                <input type="number" id="pp-bonus" class="field-input" min="0" value="0">
            </div>
            <div>
                <label for="pp-status" class="field-label">Status PTKP</label>
                <select id="pp-status" class="field-input">
                    <option value="0:0">TK/0 (lajang, tanpa tanggungan)</option>
                    <option value="0:1">TK/1</option>
                    <option value="0:2">TK/2</option>
                    <option value="0:3">TK/3</option>
                    <option value="1:0">K/0 (kawin, tanpa tanggungan)</option>
                    <option value="1:1">K/1</option>
                    <option value="1:2">K/2</option>
                    <option value="1:3">K/3</option>
                </select>
            </div>
            <div>
                <label for="pp-iuran" class="field-label">Iuran JHT/JP karyawan per bulan (Rp)</label>
                <input type="number" id="pp-iuran" class="field-input" min="0" value="0">
            </div>
        </div>
        <label class="mt-4 flex items-center gap-2 text-sm text-ink-600"><input type="checkbox" id="pp-nonnpwp"> Tidak punya NPWP (tarif 20% lebih tinggi)</label>

        <div id="pp-result" class="mt-8 hidden border-t border-ink-100 pt-6">
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl bg-brand-50 p-5 text-center"><p id="pp-year" class="text-2xl font-semibold text-brand-700">Rp0</p><p class="text-xs text-ink-500">PPh 21 setahun</p></div>
                <div class="rounded-2xl bg-ink-50 p-5 text-center"><p id="pp-month" class="text-2xl font-semibold text-ink-900">Rp0</p><p class="text-xs text-ink-500">Rata-rata per bulan</p></div>
            </div>
            <table class="mt-6 w-full text-sm"><tbody id="pp-rows" class="divide-y divide-ink-100"></tbody></table>
            <p class="mt-4 text-xs text-ink-400">Estimasi untuk karyawan tetap dan bukan pengganti perhitungan resmi dari pemberi kerja atau konsultan pajak.</p>
        </div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Cara kerja perhitungan PPh 21 karyawan</h2>
        <p>PPh 21 dihitung dari penghasilan neto setahun setelah dikurangi PTKP, lalu dikenai tarif bertingkat. Semakin besar PKP, semakin besar tarif untuk bagian penghasilan di atas batas lapisannya.</p>

        <h3>Hal yang perlu diperhatikan</h3>
        <ul>
            <li>Tool ini untuk karyawan tetap dengan penghasilan teratur</li>
            <li>Tunjangan yang dibayar perusahaan seperti BPJS Kesehatan dapat memengaruhi perhitungan di slip gaji</li>
            <li>Aturan pajak bisa berubah, selalu cek ketentuan terbaru atau tanya konsultan pajak</li>
        </ul>

        <h3>Pelaku usaha juga perlu menghitung pajak?</h3>
        <p>Coba <a href="{{ url('/tools/kalkulator-pajak-umkm') }}">Kalkulator Pajak UMKM</a> dan <a href="{{ url('/tools/kalkulator-thr-karyawan') }}">Kalkulator THR</a> kami.</p>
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

    function tax(pkp) {
        const brackets = [[60e6, 0.05], [250e6, 0.15], [500e6, 0.25], [5e9, 0.30], [Infinity, 0.35]];
        let prev = 0, total = 0;
        for (let i = 0; i < brackets.length; i++) {
            const top = brackets[i][0];
            if (pkp > prev) total += (Math.min(pkp, top) - prev) * brackets[i][1];
            prev = top;
        }
        return total;
    }

    function update() {
        const gaji = parseFloat($('pp-gaji').value) || 0;
        if (gaji <= 0) { $('pp-result').classList.add('hidden'); return; }

        const bonus = parseFloat($('pp-bonus').value) || 0;
        const iuran = (parseFloat($('pp-iuran').value) || 0) * 12;
        const parts = $('pp-status').value.split(':');
        const ptkp = 54e6 + (parts[0] === '1' ? 4.5e6 : 0) + Number(parts[1]) * 4.5e6;

        const bruto = gaji * 12 + bonus;
        const biayaJabatan = Math.min(bruto * 0.05, 6e6);
        const neto = Math.max(0, bruto - biayaJabatan - iuran);
        const pkp = Math.floor(Math.max(0, neto - ptkp) / 1000) * 1000;
        let pajak = tax(pkp);
        if ($('pp-nonnpwp').checked) pajak *= 1.2;

        $('pp-year').textContent = rp(pajak);
        $('pp-month').textContent = rp(pajak / 12);
        const rows = [
            ['Penghasilan bruto setahun', bruto], ['Biaya jabatan', -biayaJabatan], ['Iuran JHT/JP setahun', -iuran],
            ['Penghasilan neto', neto], ['PTKP', -ptkp], ['PKP (dibulatkan ribuan)', pkp],
        ];
        $('pp-rows').innerHTML = rows.map(function (r) {
            return '<tr><td class="py-2 text-ink-600">' + r[0] + '</td><td class="py-2 text-right font-medium text-ink-900">' + (r[1] < 0 ? '-' : '') + rp(Math.abs(r[1])) + '</td></tr>';
        }).join('') + '<tr><td class="py-2 text-ink-600">Tarif efektif</td><td class="py-2 text-right font-medium text-ink-900">' + (bruto ? (pajak / bruto * 100).toFixed(2) : '0') + '%</td></tr>';
        $('pp-result').classList.remove('hidden');
    }

    ['pp-gaji', 'pp-bonus', 'pp-iuran'].forEach(function (id) { $(id).addEventListener('input', update); });
    $('pp-status').addEventListener('change', update);
    $('pp-nonnpwp').addEventListener('change', update);
})();
</script>
@endpush
