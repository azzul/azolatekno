@extends('layouts.app')

@php
    $toolSlug = 'kalkulator-diskon-margin-keuntungan';
    $toolName = 'Kalkulator Diskon & Margin Keuntungan';
    $faqs = [
        ['q' => 'Apa beda margin dan markup?', 'a' => 'Margin dihitung dari persentase keuntungan terhadap harga jual, sedangkan markup dihitung dari persentase keuntungan terhadap harga modal. Keduanya sama-sama penting namun digunakan untuk sudut pandang analisis yang berbeda.'],
        ['q' => 'Kenapa harga setelah diskon bisa membuat rugi?', 'a' => 'Jika persentase diskon terlalu besar dibanding margin keuntungan produk, harga setelah diskon bisa jatuh di bawah harga modal, sehingga penjualan tersebut justru merugikan.'],
        ['q' => 'Apakah kalkulator ini cocok untuk toko online?', 'a' => 'Sangat cocok, terutama untuk menghitung dampak diskon/promo terhadap keuntungan sebelum menerapkannya di marketplace atau toko online Anda.'],
        ['q' => 'Apakah data yang saya masukkan disimpan?', 'a' => 'Tidak. Semua perhitungan berjalan langsung di browser Anda, tidak ada data yang dikirim atau disimpan ke server.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Kalkulator Diskon & Margin Keuntungan',
    'heroSubtitle' => 'Hitung harga setelah diskon, margin keuntungan, dan markup produk secara instan untuk kebutuhan toko online Anda.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-2xl p-8 sm:p-10">
        <h2 class="text-xl">Hitung Diskon &amp; Margin</h2>

        <div class="mt-6 space-y-5">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="field-label">Harga Modal (Rp)</label>
                    <input type="number" id="dm-modal" class="field-input" placeholder="cth: 50000" min="0">
                </div>
                <div>
                    <label class="field-label">Harga Jual (Rp)</label>
                    <input type="number" id="dm-jual" class="field-input" placeholder="cth: 80000" min="0">
                </div>
            </div>
            <div>
                <label class="field-label">Diskon yang Diberikan (%)</label>
                <input type="number" id="dm-diskon" class="field-input" placeholder="cth: 20" min="0" max="100">
            </div>
        </div>

        <div class="mt-8 border-t border-ink-100 pt-6">
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3">
                <div class="rounded-2xl bg-ink-50 p-4 text-center">
                    <p class="text-lg font-semibold text-ink-900" id="dm-margin">0%</p>
                    <p class="text-xs text-ink-500">Margin Keuntungan</p>
                </div>
                <div class="rounded-2xl bg-ink-50 p-4 text-center">
                    <p class="text-lg font-semibold text-ink-900" id="dm-markup">0%</p>
                    <p class="text-xs text-ink-500">Markup</p>
                </div>
                <div class="rounded-2xl bg-ink-50 p-4 text-center">
                    <p class="text-lg font-semibold text-ink-900" id="dm-untung">Rp 0</p>
                    <p class="text-xs text-ink-500">Keuntungan Sebelum Diskon</p>
                </div>
                <div class="rounded-2xl bg-brand-50 p-4 text-center">
                    <p class="text-lg font-semibold text-brand-700" id="dm-harga-diskon">Rp 0</p>
                    <p class="text-xs text-ink-500">Harga Setelah Diskon</p>
                </div>
                <div class="rounded-2xl bg-brand-50 p-4 text-center">
                    <p class="text-lg font-semibold text-brand-700" id="dm-untung-diskon">Rp 0</p>
                    <p class="text-xs text-ink-500">Keuntungan Setelah Diskon</p>
                </div>
                <div class="rounded-2xl bg-brand-50 p-4 text-center">
                    <p class="text-lg font-semibold text-brand-700" id="dm-margin-diskon">0%</p>
                    <p class="text-xs text-ink-500">Margin Setelah Diskon</p>
                </div>
            </div>
            <p id="dm-warning" class="mt-4 hidden rounded-2xl bg-red-50 p-4 text-sm font-semibold text-red-600">Perhatian: harga setelah diskon berada di bawah harga modal, penjualan ini rugi.</p>
        </div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Kenapa Perlu Menghitung Margin Sebelum Memberi Diskon?</h2>
        <p>Diskon yang menarik bagi pelanggan bisa jadi bumerang bagi bisnis jika tidak dihitung dengan cermat. Tanpa menghitung margin terlebih dahulu, promo besar-besaran berisiko membuat setiap transaksi justru merugi.</p>

        <h3>Cara Menggunakan Kalkulator Ini</h3>
        <ul>
            <li>Masukkan harga modal produk Anda</li>
            <li>Masukkan harga jual normal produk tersebut</li>
            <li>Masukkan persentase diskon yang ingin diberikan</li>
            <li>Lihat hasil margin, markup, dan keuntungan sebelum-sesudah diskon secara instan</li>
        </ul>

        <h3>Rumus yang Digunakan</h3>
        <ul>
            <li><strong>Margin (%)</strong> = (Harga Jual &minus; Harga Modal) &divide; Harga Jual &times; 100</li>
            <li><strong>Markup (%)</strong> = (Harga Jual &minus; Harga Modal) &divide; Harga Modal &times; 100</li>
            <li><strong>Harga Setelah Diskon</strong> = Harga Jual &times; (1 &minus; Diskon%)</li>
        </ul>

        <h3>Butuh Sistem Toko Online dengan Perhitungan Otomatis?</h3>
        <p>Untuk bisnis dengan puluhan hingga ratusan produk, menghitung margin manual satu per satu tentu tidak efisien. Tim <a href="{{ url('/layanan/optimasi-toko-online') }}">Optimasi E-commerce Azolatekno</a> membantu membangun sistem toko online yang bisa mengelola harga, diskon, dan margin secara lebih terstruktur.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
<script>
(function () {
    const el = id => document.getElementById(id);
    const modalEl = el('dm-modal');
    const jualEl = el('dm-jual');
    const diskonEl = el('dm-diskon');
    const warningEl = el('dm-warning');

    function formatRp(n) {
        return 'Rp ' + Math.round(n).toLocaleString('id-ID');
    }

    function calculate() {
        const modal = parseFloat(modalEl.value) || 0;
        const jual = parseFloat(jualEl.value) || 0;
        const diskon = Math.min(Math.max(parseFloat(diskonEl.value) || 0, 0), 100);

        const untung = jual - modal;
        const margin = jual > 0 ? (untung / jual) * 100 : 0;
        const markup = modal > 0 ? (untung / modal) * 100 : 0;

        const hargaDiskon = jual * (1 - diskon / 100);
        const untungDiskon = hargaDiskon - modal;
        const marginDiskon = hargaDiskon > 0 ? (untungDiskon / hargaDiskon) * 100 : 0;

        el('dm-margin').textContent = margin.toFixed(1) + '%';
        el('dm-markup').textContent = markup.toFixed(1) + '%';
        el('dm-untung').textContent = formatRp(untung);
        el('dm-harga-diskon').textContent = formatRp(hargaDiskon);
        el('dm-untung-diskon').textContent = formatRp(untungDiskon);
        el('dm-margin-diskon').textContent = marginDiskon.toFixed(1) + '%';

        warningEl.classList.toggle('hidden', untungDiskon >= 0);
    }

    [modalEl, jualEl, diskonEl].forEach(input => input.addEventListener('input', calculate));
    calculate();
})();
</script>
@endpush
