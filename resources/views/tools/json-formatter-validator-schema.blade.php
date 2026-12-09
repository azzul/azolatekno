@extends('layouts.app')

@php
    $toolSlug = 'json-formatter-validator-schema';
    $toolName = 'JSON Formatter, Validator & JSON ke Schema';
    $faqs = [
        ['q' => 'Apakah data JSON saya dikirim ke server?', 'a' => 'Tidak. Semua proses berjalan di browser Anda. Tidak ada JSON yang dikirim atau disimpan di server Azolatekno, jadi aman dipakai untuk data kerja.'],
        ['q' => 'Apa yang dilakukan tombol Validasi?', 'a' => 'Memeriksa apakah teks adalah JSON yang sah. Bila tidak, pesan kesalahan dari browser ditampilkan beserta posisi masalahnya, misalnya koma berlebih atau tanda kutip yang hilang.'],
        ['q' => 'Seberapa akurat JSON Schema yang dihasilkan?', 'a' => 'Schema dibuat dengan menebak dari satu contoh data (draft 2020-12): tipe tiap nilai, properti objek, dan properti yang wajib ada. Anggap sebagai kerangka awal yang perlu Anda sempurnakan, misalnya menambah batas nilai atau format.'],
        ['q' => 'Kenapa JSON dengan komentar atau koma di akhir ditolak?', 'a' => 'Standar JSON tidak mengizinkan komentar, koma di akhir daftar, maupun tanda kutip tunggal. Itu sebabnya parser browser menolaknya.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'JSON Formatter, Validator & JSON ke Schema',
    'heroSubtitle' => 'Rapikan, validasi, minify, urutkan kunci, dan buat JSON Schema dari data JSON Anda langsung di browser.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal mx-auto max-w-5xl">
        <div class="grid gap-6 lg:grid-cols-2">
            <div class="card p-6">
                <label for="js-input" class="field-label">JSON masukan</label>
                <textarea id="js-input" rows="16" class="field-input font-mono text-xs" spellcheck="false" placeholder='{"nama":"Azolatekno","layanan":["website","seo"]}'></textarea>
            </div>
            <div class="card p-6">
                <label for="js-output" class="field-label">Hasil</label>
                <textarea id="js-output" rows="16" readonly class="field-input font-mono text-xs" spellcheck="false"></textarea>
            </div>
        </div>

        <div class="mt-5 flex flex-wrap gap-3">
            <button type="button" class="btn-primary" data-act="format2">Format (2 spasi)</button>
            <button type="button" class="btn-outline" data-act="format4">Format (4 spasi)</button>
            <button type="button" class="btn-outline" data-act="minify">Minify</button>
            <button type="button" class="btn-outline" data-act="sort">Urutkan kunci</button>
            <button type="button" class="btn-outline" data-act="validate">Validasi</button>
            <button type="button" class="btn-outline" data-act="schema">Buat JSON Schema</button>
            <button type="button" id="js-copy" class="btn-outline">Salin hasil</button>
        </div>
        <p id="js-status" class="mt-4 text-sm text-ink-500" role="status" aria-live="polite"></p>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Kapan JSON Formatter dan Schema berguna?</h2>
        <p>JSON adalah format utama pertukaran data antar aplikasi, API, dan AI. Merapikan JSON memudahkan membaca, validasi menangkap kesalahan sebelum dikirim, dan JSON Schema membantu mendefinisikan bentuk data yang diharapkan, misalnya untuk keluaran terstruktur dari model AI.</p>

        <h3>Fungsi tiap tombol</h3>
        <ul>
            <li><strong>Format</strong> merapikan indentasi agar mudah dibaca</li>
            <li><strong>Minify</strong> menghapus spasi untuk memperkecil ukuran</li>
            <li><strong>Urutkan kunci</strong> mengurutkan properti objek secara alfabet, berguna untuk membandingkan dua JSON</li>
            <li><strong>Buat JSON Schema</strong> menebak schema dari contoh data Anda</li>
        </ul>

        <h3>Butuh integrasi API atau sistem custom?</h3>
        <p>Tim Azolatekno membangun <a href="{{ url('/jasa-pembuatan-sistem-informasi') }}">sistem informasi dan integrasi API custom</a> untuk kebutuhan bisnis Anda.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
@include('tools.partials.copy-script')
<script>
(function () {
    const inputEl = document.getElementById('js-input');
    const outputEl = document.getElementById('js-output');
    const statusEl = document.getElementById('js-status');

    function setStatus(msg, tone) {
        statusEl.textContent = msg;
        statusEl.className = 'mt-4 text-sm ' + (tone === 'error' ? 'text-red-600' : tone === 'ok' ? 'text-brand-700' : 'text-ink-500');
    }

    function parse() {
        const raw = inputEl.value.trim();
        if (!raw) { setStatus('Tempel JSON di kolom masukan lebih dulu.', 'error'); return { ok: false }; }
        try {
            return { ok: true, value: JSON.parse(raw) };
        } catch (e) {
            setStatus('JSON tidak valid: ' + e.message, 'error');
            outputEl.value = '';
            return { ok: false };
        }
    }

    function sortKeys(v) {
        if (Array.isArray(v)) return v.map(sortKeys);
        if (v && typeof v === 'object') {
            const out = {};
            Object.keys(v).sort().forEach(function (k) { out[k] = sortKeys(v[k]); });
            return out;
        }
        return v;
    }

    function typeOf(v) {
        if (v === null) return 'null';
        if (Array.isArray(v)) return 'array';
        if (typeof v === 'number') return Number.isInteger(v) ? 'integer' : 'number';
        return typeof v;
    }

    function infer(v) {
        const t = typeOf(v);
        if (t === 'object') {
            const props = {};
            Object.keys(v).forEach(function (k) { props[k] = infer(v[k]); });
            return { type: 'object', properties: props, required: Object.keys(v) };
        }
        if (t === 'array') {
            const s = { type: 'array' };
            if (v.length) s.items = v.map(infer).reduce(merge);
            return s;
        }
        return { type: t };
    }

    function sameType(a, b) {
        return a.type === b.type || (['integer', 'number'].indexOf(a.type) > -1 && ['integer', 'number'].indexOf(b.type) > -1);
    }

    function merge(a, b) {
        if (a.anyOf || b.anyOf) {
            const list = (a.anyOf || [a]).concat(b.anyOf || [b]);
            const out = [];
            list.forEach(function (s) {
                const i = out.findIndex(function (x) { return sameType(x, s); });
                if (i === -1) out.push(s); else out[i] = merge(out[i], s);
            });
            return out.length === 1 ? out[0] : { anyOf: out };
        }
        if (!sameType(a, b)) return { anyOf: [a, b] };
        if (a.type === 'object') {
            const props = {};
            Object.keys(a.properties).concat(Object.keys(b.properties)).forEach(function (k) {
                if (props[k]) return;
                props[k] = a.properties[k] && b.properties[k] ? merge(a.properties[k], b.properties[k]) : (a.properties[k] || b.properties[k]);
            });
            return { type: 'object', properties: props, required: a.required.filter(function (k) { return b.required.indexOf(k) > -1; }) };
        }
        if (a.type === 'array') {
            const s = { type: 'array' };
            if (a.items && b.items) s.items = merge(a.items, b.items); else if (a.items || b.items) s.items = a.items || b.items;
            return s;
        }
        if (a.type !== b.type) return { type: 'number' };
        return a;
    }

    function cleanRequired(s) {
        if (s.required && !s.required.length) delete s.required;
        if (s.properties) Object.keys(s.properties).forEach(function (k) { cleanRequired(s.properties[k]); });
        if (s.items) cleanRequired(s.items);
        if (s.anyOf) s.anyOf.forEach(cleanRequired);
        return s;
    }

    const actions = {
        format2: function (v) { outputEl.value = JSON.stringify(v, null, 2); setStatus('Berhasil dirapikan (2 spasi).', 'ok'); },
        format4: function (v) { outputEl.value = JSON.stringify(v, null, 4); setStatus('Berhasil dirapikan (4 spasi).', 'ok'); },
        minify: function (v) { outputEl.value = JSON.stringify(v); setStatus('Berhasil di-minify. Ukuran ' + outputEl.value.length + ' karakter.', 'ok'); },
        sort: function (v) { outputEl.value = JSON.stringify(sortKeys(v), null, 2); setStatus('Kunci berhasil diurutkan.', 'ok'); },
        validate: function (v) { outputEl.value = ''; setStatus('JSON valid. Tipe teratas: ' + typeOf(v) + '.', 'ok'); },
        schema: function (v) {
            const schema = Object.assign({ $schema: 'https://json-schema.org/draft/2020-12/schema' }, cleanRequired(infer(v)));
            outputEl.value = JSON.stringify(schema, null, 2);
            setStatus('JSON Schema dibuat dari contoh data. Periksa dan sempurnakan sebelum dipakai.', 'ok');
        },
    };

    document.querySelectorAll('[data-act]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const res = parse();
            if (res.ok) actions[btn.getAttribute('data-act')](res.value);
        });
    });

    document.getElementById('js-copy').addEventListener('click', function () {
        if (!outputEl.value) { setStatus('Belum ada hasil untuk disalin.', 'error'); return; }
        azCopyText(outputEl.value, document.getElementById('js-copy'));
    });
})();
</script>
@endpush
