@extends('layouts.app')

@php
    $toolSlug = 'konverter-morse-biner-suara';
    $toolName = 'Konverter Morse dan Biner dengan Suara';
    $faqs = [
        ['q' => 'Bagaimana kode Morse ditulis di tool ini?', 'a' => 'Titik (.) untuk bunyi pendek dan garis (-) untuk bunyi panjang. Huruf dipisahkan satu spasi dan kata dipisahkan garis miring (/). Contoh: SOS ditulis ... --- ...'],
        ['q' => 'Apa yang dilakukan tombol Putar suara?', 'a' => 'Memutar kode Morse sebagai nada beep lewat speaker. Kecepatannya bisa diatur dalam WPM (kata per menit). Semakin tinggi WPM, semakin cepat nadanya.'],
        ['q' => 'Bagaimana teks diubah menjadi biner?', 'a' => 'Setiap karakter diubah ke byte UTF-8, lalu tiap byte ditulis sebagai 8 digit biner (atau 2 digit heksadesimal). Karakter beraksen dan emoji memakai lebih dari satu byte.'],
        ['q' => 'Apakah teks saya dikirim ke server?', 'a' => 'Tidak. Semua konversi dan pemutaran suara berjalan di browser Anda.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Konverter Morse dan Biner dengan Suara',
    'heroSubtitle' => 'Ubah teks ke kode Morse dan biner atau sebaliknya, lalu putar Morse sebagai nada beep.',
])

<section class="container-app py-16 sm:py-20">
    <div class="mx-auto grid max-w-5xl gap-8 lg:grid-cols-2">
        <div class="reveal card p-8">
            <h2 class="text-xl">Teks dan Morse</h2>
            <label for="mo-text" class="field-label mt-6">Teks</label>
            <textarea id="mo-text" rows="3" class="field-input" placeholder="cth: SOS Azolatekno"></textarea>
            <label for="mo-code" class="field-label mt-4">Kode Morse</label>
            <textarea id="mo-code" rows="3" class="field-input font-mono" placeholder="... --- ..."></textarea>
            <p id="mo-warn" class="mt-2 hidden text-xs text-amber-700"></p>

            <div class="mt-5">
                <div class="flex items-center justify-between"><label for="mo-wpm" class="field-label">Kecepatan</label><span id="mo-wpm-val" class="text-sm font-semibold text-ink-900">15 WPM</span></div>
                <input type="range" id="mo-wpm" min="5" max="30" value="15" class="w-full accent-brand-600">
            </div>
            <div class="mt-4 flex gap-3">
                <button id="mo-play" type="button" class="btn-primary flex-1">Putar suara</button>
                <button id="mo-stop" type="button" class="btn-outline flex-1" disabled>Berhenti</button>
            </div>
        </div>

        <div class="reveal card p-8" style="transition-delay: 100ms">
            <h2 class="text-xl">Teks dan Biner</h2>
            <label for="bi-base" class="field-label mt-6">Format</label>
            <select id="bi-base" class="field-input">
                <option value="2">Biner (8 digit per byte)</option>
                <option value="16">Heksadesimal (2 digit per byte)</option>
            </select>
            <label for="bi-text" class="field-label mt-4">Teks</label>
            <textarea id="bi-text" rows="3" class="field-input" placeholder="cth: Halo"></textarea>
            <label for="bi-code" class="field-label mt-4">Hasil</label>
            <textarea id="bi-code" rows="3" class="field-input font-mono text-xs" placeholder="01001000 01100001 ..."></textarea>
            <p id="bi-warn" class="mt-2 hidden text-xs text-amber-700"></p>
        </div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Apa itu kode Morse dan biner?</h2>
        <p>Kode Morse mengubah huruf menjadi rangkaian bunyi pendek dan panjang, sedangkan biner menuliskan data sebagai deretan 0 dan 1 yang dipahami komputer. Keduanya cara sederhana mengirim pesan memakai hanya dua keadaan.</p>

        <h3>Pesan lewat suara antar perangkat</h3>
        <p>Untuk mengirim teks sebagai suara data yang bisa dibaca perangkat lain lewat mikrofon, coba <a href="{{ url('/tools/gibberlink-translator') }}">Gibberlink Translator</a>.</p>

        <h3>Suka eksperimen teknologi?</h3>
        <p>Lihat kumpulan tool lainnya di <a href="{{ url('/tools') }}">halaman Tools Gratis Azolatekno</a>.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
<script>
(function () {
    const $ = function (id) { return document.getElementById(id); };

    const MORSE = {
        A: '.-', B: '-...', C: '-.-.', D: '-..', E: '.', F: '..-.', G: '--.', H: '....', I: '..', J: '.---', K: '-.-', L: '.-..', M: '--',
        N: '-.', O: '---', P: '.--.', Q: '--.-', R: '.-.', S: '...', T: '-', U: '..-', V: '...-', W: '.--', X: '-..-', Y: '-.--', Z: '--..',
        '0': '-----', '1': '.----', '2': '..---', '3': '...--', '4': '....-', '5': '.....', '6': '-....', '7': '--...', '8': '---..', '9': '----.',
        '.': '.-.-.-', ',': '--..--', '?': '..--..', "'": '.----.', '!': '-.-.--', '/': '-..-.', '(': '-.--.', ')': '-.--.-', '&': '.-...',
        ':': '---...', ';': '-.-.-.', '=': '-...-', '+': '.-.-.', '-': '-....-', '_': '..--.-', '"': '.-..-.', '$': '...-..-', '@': '.--.-.',
    };
    const REVERSE = {};
    Object.keys(MORSE).forEach(function (k) { REVERSE[MORSE[k]] = k; });

    function textToMorse(text) {
        const unknown = [];
        const out = text.toUpperCase().split(/\s+/).filter(Boolean).map(function (word) {
            return word.split('').map(function (ch) {
                if (MORSE[ch]) return MORSE[ch];
                if (unknown.indexOf(ch) === -1) unknown.push(ch);
                return '';
            }).filter(Boolean).join(' ');
        }).filter(Boolean).join(' / ');
        return { code: out, unknown: unknown };
    }

    function morseToText(code) {
        const unknown = [];
        const out = code.trim().split(/\s*\/\s*|\s{3,}/).map(function (word) {
            return word.trim().split(/\s+/).filter(Boolean).map(function (sym) {
                if (REVERSE[sym]) return REVERSE[sym];
                unknown.push(sym);
                return '?';
            }).join('');
        }).join(' ');
        return { text: out, unknown: unknown };
    }

    let guard = false;
    $('mo-text').addEventListener('input', function () {
        if (guard) return; guard = true;
        const r = textToMorse($('mo-text').value);
        $('mo-code').value = r.code;
        const w = $('mo-warn');
        w.textContent = r.unknown.length ? 'Karakter tidak punya padanan Morse dan dilewati: ' + r.unknown.join(' ') : '';
        w.classList.toggle('hidden', !r.unknown.length);
        guard = false;
    });
    $('mo-code').addEventListener('input', function () {
        if (guard) return; guard = true;
        const r = morseToText($('mo-code').value);
        $('mo-text').value = r.text;
        const w = $('mo-warn');
        w.textContent = r.unknown.length ? 'Kode tidak dikenali: ' + r.unknown.join(' ') : '';
        w.classList.toggle('hidden', !r.unknown.length);
        guard = false;
    });

    // ---------- Suara Morse ----------
    let ctx = null, nodes = [], endTimer = null;

    function stopSound() {
        nodes.forEach(function (n) { try { n.stop(); } catch (e) {} });
        nodes = [];
        clearTimeout(endTimer);
        $('mo-play').disabled = false;
        $('mo-stop').disabled = true;
    }

    $('mo-wpm').addEventListener('input', function () { $('mo-wpm-val').textContent = $('mo-wpm').value + ' WPM'; });
    $('mo-stop').addEventListener('click', stopSound);
    $('mo-play').addEventListener('click', async function () {
        const code = $('mo-code').value.trim();
        if (!code) { $('mo-code').focus(); return; }
        const Ctx = window.AudioContext || window.webkitAudioContext;
        if (!Ctx) return;
        if (!ctx) ctx = new Ctx();
        await ctx.resume();

        const unit = 1.2 / parseInt($('mo-wpm').value, 10);
        let t = ctx.currentTime + 0.1;
        for (const ch of code) {
            if (ch === '.' || ch === '-') {
                const dur = ch === '.' ? unit : unit * 3;
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.frequency.value = 650;
                gain.gain.setValueAtTime(0, t);
                gain.gain.linearRampToValueAtTime(0.4, t + 0.005);
                gain.gain.setValueAtTime(0.4, t + dur - 0.005);
                gain.gain.linearRampToValueAtTime(0, t + dur);
                osc.connect(gain); gain.connect(ctx.destination);
                osc.start(t); osc.stop(t + dur + 0.01);
                nodes.push(osc);
                t += dur + unit;
            } else if (ch === ' ') {
                t += unit * 2;
            } else if (ch === '/') {
                t += unit * 3;
            }
        }
        $('mo-play').disabled = true;
        $('mo-stop').disabled = false;
        endTimer = setTimeout(stopSound, Math.max(0, (t - ctx.currentTime) * 1000) + 200);
    });

    // ---------- Biner / Heksadesimal ----------
    const enc = new TextEncoder();
    const dec = new TextDecoder('utf-8', { fatal: true });

    function textToBase(text, base) {
        const width = base === 2 ? 8 : 2;
        return Array.from(enc.encode(text)).map(function (b) { return b.toString(base).padStart(width, '0'); }).join(' ');
    }

    function baseToText(code, base) {
        const tokens = code.trim().split(/[\s,]+/).filter(Boolean);
        const valid = base === 2 ? /^[01]{1,8}$/ : /^[0-9a-fA-F]{1,2}$/;
        if (!tokens.length) return { text: '' };
        if (!tokens.every(function (t) { return valid.test(t); })) return { error: 'Ada bagian yang bukan ' + (base === 2 ? 'biner 8 digit' : 'heksadesimal 2 digit') + '.' };
        try {
            return { text: dec.decode(new Uint8Array(tokens.map(function (t) { return parseInt(t, base); }))) };
        } catch (e) {
            return { error: 'Urutan byte bukan teks UTF-8 yang valid.' };
        }
    }

    function biWarn(msg) { $('bi-warn').textContent = msg || ''; $('bi-warn').classList.toggle('hidden', !msg); }
    let guard2 = false;
    $('bi-text').addEventListener('input', function () {
        if (guard2) return; guard2 = true;
        $('bi-code').value = textToBase($('bi-text').value, parseInt($('bi-base').value, 10));
        biWarn('');
        guard2 = false;
    });
    $('bi-code').addEventListener('input', function () {
        if (guard2) return; guard2 = true;
        const r = baseToText($('bi-code').value, parseInt($('bi-base').value, 10));
        if (r.error) biWarn(r.error); else { biWarn(''); $('bi-text').value = r.text; }
        guard2 = false;
    });
    $('bi-base').addEventListener('change', function () {
        $('bi-code').value = textToBase($('bi-text').value, parseInt($('bi-base').value, 10));
        biWarn('');
    });
})();
</script>
@endpush
