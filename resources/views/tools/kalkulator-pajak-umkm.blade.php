@extends('layouts.app')

@php
    $toolSlug = 'kalkulator-pajak-umkm';
    $toolName = 'Kalkulator Pajak UMKM (PPh Final 0,5%)';
    $faqs = [
        ['q' => 'Berapa tarif PPh Final untuk UMKM?', 'a' => 'Berdasarkan PP 23/2018 dan aturan turunan UU HPP, tarif PPh Final untuk UMKM adalah 0,5% dari omzet bruto per bulan.'],
        ['q' => 'Apakah semua omzet UMKM kena pajak 0,5%?', 'a' => 'Tidak. Wajib Pajak Orang Pribadi UMKM mendapat fasilitas bebas pajak untuk omzet sampai dengan Rp500 juta dalam satu tahun pajak. Pajak 0,5% hanya berlaku atas bagian omzet yang melebihi Rp500 juta tersebut.'],
        ['q' => 'Apakah tool ini menghitung pajak secara otomatis melapor ke DJP?', 'a' => 'Tidak. Ini hanya kalkulator estimasi untuk membantu perencanaan keuangan Anda, bukan pengganti pelaporan resmi lewat DJP Online atau konsultan pajak.'],
        ['q' => 'Apakah fasilitas PPh Final 0,5% berlaku selamanya?', 'a' => 'Tidak. Untuk Wajib Pajak Orang Pribadi, fasilitas ini berlaku maksimal 7 tahun pajak sejak terdaftar. Untuk badan usaha (CV/PT), jangka waktunya berbeda. Konsultasikan dengan konsultan pajak untuk kepastian status Anda.'],
    ];

    $threshold = 500000000;
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Kalkulator Pajak UMKM (PPh Final 0,5%)',
    'heroSubtitle' => 'Hitung estimasi PPh Final UMKM 0,5% dari omzet bulanan Anda sesuai ketentuan PP 23/2018.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-3xl p-8 sm:p-10">
        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="field-label">Omzet Kumulatif Tahun Ini (Sebelum Bulan Ini)</label>
                <input type="number" id="tax-cumulative" class="field-input" placeholder="cth: 300000000" min="0" value="0">
            </div>
            <div>
                <label class="field-label">Omzet Bulan Ini (Rp)</label>
                <input type="number" id="tax-monthly" class="field-input" placeholder="cth: 50000000" min="0">
            </div>
        </div>
        <p class="mt-3 text-xs text-ink-400">Fasilitas bebas pajak berlaku untuk total omzet sampai dengan Rp500.000.000 dalam satu tahun pajak.</p>

        <div id="tax-result" class="mt-8 hidden border-t border-ink-100 pt-6">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="rounded-2xl bg-ink-50 p-4 text-center">
                    <p class="text-lg font-semibold text-ink-900" id="tax-remaining-threshold">Rp0</p>
                    <p class="text-xs text-ink-500">Sisa Batas Bebas Pajak</p>
                </div>
                <div class="rounded-2xl bg-ink-50 p-4 text-center">
                    <p class="text-lg font-semibold text-ink-900" id="tax-taxable">Rp0</p>
                    <p class="text-xs text-ink-500">Omzet Kena Pajak Bulan Ini</p>
                </div>
                <div class="rounded-2xl bg-brand-50 p-4 text-center">
                    <p class="text-2xl font-semibold text-brand-700" id="tax-amount">Rp0</p>
                    <p class="text-xs text-ink-500">Estimasi PPh Final (0,5%)</p>
                </div>
            </div>
            <p id="tax-note" class="mt-4 text-center text-sm text-emerald-600"></p>
        </div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Apa itu PPh Final UMKM 0,5%?</h2>
        <p>PPh Final UMKM adalah skema pajak penghasilan yang disederhanakan khusus untuk pelaku usaha dengan omzet tertentu, dihitung langsung dari omzet bruto tanpa perlu menghitung laba bersih terlebih dahulu, sehingga lebih mudah dipahami pelaku UMKM.</p>

        <h3>Catatan Penting</h3>
        <ul>
            <li>Kalkulator ini adalah estimasi untuk membantu perencanaan, bukan pengganti perhitungan resmi</li>
            <li>Selalu konsultasikan dengan konsultan pajak atau akuntan untuk kepastian kewajiban pajak bisnis Anda</li>
            <li>Batas waktu fasilitas PPh Final berbeda antara Wajib Pajak Orang Pribadi dan Badan Usaha</li>
        </ul>

        <h3>Fokus Kembangkan Bisnis, Serahkan Urusan Digital ke Azolatekno</h3>
        <p>Selain urusan pajak, kehadiran digital yang kuat juga penting untuk pertumbuhan UMKM. Lihat <a href="{{ url('/layanan/jasa-pembuatan-website') }}">Jasa Pembuatan Website UMKM Azolatekno</a> untuk memperluas jangkauan bisnis Anda.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
<script>
(function () {
    const THRESHOLD = {{ $threshold }};
    const cumulativeEl = document.getElementById('tax-cumulative');
    const monthlyEl = document.getElementById('tax-monthly');
    const resultEl = document.getElementById('tax-result');

    function formatRupiah(n) {
        return 'Rp' + Math.round(n).toLocaleString('id-ID');
    }

    function calculate() {
        const cumulative = parseFloat(cumulativeEl.value) || 0;
        const monthly = parseFloat(monthlyEl.value) || 0;

        if (monthly <= 0) {
            resultEl.classList.add('hidden');
            return;
        }

        const remainingThreshold = Math.max(0, THRESHOLD - cumulative);
        const taxable = Math.max(0, monthly - remainingThreshold);
        const taxAmount = taxable * 0.005;

        document.getElementById('tax-remaining-threshold').textContent = formatRupiah(remainingThreshold);
        document.getElementById('tax-taxable').textContent = formatRupiah(taxable);
        document.getElementById('tax-amount').textContent = formatRupiah(taxAmount);

        const noteEl = document.getElementById('tax-note');
        noteEl.textContent = taxable === 0 ? 'Omzet bulan ini masih dalam batas bebas pajak (di bawah Rp500 juta akumulasi tahun ini).' : '';

        resultEl.classList.remove('hidden');
    }

    [cumulativeEl, monthlyEl].forEach(function (el) {
        el.addEventListener('input', calculate);
    });
})();
</script>
@endpush
