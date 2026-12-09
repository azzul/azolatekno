@extends('layouts.app')

@php
    $toolSlug = 'generator-robots-txt-online';
    $toolName = 'Generator Robots.txt Online';
    $faqs = [
        ['q' => 'Apa fungsi file robots.txt?', 'a' => 'Robots.txt adalah file teks yang memberi tahu crawler mesin pencari halaman mana yang boleh dan tidak boleh diakses/diindeks di website Anda.'],
        ['q' => 'Di mana file robots.txt harus diletakkan?', 'a' => 'File robots.txt harus diunggah di direktori root website, misalnya https://azolatekno.com/robots.txt, agar bisa terbaca oleh crawler mesin pencari.'],
        ['q' => 'Apakah robots.txt bisa mencegah halaman muncul di Google?', 'a' => 'Robots.txt mencegah crawler mengakses halaman, namun bukan cara paling andal untuk menyembunyikan halaman dari hasil pencarian. Untuk itu, gunakan meta tag "noindex" pada halaman terkait.'],
        ['q' => 'Apakah wajib menyertakan baris Sitemap di robots.txt?', 'a' => 'Tidak wajib, namun sangat disarankan. Menyertakan baris Sitemap membantu Google dan mesin pencari lain menemukan seluruh halaman penting di website Anda lebih cepat.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Generator Robots.txt Online',
    'heroSubtitle' => 'Buat file robots.txt untuk mengatur akses crawler mesin pencari ke website Anda, lengkap dengan preset siap pakai.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-2xl p-8 sm:p-10">
        <h2 class="text-xl">Buat Robots.txt</h2>

        <div class="mt-6 space-y-5">
            <div>
                <label class="field-label">URL Website</label>
                <input type="text" id="rt-baseurl" class="field-input" placeholder="https://azolatekno.com">
            </div>

            <div>
                <label class="field-label">Preset</label>
                <select id="rt-preset" class="field-input">
                    <option value="allow-all">Izinkan Semua Halaman (Allow All)</option>
                    <option value="wordpress">WordPress (blokir /wp-admin/)</option>
                    <option value="custom">Kustom &mdash; Atur Path Manual</option>
                </select>
            </div>

            <div>
                <label class="field-label">Path yang Diblokir (Disallow)</label>
                <div id="rt-rows" class="mt-2 space-y-3"></div>
                <button type="button" id="rt-add-row" class="btn-outline mt-3 text-sm">+ Tambah Path</button>
            </div>

            <label class="flex items-center gap-2 text-sm text-ink-600">
                <input type="checkbox" id="rt-sitemap" checked>
                Sertakan baris Sitemap
            </label>
        </div>

        <div class="mt-8 border-t border-ink-100 pt-6">
            <h3 class="text-sm font-semibold text-ink-900">Hasil Robots.txt</h3>
            <pre id="rt-output" class="mt-3 overflow-x-auto rounded-2xl bg-ink-950 p-5 text-xs leading-relaxed text-white"></pre>
            <div class="mt-4 flex flex-wrap gap-3">
                <button type="button" id="rt-copy" class="btn-outline text-sm">Salin Teks</button>
                <button type="button" id="rt-download" class="btn-primary text-sm">Unduh robots.txt</button>
            </div>
        </div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Apa itu Robots.txt?</h2>
        <p>Robots.txt adalah file teks sederhana yang ditempatkan di direktori root website untuk memberi instruksi kepada crawler mesin pencari (seperti Googlebot) halaman mana yang boleh dan tidak boleh diakses.</p>
        <p>File ini penting untuk mengatur <strong>crawl budget</strong> &mdash; jatah kunjungan crawler ke website Anda &mdash; agar diarahkan ke halaman yang benar-benar penting, bukan ke halaman admin, hasil pencarian internal, atau halaman duplikat.</p>

        <h3>Cara Menggunakan Generator Robots.txt Ini</h3>
        <ul>
            <li>Masukkan URL website Anda</li>
            <li>Pilih preset: Izinkan Semua, WordPress, atau Kustom</li>
            <li>Tambah/hapus path yang ingin diblokir sesuai kebutuhan</li>
            <li>Aktifkan opsi Sitemap agar baris Sitemap otomatis ditambahkan</li>
            <li>Salin atau unduh file robots.txt, lalu unggah ke direktori root website Anda</li>
        </ul>

        <h3>Contoh Kesalahan Umum Robots.txt</h3>
        <ul>
            <li>Memblokir seluruh website secara tidak sengaja dengan <code>Disallow: /</code></li>
            <li>Lupa menyertakan baris Sitemap sehingga crawler lebih lambat menemukan halaman baru</li>
            <li>Memblokir file CSS/JS penting sehingga Google tidak bisa merender halaman dengan benar</li>
        </ul>

        <h3>Butuh Audit SEO Teknis Menyeluruh?</h3>
        <p>Robots.txt hanya salah satu bagian dari SEO teknis. Jika Anda ingin memastikan seluruh struktur website sudah optimal untuk merayapan Google, tim <a href="{{ url('/layanan/jasa-seo-google-ai') }}">Jasa SEO Google &amp; AI Azolatekno</a> siap melakukan audit menyeluruh untuk website Anda.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
@include('tools.partials.copy-script')
<script>
(function () {
    const baseUrlEl = document.getElementById('rt-baseurl');
    const presetEl = document.getElementById('rt-preset');
    const rowsWrap = document.getElementById('rt-rows');
    const addRowBtn = document.getElementById('rt-add-row');
    const sitemapEl = document.getElementById('rt-sitemap');
    const output = document.getElementById('rt-output');
    const copyBtn = document.getElementById('rt-copy');
    const downloadBtn = document.getElementById('rt-download');

    function addRow(value) {
        const row = document.createElement('div');
        row.className = 'flex gap-2 rt-row';
        row.innerHTML = '<input type="text" class="field-input rt-path" placeholder="/contoh-folder/" value="' + (value || '').replace(/"/g, '&quot;') + '"><button type="button" class="btn-outline rt-remove">Hapus</button>';
        row.querySelector('.rt-remove').addEventListener('click', function () {
            row.remove();
            render();
        });
        row.querySelector('.rt-path').addEventListener('input', render);
        rowsWrap.appendChild(row);
    }

    function setRows(paths) {
        rowsWrap.innerHTML = '';
        paths.forEach(p => addRow(p));
        render();
    }

    addRowBtn.addEventListener('click', function () { addRow(''); render(); });

    presetEl.addEventListener('change', function () {
        if (presetEl.value === 'allow-all') {
            setRows([]);
        } else if (presetEl.value === 'wordpress') {
            setRows(['/wp-admin/']);
        } else {
            setRows(['']);
        }
    });

    function render() {
        const base = (baseUrlEl.value.trim() || 'https://azolatekno.com').replace(/\/+$/, '');
        const paths = Array.from(rowsWrap.querySelectorAll('.rt-path'))
            .map(i => i.value.trim())
            .filter(v => v.length > 0);

        let lines = ['User-agent: *'];
        if (paths.length === 0) {
            lines.push('Allow: /');
        } else {
            paths.forEach(p => {
                if (!p.startsWith('/')) p = '/' + p;
                lines.push('Disallow: ' + p);
            });
            if (presetEl.value === 'wordpress') {
                lines.push('Allow: /wp-admin/admin-ajax.php');
            }
        }
        if (sitemapEl.checked) {
            lines.push('');
            lines.push('Sitemap: ' + base + '/sitemap.xml');
        }
        output.textContent = lines.join('\n');
    }

    [baseUrlEl, sitemapEl].forEach(el => el.addEventListener('input', render));
    sitemapEl.addEventListener('change', render);
    baseUrlEl.addEventListener('input', render);

    copyBtn.addEventListener('click', function () { azCopyText(output.textContent, copyBtn); });

    downloadBtn.addEventListener('click', function () {
        const blob = new Blob([output.textContent], { type: 'text/plain' });
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = 'robots.txt';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(link.href);
    });

    // init
    setRows([]);
})();
</script>
@endpush
