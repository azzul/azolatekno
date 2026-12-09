@extends('layouts.app')

@php
    $toolSlug = 'cek-sertifikat-ssl-website';
    $toolName = 'Cek Sertifikat SSL Website';
    $faqs = [
        ['q' => 'Data grade SSL ini dari mana?', 'a' => 'Dari Qualys SSL Labs, layanan analisis SSL/TLS gratis yang jadi standar industri untuk menilai konfigurasi keamanan HTTPS sebuah website.'],
        ['q' => 'Kenapa prosesnya butuh waktu cukup lama?', 'a' => 'SSL Labs melakukan pengujian mendalam ke server Anda (protokol, cipher suite, konfigurasi sertifikat), biasanya 30 detik sampai 3 menit tergantung jumlah server dan lokasi (server di belakang Cloudflare/CDN biasanya lebih lama karena banyak endpoint yang dicek satu per satu).'],
        ['q' => 'Apa arti grade A, B, C, dst?', 'a' => 'Grade mencerminkan kualitas keseluruhan konfigurasi SSL/TLS. A adalah yang terbaik, sementara grade di bawah C sebaiknya segera diperbaiki karena berisiko keamanan.'],
        ['q' => 'Apa yang terjadi kalau sertifikat SSL kedaluwarsa?', 'a' => 'Browser akan menampilkan peringatan "Not Secure" ke pengunjung, yang langsung menurunkan kepercayaan dan bisa membuat calon pelanggan kabur.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Cek Sertifikat SSL Website',
    'heroSubtitle' => 'Analisis grade keamanan SSL/TLS website (A-F) beserta tanggal kedaluwarsa sertifikat, memakai data resmi Qualys SSL Labs.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-3xl p-8 sm:p-10">
        <h2 class="text-xl">Masukkan Domain</h2>
        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            <input type="text" id="ssl-host" class="field-input flex-1" placeholder="cth: azolatekno.com">
            <button id="ssl-submit" type="button" class="btn-primary whitespace-nowrap">Cek Sekarang</button>
        </div>
        <p class="mt-3 text-xs text-ink-400">Proses analisis 30 detik - 3 menit karena pengujian mendalam dilakukan langsung oleh server Qualys SSL Labs.</p>

        <div id="ssl-loading" class="mt-8 hidden text-center text-sm text-ink-500">
            <svg class="mx-auto h-6 w-6 animate-spin text-brand-600" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2.5" opacity="0.25"/><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
            <p class="mt-2" id="ssl-loading-text">Memulai analisis...</p>
        </div>

        <div id="ssl-error" class="mt-6 hidden rounded-xl bg-red-50 p-4 text-sm text-red-700"></div>

        <div id="ssl-result" class="mt-8 hidden">
            <div id="ssl-endpoints" class="grid gap-4 sm:grid-cols-2"></div>
            <p id="ssl-expiry" class="mt-4 text-center text-sm text-ink-500"></p>
        </div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Kenapa Grade SSL Penting?</h2>
        <p>SSL bukan cuma soal ikon gembok di browser. Konfigurasi yang lemah tetap bisa membuat website rentan terhadap serangan man-in-the-middle, meski sudah pakai HTTPS.</p>

        <h3>Butuh Website dengan Konfigurasi Keamanan Optimal?</h3>
        <p>Tim <a href="{{ url('/layanan/jasa-pembuatan-website') }}">Jasa Pembuatan Website Azolatekno</a> memastikan setiap website yang kami bangun dikonfigurasi dengan standar keamanan SSL/TLS terkini.</p>
    </article>

    <div class="mx-auto mt-10 max-w-3xl">
        <x-affiliate-jagoanhosting
            title="Cari Hosting dengan SSL Gratis & Auto-Renewal?"
            description="Semua paket Cloud Hosting di Jagoan Hosting sudah dilengkapi sertifikat SSL gratis tanpa batas, perlindungan Imunify360, dan aktivasi instan. Dapatkan diskon ekstra 10% dengan kode promo Azolatekno."
        />
    </div>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
@include('tools.partials.api-fetch-script')
<script>
(function () {
    const hostEl = document.getElementById('ssl-host');
    const submitBtn = document.getElementById('ssl-submit');
    const loadingEl = document.getElementById('ssl-loading');
    const loadingTextEl = document.getElementById('ssl-loading-text');
    const errorEl = document.getElementById('ssl-error');
    const resultEl = document.getElementById('ssl-result');
    const endpointsEl = document.getElementById('ssl-endpoints');
    const expiryEl = document.getElementById('ssl-expiry');

    const STATUS_LABEL = { DNS: 'Resolusi DNS...', IN_PROGRESS: 'Menganalisis server...', READY: 'Selesai', ERROR: 'Gagal' };

    function gradeColor(grade) {
        if (!grade) return 'text-ink-400';
        if (grade.startsWith('A')) return 'text-emerald-600';
        if (grade.startsWith('B') || grade.startsWith('C')) return 'text-amber-600';
        return 'text-red-600';
    }

    async function poll(host, attempt, consecutiveFailures) {
        consecutiveFailures = consecutiveFailures || 0;
        if (attempt > 40) {
            throw new Error('Analisis terlalu lama, coba lagi beberapa saat.');
        }
        if (consecutiveFailures >= 4) {
            throw new Error('Gagal menghubungi SSL Labs setelah beberapa kali percobaan, coba lagi beberapa saat.');
        }

        let data;
        try {
            data = await azTool_postJson('{{ route('tools.api.ssl-check') }}', { host: host });
        } catch (e) {
            // Kegagalan transient (timeout/gangguan sesaat) tidak langsung membatalkan
            // proses — coba lagi beberapa kali sebelum benar-benar menyerah.
            await new Promise(function (resolve) { setTimeout(resolve, 6000); });
            return poll(host, attempt + 1, consecutiveFailures + 1);
        }

        if (data.status === 'READY') {
            return data;
        }
        if (data.status === 'ERROR') {
            throw new Error('SSL Labs gagal menganalisis domain ini (pastikan domain punya HTTPS aktif).');
        }

        loadingTextEl.textContent = STATUS_LABEL[data.status] || 'Memproses...';
        await new Promise(function (resolve) { setTimeout(resolve, 6000); });
        return poll(host, attempt + 1, 0);
    }

    async function runCheck() {
        let host = hostEl.value.trim();
        if (!host) { hostEl.focus(); return; }
        host = host.replace(/^https?:\/\//i, '').split('/')[0];

        errorEl.classList.add('hidden');
        resultEl.classList.add('hidden');
        loadingEl.classList.remove('hidden');
        loadingTextEl.textContent = 'Memulai analisis...';
        submitBtn.disabled = true;
        submitBtn.textContent = 'Menganalisis...';

        try {
            const data = await poll(host, 0);

            endpointsEl.innerHTML = (data.endpoints || []).map(function (ep) {
                return '<div class="rounded-2xl bg-ink-50 p-5 text-center">' +
                    '<p class="text-3xl font-bold ' + gradeColor(ep.grade) + '">' + azTool_escapeHtml(ep.grade || '-') + '</p>' +
                    '<p class="mt-1 text-xs text-ink-500">' + azTool_escapeHtml(ep.ip || '') + '</p>' +
                    '</div>';
            }).join('') || '<p class="text-sm text-ink-400 col-span-2">Tidak ada endpoint yang bisa dianalisis.</p>';

            expiryEl.textContent = data.cert_expiry ? ('Sertifikat berlaku hingga: ' + data.cert_expiry) : '';
            resultEl.classList.remove('hidden');
        } catch (e) {
            errorEl.textContent = e.message;
            errorEl.classList.remove('hidden');
        } finally {
            loadingEl.classList.add('hidden');
            submitBtn.disabled = false;
            submitBtn.textContent = 'Cek Sekarang';
        }
    }

    submitBtn.addEventListener('click', runCheck);
    hostEl.addEventListener('keydown', function (e) { if (e.key === 'Enter') runCheck(); });
})();
</script>
@endpush
