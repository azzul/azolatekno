@extends('layouts.app')

@php
    $toolSlug = 'generator-sitemap-xml-online';
    $toolName = 'Generator Sitemap XML Online';
    $faqs = [
        ['q' => 'Apa itu sitemap.xml?', 'a' => 'Sitemap.xml adalah file yang berisi daftar seluruh URL penting di website Anda, membantu mesin pencari menemukan dan mengindeks halaman-halaman tersebut lebih cepat dan menyeluruh.'],
        ['q' => 'Setelah dibuat, sitemap.xml diletakkan di mana?', 'a' => 'Unggah file sitemap.xml ke direktori root website Anda, misalnya https://azolatekno.com/sitemap.xml, lalu submit URL tersebut ke Google Search Console.'],
        ['q' => 'Apa arti changefreq dan priority pada sitemap?', 'a' => 'Changefreq menandakan perkiraan seberapa sering konten halaman berubah (misal harian, mingguan), sedangkan priority (0.1-1.0) memberi sinyal tingkat kepentingan relatif suatu halaman dibanding halaman lain di website yang sama.'],
        ['q' => 'Apakah sitemap menjamin halaman langsung terindeks Google?', 'a' => 'Tidak menjamin, namun sangat membantu proses penemuan (discovery) halaman oleh Google, sehingga proses crawling dan indexing bisa berjalan lebih cepat.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Generator Sitemap XML Online',
    'heroSubtitle' => 'Susun daftar URL website Anda menjadi file sitemap.xml yang siap disubmit ke Google Search Console.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-2xl p-8 sm:p-10">
        <h2 class="text-xl">Susun Sitemap</h2>

        <div id="sm-rows" class="mt-6 space-y-4"></div>
        <button type="button" id="sm-add-row" class="btn-outline mt-4 text-sm">+ Tambah URL</button>

        <div class="mt-8 border-t border-ink-100 pt-6">
            <h3 class="text-sm font-semibold text-ink-900">Hasil sitemap.xml</h3>
            <pre id="sm-output" class="mt-3 max-h-96 overflow-auto rounded-2xl bg-ink-950 p-5 text-xs leading-relaxed text-white"></pre>
            <div class="mt-4 flex flex-wrap gap-3">
                <button type="button" id="sm-copy" class="btn-outline text-sm">Salin Teks</button>
                <button type="button" id="sm-download" class="btn-primary text-sm">Unduh sitemap.xml</button>
            </div>
        </div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Apa itu Sitemap XML dan Kenapa Penting?</h2>
        <p>Sitemap XML adalah peta halaman website dalam format yang bisa dibaca mesin pencari. File ini mencantumkan URL, kapan terakhir diperbarui, seberapa sering berubah, dan tingkat prioritasnya, sehingga Google dapat merencanakan proses crawling secara lebih efisien.</p>
        <p>Website dengan struktur besar atau halaman yang jarang mendapat internal link (misalnya halaman produk lama) sangat terbantu dengan sitemap, karena tetap bisa ditemukan crawler meskipun minim tautan internal.</p>

        <h3>Cara Menggunakan Generator Sitemap Ini</h3>
        <ul>
            <li>Tambahkan setiap URL penting di website Anda satu per satu</li>
            <li>Tentukan changefreq dan priority sesuai tingkat kepentingan halaman</li>
            <li>Salin atau unduh hasil sitemap.xml</li>
            <li>Unggah ke direktori root website, lalu submit ke Google Search Console melalui menu Sitemaps</li>
        </ul>

        <h3>Tips Menentukan Priority</h3>
        <ul>
            <li>Beri priority 1.0 untuk homepage</li>
            <li>Beri priority 0.7-0.9 untuk halaman layanan/produk utama</li>
            <li>Beri priority 0.3-0.5 untuk halaman blog/artikel pendukung</li>
        </ul>

        <h3>Punya Ratusan Halaman? Sebaiknya Otomatis</h3>
        <p>Untuk website dengan puluhan hingga ratusan halaman yang terus bertambah, sitemap sebaiknya digenerate otomatis oleh sistem, bukan disusun manual. Tim <a href="{{ url('/layanan/jasa-pembuatan-website') }}">Jasa Pembuatan Website Azolatekno</a> membangun website dengan sitemap dinamis yang otomatis update setiap ada halaman baru.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
@include('tools.partials.copy-script')
<script>
(function () {
    const rowsWrap = document.getElementById('sm-rows');
    const addRowBtn = document.getElementById('sm-add-row');
    const output = document.getElementById('sm-output');
    const copyBtn = document.getElementById('sm-copy');
    const downloadBtn = document.getElementById('sm-download');

    function escapeXml(str) {
        return str.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&apos;');
    }

    function addRow(url) {
        const row = document.createElement('div');
        row.className = 'sm-row grid grid-cols-1 gap-2 rounded-2xl bg-ink-50 p-4 sm:grid-cols-12 sm:items-center';
        row.innerHTML = `
            <input type="text" class="field-input sm-url sm:col-span-6" placeholder="https://azolatekno.com/layanan/jasa-pembuatan-website" value="${(url || '').replace(/"/g, '&quot;')}">
            <select class="field-input sm-freq sm:col-span-2">
                <option value="daily">daily</option>
                <option value="weekly" selected>weekly</option>
                <option value="monthly">monthly</option>
                <option value="yearly">yearly</option>
            </select>
            <select class="field-input sm-priority sm:col-span-2">
                <option value="1.0">1.0</option>
                <option value="0.8" selected>0.8</option>
                <option value="0.6">0.6</option>
                <option value="0.4">0.4</option>
                <option value="0.2">0.2</option>
            </select>
            <button type="button" class="btn-outline sm-remove sm:col-span-2">Hapus</button>
        `;
        row.querySelectorAll('input, select').forEach(el => el.addEventListener('input', render));
        row.querySelectorAll('select').forEach(el => el.addEventListener('change', render));
        row.querySelector('.sm-remove').addEventListener('click', function () { row.remove(); render(); });
        rowsWrap.appendChild(row);
    }

    addRowBtn.addEventListener('click', function () { addRow(''); render(); });

    function render() {
        const today = new Date().toISOString().slice(0, 10);
        const rows = Array.from(rowsWrap.querySelectorAll('.sm-row'))
            .map(r => ({
                url: r.querySelector('.sm-url').value.trim(),
                freq: r.querySelector('.sm-freq').value,
                priority: r.querySelector('.sm-priority').value,
            }))
            .filter(r => r.url.length > 0);

        let xml = '<?xml version="1.0" encoding="UTF-8"?>\n<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n';
        rows.forEach(r => {
            xml += '  <url>\n';
            xml += '    <loc>' + escapeXml(r.url) + '</loc>\n';
            xml += '    <lastmod>' + today + '</lastmod>\n';
            xml += '    <changefreq>' + r.freq + '</changefreq>\n';
            xml += '    <priority>' + r.priority + '</priority>\n';
            xml += '  </url>\n';
        });
        xml += '</urlset>';
        output.textContent = xml;
    }

    copyBtn.addEventListener('click', function () { azCopyText(output.textContent, copyBtn); });

    downloadBtn.addEventListener('click', function () {
        const blob = new Blob([output.textContent], { type: 'application/xml' });
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = 'sitemap.xml';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(link.href);
    });

    addRow('https://azolatekno.com/');
    addRow('https://azolatekno.com/layanan');
    render();
})();
</script>
@endpush
