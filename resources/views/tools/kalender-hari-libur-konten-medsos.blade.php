@extends('layouts.app')

@php
    $toolSlug = 'kalender-hari-libur-konten-medsos';
    $toolName = 'Kalender Hari Libur untuk Jadwal Konten';
    $faqs = [
        ['q' => 'Apakah hari libur cuti bersama ikut ditampilkan?', 'a' => 'Tool ini menampilkan hari libur nasional resmi. Cuti bersama biasanya ditetapkan terpisah oleh SKB 3 Menteri tiap tahun dan mungkin tidak selalu ter-update di sumber data ini.'],
        ['q' => 'Kenapa perlu merencanakan konten sekitar hari libur?', 'a' => 'Hari libur nasional biasanya jadi momen dengan traffic media sosial tinggi — cocok untuk konten bertema, promo spesial, atau justru dihindari untuk jadwal posting rutin karena engagement organik cenderung turun.'],
        ['q' => 'Bisakah saya lihat tahun lain?', 'a' => 'Bisa, ganti tahun di kolom yang tersedia untuk melihat hari libur tahun berikutnya atau sebelumnya.'],
        ['q' => 'Data ini dari mana?', 'a' => 'Dari Nager.Date, layanan open source yang menyediakan data hari libur publik untuk banyak negara termasuk Indonesia.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Kalender Hari Libur untuk Jadwal Konten',
    'heroSubtitle' => 'Lihat daftar hari libur nasional Indonesia untuk merencanakan jadwal posting media sosial dan promo bisnis Anda.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-3xl p-8 sm:p-10">
        <div class="flex items-center justify-between gap-4">
            <h2 class="text-xl">Hari Libur Nasional Indonesia</h2>
            <select id="hl-year" class="field-input w-28"></select>
        </div>

        <div id="hl-loading" class="mt-8 hidden text-center text-sm text-ink-500">
            <svg class="mx-auto h-6 w-6 animate-spin text-brand-600" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2.5" opacity="0.25"/><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
        </div>
        <div id="hl-error" class="mt-6 hidden rounded-xl bg-red-50 p-4 text-sm text-red-700"></div>

        <div id="hl-result" class="mt-6 hidden divide-y divide-ink-100"></div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Kenapa Kalender Ini Penting untuk Strategi Konten?</h2>
        <p>Merencanakan konten media sosial jauh-jauh hari di sekitar hari libur nasional membantu bisnis Anda tampil relevan, menyiapkan promo tepat waktu, dan menghindari jadwal posting yang tenggelam saat audiens sedang tidak aktif.</p>

        <h3>Butuh Bantuan Kelola Jadwal Konten Media Sosial?</h3>
        <p>Tim <a href="{{ url('/layanan/optimasi-media-sosial') }}">Jasa Social Media Optimization Azolatekno</a> membantu merancang kalender konten yang konsisten dan relevan sepanjang tahun.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
<script>
(function () {
    const yearEl = document.getElementById('hl-year');
    const loadingEl = document.getElementById('hl-loading');
    const errorEl = document.getElementById('hl-error');
    const resultEl = document.getElementById('hl-result');

    function escapeHtml(str) {
        return String(str).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    const currentYear = new Date().getFullYear();
    for (let y = currentYear - 1; y <= currentYear + 2; y++) {
        yearEl.innerHTML += '<option value="' + y + '"' + (y === currentYear ? ' selected' : '') + '>' + y + '</option>';
    }

    const MONTHS = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];

    async function loadHolidays() {
        errorEl.classList.add('hidden');
        resultEl.classList.add('hidden');
        loadingEl.classList.remove('hidden');

        try {
            const res = await fetch('https://date.nager.at/api/v3/PublicHolidays/' + yearEl.value + '/ID');
            if (!res.ok) throw new Error();
            const data = await res.json();

            resultEl.innerHTML = data.map(function (h) {
                const d = new Date(h.date + 'T00:00:00');
                return '<div class="flex items-center gap-4 py-3">' +
                    '<div class="flex w-14 shrink-0 flex-col items-center rounded-xl bg-ink-50 py-2">' +
                    '<span class="text-lg font-semibold text-ink-900">' + d.getDate() + '</span>' +
                    '<span class="text-xs text-ink-500">' + MONTHS[d.getMonth()] + '</span>' +
                    '</div>' +
                    '<p class="text-sm text-ink-700">' + escapeHtml(h.localName) + '</p>' +
                    '</div>';
            }).join('') || '<p class="py-3 text-sm text-ink-400">Tidak ada data untuk tahun ini.</p>';

            resultEl.classList.remove('hidden');
        } catch (e) {
            errorEl.textContent = 'Gagal mengambil data hari libur, coba lagi.';
            errorEl.classList.remove('hidden');
        } finally {
            loadingEl.classList.add('hidden');
        }
    }

    yearEl.addEventListener('change', loadHolidays);
    loadHolidays();
})();
</script>
@endpush
