@extends('layouts.app')

@php
    $toolSlug = 'kalkulator-harga-jual-marketplace';
    $toolName = 'Kalkulator Harga Jual Marketplace';
    $faqs = [
        ['q' => 'Bagaimana rumus perhitungannya?', 'a' => 'Harga Jual = HPP x (1 + Target Margin%) / (1 - Biaya Admin%). Rumus ini memastikan setelah dipotong biaya admin marketplace, Anda tetap mendapat margin keuntungan sesuai target dari HPP.'],
        ['q' => 'Apakah persentase biaya admin di tool ini akurat?', 'a' => 'Angka yang tampil hanyalah perkiraan awal dan bisa berbeda tergantung kategori produk, status toko (star/non-star), dan kebijakan terbaru masing-masing marketplace. Selalu sesuaikan dengan biaya admin aktual di dashboard seller Anda.'],
        ['q' => 'Apakah biaya ongkos kirim dihitung di sini?', 'a' => 'Tidak secara otomatis. Kalau Anda menanggung sebagian ongkir (subsidi ongkir), tambahkan perkiraannya ke kolom "Biaya Tambahan Lain" secara manual.'],
        ['q' => 'Kenapa harga jual yang dihasilkan terasa tinggi?', 'a' => 'Karena rumus ini memastikan margin keuntungan Anda tetap utuh SETELAH dipotong biaya admin. Kalau harga terasa tidak kompetitif, coba turunkan target margin atau evaluasi ulang HPP.'],
    ];

    $platforms = [
        'shopee' => ['label' => 'Shopee', 'fee' => 8],
        'tokopedia' => ['label' => 'Tokopedia', 'fee' => 7.5],
        'tiktok' => ['label' => 'TikTok Shop', 'fee' => 8],
        'custom' => ['label' => 'Lainnya / Manual', 'fee' => 0],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Kalkulator Harga Jual Marketplace',
    'heroSubtitle' => 'Hitung harga jual ideal dari HPP dan margin, sudah memperhitungkan potongan biaya admin Shopee, Tokopedia, dan TikTok Shop.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-3xl p-8 sm:p-10">
        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="field-label">Platform Marketplace</label>
                <select id="mp-platform" class="field-input">
                    @foreach ($platforms as $key => $p)
                        <option value="{{ $key }}" data-fee="{{ $p['fee'] }}">{{ $p['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="field-label">HPP / Modal per Produk (Rp)</label>
                <input type="number" id="mp-hpp" class="field-input" placeholder="cth: 50000" min="0">
            </div>
            <div>
                <label class="field-label">Target Margin Keuntungan (%)</label>
                <input type="number" id="mp-margin" class="field-input" placeholder="cth: 30" min="0" value="30">
            </div>
            <div>
                <label class="field-label">Biaya Admin Marketplace (%)</label>
                <input type="number" id="mp-fee" class="field-input" value="8" min="0" step="0.1">
                <p class="mt-1 text-xs text-ink-400">Terisi otomatis berdasarkan platform, sesuaikan dengan kategori toko Anda.</p>
            </div>
            <div class="sm:col-span-2">
                <label class="field-label">Biaya Tambahan Lain (%, opsional)</label>
                <input type="number" id="mp-extra" class="field-input" placeholder="cth: subsidi ongkir, iklan" min="0" value="0" step="0.1">
            </div>
        </div>

        <div id="mp-result" class="mt-8 hidden border-t border-ink-100 pt-6">
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3">
                <div class="rounded-2xl bg-brand-50 p-4 text-center sm:col-span-1 col-span-2">
                    <p class="text-2xl font-semibold text-brand-700" id="mp-selling-price">Rp0</p>
                    <p class="text-xs text-ink-500">Harga Jual Disarankan</p>
                </div>
                <div class="rounded-2xl bg-ink-50 p-4 text-center">
                    <p class="text-lg font-semibold text-ink-900" id="mp-fee-amount">Rp0</p>
                    <p class="text-xs text-ink-500">Total Potongan Marketplace</p>
                </div>
                <div class="rounded-2xl bg-ink-50 p-4 text-center">
                    <p class="text-lg font-semibold text-ink-900" id="mp-net-profit">Rp0</p>
                    <p class="text-xs text-ink-500">Keuntungan Bersih / Produk</p>
                </div>
            </div>
        </div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Kenapa Perhitungan Ini Berbeda dari Kalkulator Margin Biasa?</h2>
        <p>Kalkulator margin biasa hanya menghitung dari HPP dan target margin, tanpa memperhitungkan potongan biaya admin marketplace. Akibatnya, banyak seller merasa untungnya "menguap" karena harga jual yang ditetapkan belum memperhitungkan potongan tersebut.</p>

        <h3>Tips Menentukan Harga Jual di Marketplace</h3>
        <ul>
            <li>Selalu cek biaya admin aktual di dashboard seller Anda, karena berbeda-beda per kategori produk</li>
            <li>Pertimbangkan juga biaya voucher/promo yang sering Anda berikan sebagai "Biaya Tambahan Lain"</li>
            <li>Bandingkan harga hasil kalkulasi dengan harga kompetitor agar tetap kompetitif</li>
        </ul>

        <h3>Butuh Bantuan Mengelola Toko Marketplace?</h3>
        <p>Tim <a href="{{ url('/layanan/jasa-optimasi-toko-online') }}">Azolatekno</a> membantu optimasi toko Shopee, Tokopedia, dan TikTok Shop Anda dari sisi konten, harga, hingga strategi promosi.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
<script>
(function () {
    const platformEl = document.getElementById('mp-platform');
    const hppEl = document.getElementById('mp-hpp');
    const marginEl = document.getElementById('mp-margin');
    const feeEl = document.getElementById('mp-fee');
    const extraEl = document.getElementById('mp-extra');
    const resultEl = document.getElementById('mp-result');

    function formatRupiah(n) {
        return 'Rp' + Math.round(n).toLocaleString('id-ID');
    }

    function calculate() {
        const hpp = parseFloat(hppEl.value) || 0;
        const margin = parseFloat(marginEl.value) || 0;
        const fee = (parseFloat(feeEl.value) || 0) + (parseFloat(extraEl.value) || 0);

        if (hpp <= 0 || fee >= 100) {
            resultEl.classList.add('hidden');
            return;
        }

        const sellingPrice = (hpp * (1 + margin / 100)) / (1 - fee / 100);
        const feeAmount = sellingPrice * (fee / 100);
        const netProfit = sellingPrice - feeAmount - hpp;

        document.getElementById('mp-selling-price').textContent = formatRupiah(sellingPrice);
        document.getElementById('mp-fee-amount').textContent = formatRupiah(feeAmount);
        document.getElementById('mp-net-profit').textContent = formatRupiah(netProfit);

        resultEl.classList.remove('hidden');
    }

    platformEl.addEventListener('change', function () {
        const opt = platformEl.options[platformEl.selectedIndex];
        feeEl.value = opt.getAttribute('data-fee');
        calculate();
    });

    [hppEl, marginEl, feeEl, extraEl].forEach(function (el) {
        el.addEventListener('input', calculate);
    });
})();
</script>
@endpush
