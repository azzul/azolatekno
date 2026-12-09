@extends('layouts.app')

@php
    $toolSlug = 'cek-dns-propagasi-domain';
    $toolName = 'Cek DNS & Propagasi Domain';
    $faqs = [
        ['q' => 'Data DNS ini diambil dari mana?', 'a' => 'Langsung dari Google Public DNS, jadi hasilnya real-time dan mencerminkan apa yang sudah "terlihat" oleh resolver DNS publik Google.'],
        ['q' => 'Kenapa hasilnya beda dengan yang saya lihat di tempat lain?', 'a' => 'Propagasi DNS butuh waktu (bisa sampai 24-48 jam) untuk menyebar ke semua resolver di seluruh dunia. Tiap resolver bisa menampilkan hasil berbeda sampai propagasi selesai.'],
        ['q' => 'Apa itu record MX, TXT, dan NS?', 'a' => 'MX menentukan server penerima email domain, TXT sering dipakai untuk verifikasi kepemilikan domain (Google, SPF, DKIM), dan NS menunjukkan server DNS yang mengelola domain tersebut.'],
        ['q' => 'Apakah domain saya disimpan di server Azolatekno?', 'a' => 'Tidak. Pencarian dilakukan langsung dari browser Anda ke Google Public DNS, tidak melewati server Azolatekno sama sekali.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Cek DNS & Propagasi Domain',
    'heroSubtitle' => 'Cek record DNS (A, MX, TXT, NS, CNAME) sebuah domain secara real-time, berguna saat migrasi hosting atau setup email bisnis.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-3xl p-8 sm:p-10">
        <h2 class="text-xl">Masukkan Domain</h2>
        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            <input type="text" id="dns-domain" class="field-input flex-1" placeholder="cth: azolatekno.com">
            <button id="dns-submit" type="button" class="btn-primary whitespace-nowrap">Cek Sekarang</button>
        </div>

        <div id="dns-loading" class="mt-8 hidden text-center text-sm text-ink-500">
            <svg class="mx-auto h-6 w-6 animate-spin text-brand-600" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2.5" opacity="0.25"/><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
        </div>

        <div id="dns-error" class="mt-6 hidden rounded-xl bg-red-50 p-4 text-sm text-red-700"></div>

        <div id="dns-result" class="mt-8 hidden space-y-6"></div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Kapan Cek DNS Ini Dibutuhkan?</h2>
        <p>Saat migrasi hosting, ganti nameserver, atau setup email bisnis (Google Workspace, dll), Anda perlu memastikan record DNS sudah benar dan sudah tersebar (propagasi) sebelum layanan bisa berjalan normal.</p>

        <h3>Butuh Bantuan Migrasi atau Setup Domain?</h3>
        <p>Tim <a href="{{ url('/layanan/jasa-maintenance-website') }}">Jasa Maintenance Website Azolatekno</a> membantu proses migrasi hosting dan konfigurasi DNS tanpa downtime.</p>
    </article>

    <div class="mx-auto mt-10 max-w-3xl">
        <x-affiliate-jagoanhosting
            title="Sedang Migrasi atau Cari Hosting Baru?"
            description="Dapatkan performa server stabil dengan LiteSpeed Web Server, cPanel lengkap, dan dukungan domain Indonesia di Jagoan Hosting. Gunakan kode promo eksklusif Azolatekno untuk diskon ekstra 10%."
        />
    </div>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
<script>
(function () {
    const domainEl = document.getElementById('dns-domain');
    const submitBtn = document.getElementById('dns-submit');
    const loadingEl = document.getElementById('dns-loading');
    const errorEl = document.getElementById('dns-error');
    const resultEl = document.getElementById('dns-result');

    const RECORD_TYPES = ['A', 'AAAA', 'MX', 'TXT', 'NS', 'CNAME'];

    function escapeHtml(str) {
        return String(str).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    async function fetchRecord(domain, type) {
        const res = await fetch('https://dns.google/resolve?name=' + encodeURIComponent(domain) + '&type=' + type);
        if (!res.ok) return [];
        const data = await res.json();
        return data.Answer || [];
    }

    async function runCheck() {
        let domain = domainEl.value.trim();
        if (!domain) { domainEl.focus(); return; }
        domain = domain.replace(/^https?:\/\//i, '').split('/')[0];

        errorEl.classList.add('hidden');
        resultEl.classList.add('hidden');
        resultEl.innerHTML = '';
        loadingEl.classList.remove('hidden');
        submitBtn.disabled = true;
        submitBtn.textContent = 'Memeriksa...';

        try {
            const results = await Promise.all(RECORD_TYPES.map(function (type) { return fetchRecord(domain, type); }));

            let anyFound = false;
            RECORD_TYPES.forEach(function (type, i) {
                const answers = results[i];
                if (!answers.length) return;
                anyFound = true;

                const rows = answers.map(function (a) {
                    return '<tr><td class="py-1.5 pr-4 text-ink-600">' + escapeHtml(a.data) + '</td><td class="py-1.5 text-right text-xs text-ink-400">TTL ' + a.TTL + 's</td></tr>';
                }).join('');

                resultEl.innerHTML += '<div><h3 class="text-sm font-semibold text-ink-900">Record ' + type + '</h3>' +
                    '<table class="mt-2 w-full text-left text-sm"><tbody class="divide-y divide-ink-100">' + rows + '</tbody></table></div>';
            });

            if (!anyFound) {
                resultEl.innerHTML = '<p class="text-sm text-ink-400">Tidak ditemukan record DNS untuk domain ini. Pastikan domain sudah benar.</p>';
            }
            resultEl.classList.remove('hidden');
        } catch (e) {
            errorEl.textContent = 'Gagal menghubungi Google DNS, coba lagi.';
            errorEl.classList.remove('hidden');
        } finally {
            loadingEl.classList.add('hidden');
            submitBtn.disabled = false;
            submitBtn.textContent = 'Cek Sekarang';
        }
    }

    submitBtn.addEventListener('click', runCheck);
    domainEl.addEventListener('keydown', function (e) { if (e.key === 'Enter') runCheck(); });
})();
</script>
@endpush
