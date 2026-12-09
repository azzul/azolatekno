@extends('layouts.app')

@php
    $toolSlug = 'llms-txt-generator-validator';
    $toolName = 'Generator & Validator llms.txt';
    $faqs = [
        ['q' => 'Apa itu llms.txt?', 'a' => 'llms.txt adalah file teks berformat Markdown di akar situs (misalnya domainanda.com/llms.txt) yang berisi ringkasan situs dan daftar tautan penting, ditulis agar mudah dibaca model bahasa seperti ChatGPT, Claude, dan Perplexity.'],
        ['q' => 'Apa saja isi minimal llms.txt?', 'a' => 'Judul H1 berisi nama situs. Setelah itu ada ringkasan singkat dalam blockquote, lalu satu atau lebih bagian H2 yang masing-masing berisi daftar tautan Markdown dengan catatan singkat.'],
        ['q' => 'Apakah semua AI membaca llms.txt?', 'a' => 'Belum. llms.txt masih berupa usulan standar dan dukungannya bervariasi. Tetap berguna sebagai ringkasan terkurasi yang murah dibuat, tetapi jangan menggantikan sitemap, robots.txt, dan data terstruktur.'],
        ['q' => 'Di mana file ini harus diletakkan?', 'a' => 'Di folder utama situs sehingga bisa dibuka di alamat /llms.txt, sama seperti robots.txt dan sitemap.xml.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Generator & Validator llms.txt',
    'heroSubtitle' => 'Buat file llms.txt untuk situs Anda, atau periksa apakah llms.txt yang sudah ada formatnya benar.',
])

<section class="container-app py-16 sm:py-20">
    <div class="mx-auto grid max-w-5xl gap-8 lg:grid-cols-2">
        <div class="reveal card p-8">
            <h2 class="text-xl">Generator</h2>
            <div class="mt-6 space-y-4">
                <div>
                    <label for="lg-name" class="field-label">Nama situs (judul H1)</label>
                    <input type="text" id="lg-name" class="field-input" placeholder="cth: Azolatekno">
                </div>
                <div>
                    <label for="lg-summary" class="field-label">Ringkasan singkat</label>
                    <textarea id="lg-summary" rows="2" class="field-input" placeholder="cth: Agensi digital untuk website, SEO, dan AIO di Indonesia."></textarea>
                </div>
                <div id="lg-sections" class="space-y-4"></div>
                <button id="lg-add" type="button" class="btn-outline w-full">Tambah bagian</button>
                <p class="text-xs text-ink-400">Tiap baris tautan: <span class="font-mono">Judul | https://url | catatan (opsional)</span></p>
            </div>
            <label for="lg-output" class="field-label mt-6">Hasil llms.txt</label>
            <textarea id="lg-output" rows="9" readonly class="field-input font-mono text-xs"></textarea>
            <div class="mt-3 flex gap-3">
                <button id="lg-copy" type="button" class="btn-primary flex-1">Salin</button>
                <button id="lg-download" type="button" class="btn-outline flex-1">Unduh</button>
            </div>
            <p id="lg-gen-note" class="mt-3 text-xs text-amber-700"></p>
        </div>

        <div class="reveal card p-8" style="transition-delay: 100ms">
            <h2 class="text-xl">Validator</h2>
            <div class="mt-6 space-y-4">
                <div>
                    <label for="lv-url" class="field-label">Ambil dari situs (opsional)</label>
                    <div class="flex gap-2">
                        <input type="text" id="lv-url" class="field-input" placeholder="cth: azolatekno.com">
                        <button id="lv-fetch" type="button" class="btn-outline whitespace-nowrap">Ambil</button>
                    </div>
                </div>
                <div>
                    <label for="lv-text" class="field-label">Isi llms.txt</label>
                    <textarea id="lv-text" rows="10" class="field-input font-mono text-xs" placeholder="Tempel isi llms.txt di sini..."></textarea>
                </div>
                <button id="lv-check" type="button" class="btn-primary w-full">Periksa Format</button>
                <div id="lv-error" class="hidden rounded-xl bg-red-50 p-3 text-sm text-red-700"></div>
                <div id="lv-result" class="hidden space-y-2 text-sm"></div>
            </div>
        </div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Format llms.txt yang benar</h2>
        <p>llms.txt memakai Markdown sederhana: satu judul H1, ringkasan dalam blockquote, lalu bagian H2 berisi daftar tautan. Bagian bernama "Optional" menandai tautan yang boleh dilewati AI bila konteksnya terbatas.</p>

        <h3>Tips menulis llms.txt yang berguna</h3>
        <ul>
            <li>Tulis ringkasan yang menjelaskan bisnis Anda dalam satu atau dua kalimat</li>
            <li>Pilih halaman terpenting saja, bukan semua URL situs</li>
            <li>Beri catatan singkat setelah tiap tautan supaya AI tahu isinya</li>
            <li>Gunakan alamat lengkap yang diawali https://</li>
        </ul>

        <h3>Ingin situs yang siap dibaca AI secara menyeluruh?</h3>
        <p>Cek skor lengkapnya di <a href="{{ url('/tools/ai-readiness-audit') }}">AI Readiness Audit</a>, atau minta bantuan <a href="{{ url('/layanan/jasa-seo-google-ai') }}">Jasa SEO Google &amp; AI Azolatekno</a>.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
@include('tools.partials.api-fetch-script')
@include('tools.partials.copy-script')
<script>
(function () {
    const $ = function (id) { return document.getElementById(id); };

    // ---------- Generator ----------
    const sectionsEl = $('lg-sections');
    let sectionCount = 0;

    function addSection(title, lines) {
        sectionCount++;
        const wrap = document.createElement('div');
        wrap.className = 'rounded-2xl border border-ink-100 p-4';
        wrap.innerHTML =
            '<div class="flex items-center justify-between gap-2"><input type="text" class="field-input lg-title" placeholder="Judul bagian (cth: Layanan)"><button type="button" class="lg-remove text-xs text-ink-400 hover:text-red-600" aria-label="Hapus bagian">Hapus</button></div>' +
            '<textarea rows="3" class="field-input lg-lines mt-3 font-mono text-xs" placeholder="Judul | https://url | catatan"></textarea>';
        wrap.querySelector('.lg-title').value = title || '';
        wrap.querySelector('.lg-lines').value = lines || '';
        wrap.querySelector('.lg-remove').addEventListener('click', function () { wrap.remove(); build(); });
        wrap.querySelectorAll('input,textarea').forEach(function (el) { el.addEventListener('input', build); });
        sectionsEl.appendChild(wrap);
    }

    function build() {
        const name = $('lg-name').value.trim();
        const summary = $('lg-summary').value.trim().replace(/\s*\n\s*/g, ' ');
        let skipped = 0;
        let out = '';
        if (name) out += '# ' + name + '\n\n';
        if (summary) out += '> ' + summary + '\n\n';

        sectionsEl.querySelectorAll(':scope > div').forEach(function (sec) {
            const title = sec.querySelector('.lg-title').value.trim();
            const items = [];
            sec.querySelector('.lg-lines').value.split('\n').forEach(function (line) {
                if (!line.trim()) return;
                const parts = line.split('|').map(function (p) { return p.trim(); });
                if (parts.length < 2 || !/^https?:\/\//i.test(parts[1])) { skipped++; return; }
                items.push('- [' + (parts[0] || parts[1]) + '](' + parts[1] + ')' + (parts[2] ? ': ' + parts[2] : ''));
            });
            if (title && items.length) out += '## ' + title + '\n\n' + items.join('\n') + '\n\n';
        });

        $('lg-output').value = out.trim() ? out.replace(/\n{3,}/g, '\n\n').trim() + '\n' : '';
        $('lg-gen-note').textContent = skipped ? (skipped + ' baris dilewati karena formatnya salah atau alamatnya tidak diawali http(s)://.') : '';
    }

    addSection('Layanan', 'Jasa Pembuatan Website | https://domainanda.com/layanan/website | Website profesional untuk bisnis');
    addSection('Optional', 'Blog | https://domainanda.com/blog | Artikel dan panduan');
    $('lg-name').addEventListener('input', build);
    $('lg-summary').addEventListener('input', build);
    $('lg-add').addEventListener('click', function () { addSection('', ''); build(); });
    $('lg-copy').addEventListener('click', function () { azCopyText($('lg-output').value, $('lg-copy')); });
    $('lg-download').addEventListener('click', function () {
        const text = $('lg-output').value;
        if (!text) return;
        const url = URL.createObjectURL(new Blob([text], { type: 'text/plain;charset=utf-8' }));
        const a = document.createElement('a');
        a.href = url; a.download = 'llms.txt';
        document.body.appendChild(a); a.click(); a.remove();
        URL.revokeObjectURL(url);
    });
    build();

    // ---------- Validator ----------
    function validate(text) {
        const issues = [];
        const lines = text.replace(/\r\n?/g, '\n').split('\n');
        const nonEmpty = lines.findIndex(function (l) { return l.trim() !== ''; });
        if (nonEmpty === -1) return { issues: [{ level: 'error', msg: 'File kosong.' }], sections: 0, links: 0 };

        if (!/^#\s+\S/.test(lines[nonEmpty])) issues.push({ level: 'error', msg: 'Baris pertama harus judul H1, contoh: # Nama Situs.' });
        const h1s = lines.filter(function (l) { return /^#\s+\S/.test(l); }).length;
        if (h1s > 1) issues.push({ level: 'error', msg: 'Ada lebih dari satu judul H1 (' + h1s + '). Hanya satu yang diperbolehkan.' });
        if (!lines.some(function (l) { return /^>\s*\S/.test(l); })) issues.push({ level: 'warn', msg: 'Tidak ada ringkasan dalam blockquote (baris yang diawali tanda >).' });

        let sections = 0, links = 0;
        lines.forEach(function (l, i) {
            if (/^##\s+\S/.test(l)) { sections++; return; }
            if (/^\s*[-*]\s+/.test(l)) {
                const m = l.match(/^\s*[-*]\s+\[([^\]]+)\]\(([^)\s]+)\)(\s*:\s*\S.*)?\s*$/);
                if (!m) { issues.push({ level: 'warn', msg: 'Baris ' + (i + 1) + ' bukan tautan Markdown yang valid: - [Judul](https://url): catatan.' }); return; }
                links++;
                if (!/^https?:\/\//i.test(m[2])) issues.push({ level: 'warn', msg: 'Baris ' + (i + 1) + ' memakai tautan relatif, sebaiknya alamat lengkap diawali https://.' });
                else if (/^http:\/\//i.test(m[2])) issues.push({ level: 'info', msg: 'Baris ' + (i + 1) + ' memakai http, pertimbangkan https.' });
            }
        });
        if (sections === 0) issues.push({ level: 'warn', msg: 'Tidak ada bagian H2 (## Judul) yang berisi daftar tautan.' });
        if (/<\/?(div|span|p|script|style|html|body)\b/i.test(text)) issues.push({ level: 'warn', msg: 'Ditemukan tag HTML. llms.txt sebaiknya Markdown murni.' });
        if (text.length > 100000) issues.push({ level: 'warn', msg: 'Ukuran file lebih dari 100 KB, terlalu besar untuk ringkasan.' });

        return { issues: issues, sections: sections, links: links };
    }

    const STYLE = {
        error: ['bg-red-50 text-red-700', '&#10007;'],
        warn: ['bg-amber-50 text-amber-800', '!'],
        info: ['bg-ink-50 text-ink-600', 'i'],
    };

    $('lv-check').addEventListener('click', function () {
        const text = $('lv-text').value;
        $('lv-error').classList.add('hidden');
        if (!text.trim()) { $('lv-text').focus(); return; }

        const res = validate(text);
        const hasError = res.issues.some(function (i) { return i.level === 'error'; });
        let html = '<div class="rounded-xl p-3 ' + (hasError ? 'bg-red-50 text-red-700' : (res.issues.length ? 'bg-amber-50 text-amber-800' : 'bg-emerald-50 text-emerald-700')) + '">' +
            (hasError ? 'Ada kesalahan yang perlu diperbaiki.' : (res.issues.length ? 'Format dasar benar, ada saran perbaikan.' : 'Format llms.txt sudah benar.')) +
            ' <span class="opacity-80">(' + res.sections + ' bagian, ' + res.links + ' tautan)</span></div>';
        html += res.issues.map(function (i) {
            return '<div class="flex gap-2 rounded-xl p-3 ' + STYLE[i.level][0] + '"><span class="font-semibold">' + STYLE[i.level][1] + '</span><span class="break-words">' + azTool_escapeHtml(i.msg) + '</span></div>';
        }).join('');
        $('lv-result').innerHTML = html;
        $('lv-result').classList.remove('hidden');
    });

    $('lv-fetch').addEventListener('click', async function () {
        const url = $('lv-url').value.trim();
        if (!url) { $('lv-url').focus(); return; }
        const btn = $('lv-fetch');
        btn.disabled = true;
        $('lv-error').classList.add('hidden');
        try {
            const data = await azTool_postJson('{{ route('tools.api.llms-fetch') }}', { url: url });
            if (!data.found) throw new Error('llms.txt tidak ditemukan di ' + data.url + '.');
            $('lv-text').value = data.text;
            $('lv-check').click();
        } catch (e) {
            $('lv-error').textContent = e.message;
            $('lv-error').classList.remove('hidden');
        } finally {
            btn.disabled = false;
        }
    });
})();
</script>
@endpush
