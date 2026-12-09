@extends('layouts.app')

@php
    $toolSlug = 'konverter-mata-uang-bisnis';
    $toolName = 'Konverter Mata Uang untuk Bisnis';
    $faqs = [
        ['q' => 'Data kurs ini dari mana?', 'a' => 'Dari Frankfurter API, yang mengambil data resmi dari European Central Bank (ECB) dan diperbarui setiap hari kerja.'],
        ['q' => 'Apakah kurs ini termasuk biaya transfer bank?', 'a' => 'Tidak. Ini adalah kurs tengah (mid-market rate), bukan kurs jual/beli bank yang biasanya sudah termasuk margin. Kurs aktual di bank/payment gateway bisa sedikit berbeda.'],
        ['q' => 'Mata uang apa saja yang didukung?', 'a' => 'Mayoritas mata uang utama dunia termasuk Rupiah (IDR), Dollar AS (USD), Euro (EUR), dan puluhan mata uang lainnya.'],
        ['q' => 'Untuk apa tool ini biasanya dipakai?', 'a' => 'Estimasi cepat nilai transaksi ekspor-impor, invoice ke klien luar negeri, atau sekadar cek kurs sebelum bertransaksi.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Konverter Mata Uang untuk Bisnis',
    'heroSubtitle' => 'Konversi kurs mata uang real-time untuk kebutuhan bisnis ekspor-impor atau transaksi dengan klien luar negeri.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-2xl p-8 sm:p-10">
        <div class="grid items-end gap-4 sm:grid-cols-[1fr_auto_1fr]">
            <div>
                <label class="field-label">Jumlah &amp; Mata Uang Asal</label>
                <div class="flex gap-2">
                    <input type="number" id="cv-amount" class="field-input" value="1" min="0">
                    <select id="cv-from" class="field-input w-28"></select>
                </div>
            </div>
            <button id="cv-swap" type="button" class="mb-0.5 flex h-11 w-11 items-center justify-center rounded-full border border-ink-200 text-ink-500 hover:border-brand-300 hover:text-brand-700">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M7 7h13l-4-4M17 17H4l4 4"/></svg>
            </button>
            <div>
                <label class="field-label">Ke Mata Uang</label>
                <select id="cv-to" class="field-input"></select>
            </div>
        </div>

        <div id="cv-result" class="mt-8 hidden rounded-2xl bg-brand-50 p-6 text-center">
            <p class="text-3xl font-semibold text-brand-700" id="cv-output">-</p>
            <p class="mt-1 text-xs text-ink-500" id="cv-rate-info"></p>
        </div>
        <div id="cv-error" class="mt-6 hidden rounded-xl bg-red-50 p-4 text-sm text-red-700"></div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Kenapa Bisnis Perlu Pantau Kurs Mata Uang?</h2>
        <p>Untuk bisnis yang bertransaksi dengan klien atau supplier luar negeri, fluktuasi kurs bisa mempengaruhi margin keuntungan secara signifikan. Cek kurs terkini membantu Anda menentukan harga dan waktu transaksi yang tepat.</p>

        <h3>Fokus Kembangkan Bisnis Ekspor Anda</h3>
        <p>Selain urusan kurs, kehadiran digital yang kuat penting untuk menjangkau pembeli internasional. Lihat <a href="{{ url('/layanan/jasa-pembuatan-website') }}">Jasa Pembuatan Website Azolatekno</a> untuk membangun etalase bisnis Anda secara global.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
<script>
(function () {
    const CURRENCIES = ['IDR','USD','EUR','GBP','JPY','SGD','MYR','AUD','CNY','KRW','THB','CHF','CAD','HKD','INR'];

    const amountEl = document.getElementById('cv-amount');
    const fromEl = document.getElementById('cv-from');
    const toEl = document.getElementById('cv-to');
    const swapBtn = document.getElementById('cv-swap');
    const resultEl = document.getElementById('cv-result');
    const outputEl = document.getElementById('cv-output');
    const rateInfoEl = document.getElementById('cv-rate-info');
    const errorEl = document.getElementById('cv-error');

    CURRENCIES.forEach(function (c) {
        fromEl.innerHTML += '<option value="' + c + '"' + (c === 'USD' ? ' selected' : '') + '>' + c + '</option>';
        toEl.innerHTML += '<option value="' + c + '"' + (c === 'IDR' ? ' selected' : '') + '>' + c + '</option>';
    });

    let timer = null;
    function debounce() { clearTimeout(timer); timer = setTimeout(convert, 300); }

    async function convert() {
        const amount = parseFloat(amountEl.value) || 0;
        const from = fromEl.value;
        const to = toEl.value;

        errorEl.classList.add('hidden');
        if (amount <= 0) { resultEl.classList.add('hidden'); return; }

        if (from === to) {
            outputEl.textContent = amount.toLocaleString('id-ID', { maximumFractionDigits: 2 }) + ' ' + to;
            rateInfoEl.textContent = 'Mata uang sama';
            resultEl.classList.remove('hidden');
            return;
        }

        try {
            const res = await fetch('https://api.frankfurter.dev/v1/latest?amount=' + amount + '&from=' + from + '&to=' + to);
            if (!res.ok) throw new Error();
            const data = await res.json();
            const converted = data.rates[to];

            outputEl.textContent = converted.toLocaleString('id-ID', { maximumFractionDigits: 2 }) + ' ' + to;
            rateInfoEl.textContent = '1 ' + from + ' = ' + (converted / amount).toLocaleString('id-ID', { maximumFractionDigits: 4 }) + ' ' + to + ' (per ' + data.date + ')';
            resultEl.classList.remove('hidden');
        } catch (e) {
            errorEl.textContent = 'Gagal mengambil data kurs, coba lagi.';
            errorEl.classList.remove('hidden');
            resultEl.classList.add('hidden');
        }
    }

    amountEl.addEventListener('input', debounce);
    fromEl.addEventListener('change', convert);
    toEl.addEventListener('change', convert);
    swapBtn.addEventListener('click', function () {
        const tmp = fromEl.value;
        fromEl.value = toEl.value;
        toEl.value = tmp;
        convert();
    });

    convert();
})();
</script>
@endpush
