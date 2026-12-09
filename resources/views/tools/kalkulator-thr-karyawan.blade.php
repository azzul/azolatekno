@extends('layouts.app')

@php
    $toolSlug = 'kalkulator-thr-karyawan';
    $toolName = 'Kalkulator THR Karyawan';
    $faqs = [
        ['q' => 'Bagaimana rumus THR karyawan?', 'a' => 'Berdasarkan Permenaker 6 Tahun 2016: karyawan dengan masa kerja 12 bulan atau lebih menerima satu bulan upah. Karyawan dengan masa kerja 1 sampai kurang dari 12 bulan menerima THR proporsional, yaitu masa kerja dibagi 12 dikali satu bulan upah.'],
        ['q' => 'Upah apa yang dipakai sebagai dasar?', 'a' => 'Satu bulan upah berarti upah pokok ditambah tunjangan tetap. Tunjangan tidak tetap seperti uang makan atau transport yang bergantung kehadiran umumnya tidak dihitung, kecuali perjanjian kerja menyebutkan lain.'],
        ['q' => 'Kapan THR harus dibayarkan?', 'a' => 'Paling lambat tujuh hari sebelum hari raya keagamaan karyawan yang bersangkutan.'],
        ['q' => 'Apakah karyawan dengan masa kerja kurang dari satu bulan berhak THR?', 'a' => 'Menurut ketentuan tersebut, hak THR berlaku untuk masa kerja minimal satu bulan secara terus menerus. Perusahaan boleh memberi lebih sesuai kebijakan atau perjanjian.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Kalkulator THR Karyawan',
    'heroSubtitle' => 'Hitung Tunjangan Hari Raya berdasarkan upah bulanan dan masa kerja sesuai aturan Permenaker.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-3xl p-8 sm:p-10">
        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="th-upah" class="field-label">Upah sebulan (pokok + tunjangan tetap, Rp)</label>
                <input type="number" id="th-upah" class="field-input" min="0" placeholder="cth: 5000000">
            </div>
            <div>
                <label for="th-masa" class="field-label">Masa kerja (bulan)</label>
                <input type="number" id="th-masa" class="field-input" min="0" step="1" placeholder="cth: 8">
            </div>
        </div>

        <div id="th-result" class="mt-8 hidden border-t border-ink-100 pt-6 text-center">
            <p id="th-amount" class="text-3xl font-semibold text-brand-700">Rp0</p>
            <p id="th-note" class="mt-2 text-sm text-ink-500"></p>
        </div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Aturan THR yang perlu diketahui pemberi kerja dan karyawan</h2>
        <p>THR adalah hak pekerja yang wajib dibayarkan perusahaan menjelang hari raya keagamaan. Besarnya bergantung pada masa kerja dan upah bulanan, sehingga menghitungnya dengan benar mencegah selisih dan sengketa.</p>

        <h3>Contoh perhitungan</h3>
        <ul>
            <li>Masa kerja 14 bulan, upah Rp5.000.000: THR Rp5.000.000</li>
            <li>Masa kerja 8 bulan, upah Rp5.000.000: 8 dibagi 12 dikali Rp5.000.000, yaitu Rp3.333.333</li>
        </ul>

        <h3>Perlu rencana keuangan dan pajak yang rapi?</h3>
        <p>Hitung juga <a href="{{ url('/tools/kalkulator-pph21-karyawan') }}">PPh 21 karyawan</a> dan <a href="{{ url('/tools/kalkulator-pajak-umkm') }}">pajak UMKM</a> lewat tools gratis kami.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
<script>
(function () {
    const $ = function (id) { return document.getElementById(id); };

    function update() {
        const upah = parseFloat($('th-upah').value) || 0;
        const masa = parseFloat($('th-masa').value);
        if (upah <= 0 || isNaN(masa) || masa < 0) { $('th-result').classList.add('hidden'); return; }

        let amount = 0, note;
        if (masa >= 12) { amount = upah; note = 'Masa kerja 12 bulan atau lebih: satu bulan upah penuh.'; }
        else if (masa >= 1) { amount = Math.floor(masa) / 12 * upah; note = Math.floor(masa) + ' dibagi 12 dikali upah sebulan (proporsional).'; }
        else { note = 'Masa kerja kurang dari 1 bulan belum memenuhi syarat THR menurut Permenaker 6/2016.'; }

        $('th-amount').textContent = 'Rp' + Math.round(amount).toLocaleString('id-ID');
        $('th-note').textContent = note;
        $('th-result').classList.remove('hidden');
    }

    $('th-upah').addEventListener('input', update);
    $('th-masa').addEventListener('input', update);
})();
</script>
@endpush
