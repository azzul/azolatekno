@extends('layouts.app')

@php
    $toolSlug = 'cek-kekuatan-password';
    $toolName = 'Cek Kekuatan Password';
    $faqs = [
        ['q' => 'Apakah password yang saya ketik dikirim ke server?', 'a' => 'Tidak. Seluruh analisis dan pembuatan password berjalan di browser Anda. Tidak ada password yang dikirim, disimpan, atau dicatat. Meski begitu, sebaiknya jangan mengetik password asli yang sedang Anda pakai di situs mana pun, cukup uji pola yang serupa.'],
        ['q' => 'Bagaimana kekuatan password dihitung?', 'a' => 'Berdasarkan panjang dan variasi karakter (huruf kecil, huruf besar, angka, simbol) untuk memperkirakan entropi, lalu dikurangi bila ada pola lemah seperti password umum, urutan 123 atau abc, dan karakter berulang. Waktu tebak diperkirakan dengan 10 miliar percobaan per detik, skenario penyerang yang memiliki hash password.'],
        ['q' => 'Seberapa panjang password yang aman?', 'a' => 'Untuk akun penting, gunakan minimal 14 sampai 16 karakter. Panjang lebih berpengaruh daripada simbol rumit. Frasa sandi yang terdiri dari beberapa kata acak juga kuat dan mudah diingat.'],
        ['q' => 'Apakah password buatan tool ini aman?', 'a' => 'Ya. Password dibuat dengan generator angka acak aman milik browser (crypto.getRandomValues), bukan angka acak biasa yang bisa ditebak.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Cek Kekuatan Password',
    'heroSubtitle' => 'Ukur seberapa kuat sebuah password dan buat password acak yang aman, semuanya di browser Anda.',
])

<section class="container-app py-16 sm:py-20">
    <div class="mx-auto grid max-w-5xl gap-8 lg:grid-cols-2">
        <div class="reveal card p-8">
            <h2 class="text-xl">Uji password</h2>
            <label for="pw-input" class="field-label mt-6">Password</label>
            <div class="flex gap-2">
                <input type="password" id="pw-input" class="field-input" autocomplete="off" spellcheck="false" placeholder="Ketik untuk menguji">
                <button id="pw-toggle" type="button" class="btn-outline whitespace-nowrap" aria-pressed="false">Tampilkan</button>
            </div>
            <div class="mt-5 flex gap-1.5" aria-hidden="true">
                <span class="pw-seg h-2 flex-1 rounded-full bg-ink-100"></span><span class="pw-seg h-2 flex-1 rounded-full bg-ink-100"></span><span class="pw-seg h-2 flex-1 rounded-full bg-ink-100"></span><span class="pw-seg h-2 flex-1 rounded-full bg-ink-100"></span><span class="pw-seg h-2 flex-1 rounded-full bg-ink-100"></span>
            </div>
            <p id="pw-label" class="mt-3 text-lg font-semibold text-ink-400" aria-live="polite">Belum ada password</p>
            <p id="pw-time" class="text-sm text-ink-500"></p>
            <ul id="pw-tips" class="mt-5 space-y-2 text-sm"></ul>
        </div>

        <div class="reveal card p-8" style="transition-delay: 100ms">
            <h2 class="text-xl">Buat password acak</h2>
            <div class="mt-6 space-y-4">
                <div>
                    <div class="flex items-center justify-between"><label for="gen-len" class="field-label">Panjang</label><span id="gen-len-val" class="text-sm font-semibold text-ink-900">16</span></div>
                    <input type="range" id="gen-len" min="8" max="40" value="16" class="w-full accent-brand-600">
                </div>
                <div class="flex flex-wrap gap-5 text-sm text-ink-600">
                    <label class="flex items-center gap-2"><input type="checkbox" id="gen-upper" checked> Huruf besar</label>
                    <label class="flex items-center gap-2"><input type="checkbox" id="gen-digit" checked> Angka</label>
                    <label class="flex items-center gap-2"><input type="checkbox" id="gen-symbol" checked> Simbol</label>
                </div>
                <button id="gen-btn" type="button" class="btn-primary w-full">Buat password</button>
                <input type="text" id="gen-out" readonly class="field-input font-mono text-sm" placeholder="Password akan muncul di sini">
                <button id="gen-copy" type="button" class="btn-outline w-full">Salin password</button>
            </div>
        </div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Ciri password yang kuat</h2>
        <p>Password kuat itu panjang, tidak mudah ditebak, dan tidak dipakai di banyak akun. Satu password yang bocor di satu situs bisa dipakai penyerang untuk mencoba masuk ke akun Anda yang lain.</p>

        <h3>Kebiasaan yang aman</h3>
        <ul>
            <li>Pakai password berbeda untuk tiap akun penting, simpan di pengelola password</li>
            <li>Aktifkan verifikasi dua langkah (2FA) di email, media sosial, dan rekening</li>
            <li>Hindari tanggal lahir, nama sendiri, dan pola keyboard seperti qwerty</li>
        </ul>

        <h3>Website bisnis Anda sudah aman?</h3>
        <p>Cek juga <a href="{{ url('/tools/cek-sertifikat-ssl-website') }}">sertifikat SSL website</a> Anda, atau serahkan perawatan dan keamanannya ke <a href="{{ url('/jasa-maintenance-website') }}">jasa maintenance website Azolatekno</a>.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
@include('tools.partials.copy-script')
<script>
(function () {
    const $ = function (id) { return document.getElementById(id); };

    const COMMON = ['password', '123456', '12345678', '123456789', '1234567890', '12345', 'qwerty', 'qwerty123', 'abc123', '111111', '000000', '123123', 'iloveyou', 'admin', 'welcome', 'letmein', 'monkey', 'dragon', 'football', 'sunshine', 'master', 'login', 'passw0rd', 'password1', '1q2w3e4r', 'azerty', 'indonesia', 'bismillah', 'sayang', 'rahasia', 'kucing', 'jakarta', 'admin123'];
    const SEQ = 'abcdefghijklmnopqrstuvwxyz0123456789qwertyuiopasdfghjklzxcvbnm';

    function analyze(pw) {
        if (!pw) return null;
        const lower = pw.toLowerCase();
        const flags = { lower: /[a-z]/.test(pw), upper: /[A-Z]/.test(pw), digit: /\d/.test(pw), symbol: /[^A-Za-z0-9]/.test(pw) };
        const pool = (flags.lower ? 26 : 0) + (flags.upper ? 26 : 0) + (flags.digit ? 10 : 0) + (flags.symbol ? 33 : 0);

        const common = COMMON.indexOf(lower) > -1 || COMMON.indexOf(lower.replace(/\d+$/, '')) > -1;

        const penalized = new Array(pw.length).fill(false);
        for (let i = 0; i + 2 < lower.length; i++) {
            const tri = lower.slice(i, i + 3);
            const rev = tri.split('').reverse().join('');
            if (SEQ.indexOf(tri) > -1 || SEQ.indexOf(rev) > -1) { penalized[i] = penalized[i + 1] = penalized[i + 2] = true; }
            if (tri[0] === tri[1] && tri[1] === tri[2]) { penalized[i] = penalized[i + 1] = penalized[i + 2] = true; }
        }
        const penalty = penalized.filter(Boolean).length;
        const effective = Math.max(0, pw.length - Math.floor(penalty * 0.7));

        let bits = common ? Math.min(12, effective * Math.log2(Math.max(pool, 2))) : effective * Math.log2(Math.max(pool, 2));

        // Pola "kata + angka (+ simbol)" seperti Azola2024 atau Rahasia123! sangat mudah ditebak
        // walau terlihat bervariasi, jadi entropinya dipotong.
        const wordDigits = /^[A-Za-z]{3,}\d{1,4}[^A-Za-z0-9]?$/.test(pw) || /^[^A-Za-z0-9]?[A-Za-z]{3,}\d{1,4}$/.test(pw);
        if (wordDigits) bits *= 0.65;
        bits = Math.max(0, bits);
        const seconds = Math.pow(2, bits) / 1e10 / 2;

        return { bits: bits, seconds: seconds, flags: flags, common: common, sequences: penalty > 0, wordDigits: wordDigits, length: pw.length };
    }

    function humanTime(s) {
        if (s < 1) return 'kurang dari 1 detik';
        if (s / 31536000 > 1e12) return 'lebih dari 1 triliun tahun';
        const units = [[60, 'detik'], [60, 'menit'], [24, 'jam'], [365, 'hari'], [1000, 'tahun'], [1000, 'ribu tahun'], [1000, 'juta tahun'], [Infinity, 'miliar tahun']];
        let v = s;
        for (let i = 0; i < units.length; i++) {
            if (v < units[i][0]) return Math.round(v).toLocaleString('id-ID') + ' ' + units[i][1];
            v /= units[i][0];
        }
        return 'sangat lama';
    }

    const LEVELS = [
        { max: 28, label: 'Sangat lemah', color: 'bg-red-500', text: 'text-red-600' },
        { max: 40, label: 'Lemah', color: 'bg-orange-500', text: 'text-orange-600' },
        { max: 60, label: 'Cukup', color: 'bg-amber-500', text: 'text-amber-600' },
        { max: 80, label: 'Kuat', color: 'bg-lime-500', text: 'text-lime-600' },
        { max: Infinity, label: 'Sangat kuat', color: 'bg-emerald-500', text: 'text-emerald-600' },
    ];

    function render() {
        const a = analyze($('pw-input').value);
        const segs = document.querySelectorAll('.pw-seg');
        segs.forEach(function (s) { s.className = 'pw-seg h-2 flex-1 rounded-full bg-ink-100'; });

        if (!a) {
            $('pw-label').textContent = 'Belum ada password';
            $('pw-label').className = 'mt-3 text-lg font-semibold text-ink-400';
            $('pw-time').textContent = '';
            $('pw-tips').innerHTML = '';
            return;
        }

        let idx = LEVELS.findIndex(function (l) { return a.bits < l.max; });
        // Password pendek tidak boleh dinilai kuat berapa pun variasi karakternya.
        if (a.length < 8) idx = Math.min(idx, 1);
        else if (a.length < 12) idx = Math.min(idx, 2);
        for (let i = 0; i <= idx; i++) segs[i].className = 'pw-seg h-2 flex-1 rounded-full ' + LEVELS[idx].color;
        $('pw-label').textContent = LEVELS[idx].label;
        $('pw-label').className = 'mt-3 text-lg font-semibold ' + LEVELS[idx].text;
        // Bila label dibatasi karena password pendek, angka yang ditampilkan ikut dibatasi
        // supaya tidak bertentangan dengan label.
        const shownBits = Math.min(a.bits, LEVELS[idx].max - 1);
        const shownSeconds = shownBits < a.bits ? Math.pow(2, shownBits) / 1e10 / 2 : a.seconds;
        $('pw-time').textContent = 'Perkiraan waktu tebak: ' + humanTime(shownSeconds) + ' (' + Math.round(shownBits) + ' bit entropi)';

        const checks = [
            [a.length >= 12, 'Minimal 12 karakter'],
            [a.flags.lower && a.flags.upper, 'Campuran huruf besar dan kecil'],
            [a.flags.digit, 'Mengandung angka'],
            [a.flags.symbol, 'Mengandung simbol'],
            [!a.common, 'Bukan password yang umum dipakai'],
            [!a.sequences, 'Tanpa urutan (123, abc, qwe) atau karakter berulang'],
            [!a.wordDigits, 'Bukan pola kata diikuti angka (cth: Nama2024)'],
        ];
        $('pw-tips').innerHTML = checks.map(function (c) {
            return '<li class="flex items-center gap-2 ' + (c[0] ? 'text-emerald-700' : 'text-ink-500') + '"><span class="font-semibold">' + (c[0] ? '&#10003;' : '&#10007;') + '</span>' + c[1] + '</li>';
        }).join('');
    }

    $('pw-input').addEventListener('input', render);
    $('pw-toggle').addEventListener('click', function () {
        const show = $('pw-input').type === 'password';
        $('pw-input').type = show ? 'text' : 'password';
        $('pw-toggle').textContent = show ? 'Sembunyikan' : 'Tampilkan';
        $('pw-toggle').setAttribute('aria-pressed', String(show));
    });

    // ---------- Generator ----------
    function randomInt(max) {
        const limit = Math.floor(4294967296 / max) * max;
        const buf = new Uint32Array(1);
        do { crypto.getRandomValues(buf); } while (buf[0] >= limit);
        return buf[0] % max;
    }

    function generate() {
        const sets = ['abcdefghijklmnopqrstuvwxyz'];
        if ($('gen-upper').checked) sets.push('ABCDEFGHIJKLMNOPQRSTUVWXYZ');
        if ($('gen-digit').checked) sets.push('0123456789');
        if ($('gen-symbol').checked) sets.push('!@#$%^&*()-_=+[]{};:,.?');
        const len = parseInt($('gen-len').value, 10);
        const all = sets.join('');

        const chars = sets.map(function (s) { return s[randomInt(s.length)]; });
        while (chars.length < len) chars.push(all[randomInt(all.length)]);
        for (let i = chars.length - 1; i > 0; i--) { const j = randomInt(i + 1); const t = chars[i]; chars[i] = chars[j]; chars[j] = t; }
        $('gen-out').value = chars.join('');
    }

    $('gen-len').addEventListener('input', function () { $('gen-len-val').textContent = $('gen-len').value; });
    $('gen-btn').addEventListener('click', generate);
    $('gen-copy').addEventListener('click', function () { azCopyText($('gen-out').value, $('gen-copy')); });
    generate();
})();
</script>
@endpush
