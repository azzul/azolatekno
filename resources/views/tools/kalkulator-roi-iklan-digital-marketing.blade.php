@extends('layouts.app')

@php
    $toolSlug = 'kalkulator-roi-iklan-digital-marketing';
    $toolName = 'Kalkulator ROI Iklan Digital Marketing';
    $faqs = [
        ['q' => 'Apa itu ROAS dan bedanya dengan ROI?', 'a' => 'ROAS (Return on Ad Spend) adalah perbandingan pendapatan terhadap biaya iklan (misal 3x berarti setiap Rp1 iklan menghasilkan Rp3 pendapatan), sedangkan ROI mengukur persentase keuntungan bersih dibanding biaya yang dikeluarkan.'],
        ['q' => 'Berapa ROAS yang dianggap bagus?', 'a' => 'Angka ROAS yang baik bervariasi tergantung margin produk dan industri, namun secara umum ROAS di atas 3x-4x sudah dianggap sehat untuk sebagian besar bisnis dengan margin menengah.'],
        ['q' => 'Apa itu CPA (Cost per Acquisition)?', 'a' => 'CPA adalah biaya rata-rata yang dikeluarkan untuk mendapatkan satu konversi atau penjualan, dihitung dari total biaya iklan dibagi jumlah konversi.'],
        ['q' => 'Kenapa perlu memasukkan margin keuntungan produk?', 'a' => 'Tanpa memperhitungkan margin, ROAS/ROI yang terlihat tinggi bisa menyesatkan karena belum memperhitungkan biaya produksi produk yang terjual. Dengan margin, Anda mendapat gambaran keuntungan bersih yang lebih akurat.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Kalkulator ROI Iklan Digital Marketing',
    'heroSubtitle' => 'Hitung ROAS, ROI, dan Cost per Acquisition dari kampanye iklan digital Anda untuk mengukur efektivitas budget marketing.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-2xl p-8 sm:p-10">
        <h2 class="text-xl">Hitung ROI Iklan</h2>

        <div class="mt-6 space-y-5">
            <div>
                <label class="field-label">Biaya Iklan (Rp)</label>
                <input type="number" id="roi-biaya" class="field-input" placeholder="cth: 1000000" min="0">
            </div>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="field-label">Jumlah Konversi/Penjualan</label>
                    <input type="number" id="roi-konversi" class="field-input" placeholder="cth: 20" min="0">
                </div>
                <div>
                    <label class="field-label">Rata-rata Nilai per Transaksi (Rp)</label>
                    <input type="number" id="roi-nilai" class="field-input" placeholder="cth: 150000" min="0">
                </div>
            </div>
            <div>
                <label class="field-label">Margin Keuntungan Produk (%) &mdash; opsional</label>
                <input type="number" id="roi-margin" class="field-input" placeholder="cth: 30" min="0" max="100">
                <p class="mt-1 text-xs text-ink-400">Isi jika ingin melihat estimasi keuntungan bersih setelah dikurangi harga modal produk.</p>
            </div>
        </div>

        <div class="mt-8 border-t border-ink-100 pt-6">
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3">
                <div class="rounded-2xl bg-ink-50 p-4 text-center">
                    <p class="text-lg font-semibold text-ink-900" id="roi-revenue">Rp 0</p>
                    <p class="text-xs text-ink-500">Total Pendapatan</p>
                </div>
                <div class="rounded-2xl bg-ink-50 p-4 text-center">
                    <p class="text-lg font-semibold text-ink-900" id="roi-cpa">Rp 0</p>
                    <p class="text-xs text-ink-500">Cost per Acquisition</p>
                </div>
                <div class="rounded-2xl bg-brand-50 p-4 text-center">
                    <p class="text-lg font-semibold text-brand-700" id="roi-roas">0x</p>
                    <p class="text-xs text-ink-500">ROAS</p>
                </div>
                <div class="rounded-2xl bg-ink-50 p-4 text-center">
                    <p class="text-lg font-semibold text-ink-900" id="roi-roi-kotor">0%</p>
                    <p class="text-xs text-ink-500">ROI Kotor (berbasis pendapatan)</p>
                </div>
                <div class="rounded-2xl bg-brand-50 p-4 text-center" id="roi-untung-bersih-wrap">
                    <p class="text-lg font-semibold text-brand-700" id="roi-untung-bersih">Rp 0</p>
                    <p class="text-xs text-ink-500">Keuntungan Bersih</p>
                </div>
                <div class="rounded-2xl bg-brand-50 p-4 text-center" id="roi-roi-bersih-wrap">
                    <p class="text-lg font-semibold text-brand-700" id="roi-roi-bersih">0%</p>
                    <p class="text-xs text-ink-500">ROI Bersih</p>
                </div>
            </div>
        </div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Kenapa Mengukur ROI Iklan Itu Wajib?</h2>
        <p>Banyak bisnis menghabiskan budget iklan tanpa benar-benar tahu apakah kampanye tersebut menguntungkan atau justru merugi. Mengukur ROAS, ROI, dan CPA secara rutin membantu Anda mengetahui kampanye mana yang layak dilanjutkan, ditingkatkan, atau dihentikan.</p>

        <h3>Cara Menggunakan Kalkulator Ini</h3>
        <ul>
            <li>Masukkan total biaya iklan yang dikeluarkan dalam satu periode</li>
            <li>Masukkan jumlah konversi/penjualan yang dihasilkan dari iklan tersebut</li>
            <li>Masukkan rata-rata nilai per transaksi</li>
            <li>Isi margin keuntungan produk (opsional) untuk melihat estimasi keuntungan bersih</li>
        </ul>

        <h3>Rumus yang Digunakan</h3>
        <ul>
            <li><strong>Total Pendapatan</strong> = Jumlah Konversi &times; Rata-rata Nilai Transaksi</li>
            <li><strong>ROAS</strong> = Total Pendapatan &divide; Biaya Iklan</li>
            <li><strong>CPA</strong> = Biaya Iklan &divide; Jumlah Konversi</li>
            <li><strong>ROI Kotor (%)</strong> = (Total Pendapatan &minus; Biaya Iklan) &divide; Biaya Iklan &times; 100</li>
            <li><strong>Keuntungan Bersih</strong> = (Total Pendapatan &times; Margin%) &minus; Biaya Iklan, jika margin diisi</li>
        </ul>

        <h3>Budget Iklan Belum Menghasilkan ROI yang Diharapkan?</h3>
        <p>ROI iklan yang rendah biasanya bukan hanya soal budget, tapi juga soal targeting, kualitas konten iklan, dan halaman tujuan (landing page). Tim <a href="{{ url('/layanan/optimasi-media-sosial') }}">Social Media Optimization Azolatekno</a> membantu mengoptimalkan strategi iklan digital agar setiap rupiah budget Anda bekerja lebih maksimal.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
<script>
(function () {
    const el = id => document.getElementById(id);
    const biayaEl = el('roi-biaya');
    const konversiEl = el('roi-konversi');
    const nilaiEl = el('roi-nilai');
    const marginEl = el('roi-margin');

    function formatRp(n) {
        return 'Rp ' + Math.round(n).toLocaleString('id-ID');
    }

    function calculate() {
        const biaya = parseFloat(biayaEl.value) || 0;
        const konversi = parseFloat(konversiEl.value) || 0;
        const nilai = parseFloat(nilaiEl.value) || 0;
        const marginInput = marginEl.value.trim();

        const revenue = konversi * nilai;
        const cpa = konversi > 0 ? biaya / konversi : 0;
        const roas = biaya > 0 ? revenue / biaya : 0;
        const roiKotor = biaya > 0 ? ((revenue - biaya) / biaya) * 100 : 0;

        el('roi-revenue').textContent = formatRp(revenue);
        el('roi-cpa').textContent = formatRp(cpa);
        el('roi-roas').textContent = roas.toFixed(2) + 'x';
        el('roi-roi-kotor').textContent = roiKotor.toFixed(1) + '%';

        const hasMargin = marginInput !== '' && !isNaN(parseFloat(marginInput));
        el('roi-untung-bersih-wrap').classList.toggle('hidden', !hasMargin);
        el('roi-roi-bersih-wrap').classList.toggle('hidden', !hasMargin);

        if (hasMargin) {
            const margin = Math.min(Math.max(parseFloat(marginInput), 0), 100);
            const untungBersih = (revenue * margin / 100) - biaya;
            const roiBersih = biaya > 0 ? (untungBersih / biaya) * 100 : 0;
            el('roi-untung-bersih').textContent = formatRp(untungBersih);
            el('roi-untung-bersih').className = 'text-lg font-semibold ' + (untungBersih >= 0 ? 'text-brand-700' : 'text-red-600');
            el('roi-roi-bersih').textContent = roiBersih.toFixed(1) + '%';
            el('roi-roi-bersih').className = 'text-lg font-semibold ' + (roiBersih >= 0 ? 'text-brand-700' : 'text-red-600');
        }
    }

    [biayaEl, konversiEl, nilaiEl, marginEl].forEach(input => input.addEventListener('input', calculate));
    calculate();
})();
</script>
@endpush
