@extends('layouts.app')

@php
    $toolSlug = 'kalkulator-bep-titik-impas';
    $toolName = 'Kalkulator BEP (Titik Impas)';
    $faqs = [
        ['q' => 'Apa itu BEP atau titik impas?', 'a' => 'Break Even Point (BEP) adalah jumlah penjualan di mana total pendapatan sama dengan total biaya, sehingga bisnis tidak untung dan tidak rugi. Penjualan di atas titik ini mulai menghasilkan laba.'],
        ['q' => 'Apa rumus BEP dalam unit?', 'a' => 'BEP unit = biaya tetap dibagi (harga jual per unit dikurangi biaya variabel per unit). Selisih harga dan biaya variabel disebut margin kontribusi per unit.'],
        ['q' => 'Apa beda biaya tetap dan biaya variabel?', 'a' => 'Biaya tetap jumlahnya sama berapa pun penjualannya, misalnya sewa tempat dan gaji tetap. Biaya variabel naik turun mengikuti jumlah produksi, misalnya bahan baku dan kemasan.'],
        ['q' => 'Bagaimana cara menghitung target laba tertentu?', 'a' => 'Isi kolom target laba. Jumlah unit yang harus terjual dihitung dari (biaya tetap + target laba) dibagi margin kontribusi per unit.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Kalkulator BEP (Titik Impas)',
    'heroSubtitle' => 'Hitung berapa unit dan berapa rupiah penjualan yang dibutuhkan agar bisnis Anda balik modal.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-3xl p-8 sm:p-10">
        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="bp-fc" class="field-label">Biaya tetap per periode (Rp)</label>
                <input type="number" id="bp-fc" class="field-input" min="0" placeholder="cth: 5000000">
            </div>
            <div>
                <label for="bp-price" class="field-label">Harga jual per unit (Rp)</label>
                <input type="number" id="bp-price" class="field-input" min="0" placeholder="cth: 25000">
            </div>
            <div>
                <label for="bp-vc" class="field-label">Biaya variabel per unit (Rp)</label>
                <input type="number" id="bp-vc" class="field-input" min="0" placeholder="cth: 15000">
            </div>
            <div>
                <label for="bp-target" class="field-label">Target laba (Rp, opsional)</label>
                <input type="number" id="bp-target" class="field-input" min="0" value="0">
            </div>
        </div>
        <p id="bp-error" class="mt-4 hidden text-sm text-red-600"></p>

        <div id="bp-result" class="mt-8 hidden border-t border-ink-100 pt-6">
            <div class="grid gap-4 sm:grid-cols-3">
                <div class="rounded-2xl bg-brand-50 p-4 text-center"><p id="bp-units" class="text-2xl font-semibold text-brand-700">0</p><p class="text-xs text-ink-500">BEP (unit)</p></div>
                <div class="rounded-2xl bg-ink-50 p-4 text-center"><p id="bp-rupiah" class="text-lg font-semibold text-ink-900">Rp0</p><p class="text-xs text-ink-500">BEP (rupiah)</p></div>
                <div class="rounded-2xl bg-ink-50 p-4 text-center"><p id="bp-margin" class="text-lg font-semibold text-ink-900">Rp0</p><p class="text-xs text-ink-500">Margin kontribusi / unit</p></div>
            </div>
            <p id="bp-target-note" class="mt-4 hidden text-center text-sm text-ink-600"></p>
        </div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Kenapa pelaku usaha perlu tahu titik impas?</h2>
        <p>BEP membantu menjawab pertanyaan paling mendasar: berapa banyak yang harus terjual agar usaha tidak merugi. Angka ini berguna saat menentukan harga, membuka cabang baru, atau menilai apakah sebuah promo masih masuk akal.</p>

        <h3>Cara menurunkan titik impas</h3>
        <ul>
            <li>Naikkan harga jual atau kurangi biaya variabel per unit</li>
            <li>Tekan biaya tetap, misalnya dengan sewa yang lebih efisien</li>
            <li>Cek harga jual ideal dengan <a href="{{ url('/tools/kalkulator-diskon-margin-keuntungan') }}">Kalkulator Margin</a> atau <a href="{{ url('/tools/kalkulator-harga-jual-marketplace') }}">Harga Jual Marketplace</a></li>
        </ul>

        <h3>Butuh strategi penjualan online?</h3>
        <p>Tim <a href="{{ url('/layanan/optimasi-toko-online') }}">Azolatekno</a> membantu mendorong penjualan toko online Anda melewati titik impas.</p>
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

    function update() {
        const fc = parseFloat($('bp-fc').value) || 0;
        const price = parseFloat($('bp-price').value) || 0;
        const vc = parseFloat($('bp-vc').value) || 0;
        const target = parseFloat($('bp-target').value) || 0;

        $('bp-error').classList.add('hidden');
        if (fc <= 0 || price <= 0) { $('bp-result').classList.add('hidden'); return; }
        if (price <= vc) {
            $('bp-result').classList.add('hidden');
            $('bp-error').textContent = 'Harga jual harus lebih besar dari biaya variabel per unit, kalau tidak titik impas tidak akan tercapai.';
            $('bp-error').classList.remove('hidden');
            return;
        }

        const margin = price - vc;
        const units = Math.ceil(fc / margin);
        $('bp-units').textContent = units.toLocaleString('id-ID');
        $('bp-rupiah').textContent = rp(units * price);
        $('bp-margin').textContent = rp(margin);

        const note = $('bp-target-note');
        if (target > 0) {
            const need = Math.ceil((fc + target) / margin);
            note.textContent = 'Untuk laba ' + rp(target) + ', Anda perlu menjual ' + need.toLocaleString('id-ID') + ' unit (omzet ' + rp(need * price) + ').';
            note.classList.remove('hidden');
        } else {
            note.classList.add('hidden');
        }
        $('bp-result').classList.remove('hidden');
    }

    ['bp-fc', 'bp-price', 'bp-vc', 'bp-target'].forEach(function (id) { $(id).addEventListener('input', update); });
})();
</script>
@endpush
