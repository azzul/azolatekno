@extends('layouts.app')

@php
    $toolSlug = 'gibberlink-translator';
    $toolName = 'Gibberlink Translator';
    $faqs = [
        ['q' => 'Apa itu Gibberlink Translator?', 'a' => 'Gibberlink Translator adalah alat untuk mengubah teks menjadi suara data (encode) dan membaca suara data itu kembali menjadi teks lewat mikrofon (decode). Prosesnya berjalan di browser Anda memakai library ggwave.'],
        ['q' => 'Apakah ini menerjemahkan bahasa?', 'a' => 'Bukan. Alat ini tidak menerjemahkan Indonesia ke Inggris atau sebaliknya. Yang diubah hanyalah bentuk data: teks menjadi nada audio, lalu nada audio kembali menjadi teks yang sama persis.'],
        ['q' => 'Bagaimana cara mengujinya dengan dua perangkat?', 'a' => 'Buka halaman ini di dua perangkat. Di perangkat pertama klik "Mulai mendengarkan" dan izinkan mikrofon. Di perangkat kedua tulis teks lalu klik "Mainkan suara", dengan speaker berjarak sekitar 10 sampai 30 cm dari mikrofon perangkat pertama.'],
        ['q' => 'Kenapa mikrofon tidak bisa diakses?', 'a' => 'Browser hanya mengizinkan mikrofon di halaman HTTPS dan setelah Anda memberi izin. Pastikan alamat diawali https://, lalu izinkan Mikrofon lewat ikon gembok di address bar. Tutup juga aplikasi lain yang sedang memakai mikrofon.'],
        ['q' => 'Apa beda mode audible dan ultrasonik?', 'a' => 'Mode audible memakai nada yang terdengar telinga dan paling andal di speaker serta mikrofon biasa. Mode ultrasonik memakai frekuensi tinggi yang nyaris tak terdengar, tetapi banyak speaker dan mikrofon HP tidak mampu memproduksi atau menangkapnya.'],
        ['q' => 'Apakah teks dan suara saya dikirim ke server?', 'a' => 'Tidak. Encode, decode, dan akses mikrofon semuanya berjalan di browser Anda. Tidak ada teks maupun rekaman suara yang dikirim atau disimpan di server Azolatekno.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Gibberlink Translator: Teks ke Suara dan Suara ke Teks',
    'heroSubtitle' => 'Ubah teks menjadi suara data, lalu baca kembali lewat mikrofon. Ini encode dan decode audio, bukan terjemahan bahasa.',
])

<section class="container-app py-16 sm:py-20" id="gl-app">
    <div id="gl-warning" class="reveal mx-auto mb-8 hidden max-w-5xl rounded-2xl bg-amber-50 p-5 text-sm text-amber-800">
        Halaman ini tidak dibuka lewat HTTPS, jadi browser memblokir mikrofon. Fitur Teks ke Suara tetap bisa dipakai, tetapi untuk Suara ke Teks buka halaman ini lewat alamat yang diawali https://.
    </div>

    <div class="mx-auto grid max-w-5xl gap-8 lg:grid-cols-2">
        <div class="reveal card p-8">
            <h2 class="text-xl">Teks ke Suara</h2>
            <p class="mt-2 text-sm text-ink-500">Tulis pesan, pilih mode, lalu putar sebagai suara data.</p>

            <div class="mt-6 space-y-5">
                <div>
                    <div class="flex items-center justify-between">
                        <label for="gl-text" class="field-label">Teks yang dikirim</label>
                        <span id="gl-count" class="text-xs tabular-nums text-ink-400">0/140</span>
                    </div>
                    <textarea id="gl-text" rows="4" maxlength="140" class="field-input" placeholder="Contoh: Halo dari Azolatekno"></textarea>
                </div>
                <div>
                    <label for="gl-mode" class="field-label">Mode suara</label>
                    <select id="gl-mode" class="field-input">
                        <option value="AUDIBLE_FAST" selected>Audible cepat (disarankan)</option>
                        <option value="AUDIBLE_NORMAL">Audible normal (paling andal)</option>
                        <option value="AUDIBLE_FASTEST">Audible tercepat</option>
                        <option value="ULTRASOUND_FAST">Ultrasonik cepat (tidak semua perangkat mampu)</option>
                    </select>
                </div>
                <button id="gl-play" type="button" class="btn-primary w-full" disabled>Mainkan suara</button>
                <p id="gl-tx-status" class="text-sm text-ink-500" role="status" aria-live="polite"></p>
            </div>
        </div>

        <div class="reveal card p-8" style="transition-delay: 100ms">
            <h2 class="text-xl">Suara ke Teks</h2>
            <p class="mt-2 text-sm text-ink-500">Dengarkan suara data dari perangkat lain lewat mikrofon.</p>

            <div class="mt-6 space-y-5">
                <button id="gl-listen" type="button" class="btn-primary w-full" aria-pressed="false" disabled>Mulai mendengarkan</button>

                <div>
                    <p class="field-label">Level suara</p>
                    <div id="gl-level-track" class="h-2.5 w-full overflow-hidden rounded-full bg-ink-100" role="progressbar" aria-label="Level suara dari mikrofon" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
                        <div id="gl-level" class="h-full w-0 rounded-full bg-brand-600"></div>
                    </div>
                </div>

                <p id="gl-rx-status" class="text-sm text-ink-500" role="status" aria-live="polite"></p>

                <div>
                    <p class="field-label">Pesan terdeteksi</p>
                    <ul id="gl-log" class="space-y-2" aria-live="polite">
                        <li id="gl-log-empty" class="rounded-xl bg-ink-50 px-4 py-3 text-sm text-ink-400">Belum ada pesan. Mainkan suara dari perangkat lain.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <p class="reveal mx-auto mt-8 max-w-5xl text-center text-sm text-ink-500">Untuk hasil terbaik, dekatkan speaker ke mikrofon sekitar 10 sampai 30 cm, atur volume sedang, dan pilih ruangan yang tidak bising.</p>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Apa itu Gibberlink dan data lewat suara?</h2>
        <p>Gibberlink adalah istilah untuk komunikasi data yang dikirim sebagai nada audio, bukan lewat jaringan internet. Istilah ini dipopulerkan lewat demo dua agen AI suara yang beralih berbicara memakai nada data karena itu lebih cepat dan efisien daripada ucapan manusia. Alat di halaman ini memakai library ggwave, yang mengubah byte menjadi nada dan mengembalikannya menjadi byte lagi, lengkap dengan koreksi kesalahan.</p>

        <h3>Cara memakai Gibberlink Translator</h3>
        <ul>
            <li>Buka halaman ini di dua perangkat, misalnya dua HP atau satu HP dan satu laptop</li>
            <li>Di perangkat penerima, klik Mulai mendengarkan lalu izinkan akses mikrofon</li>
            <li>Di perangkat pengirim, tulis teks maksimal 140 karakter, pilih mode, lalu klik Mainkan suara</li>
            <li>Pesan yang terbaca muncul di daftar Pesan terdeteksi beserta jam penerimaannya</li>
        </ul>

        <h3>Batasan yang perlu diketahui</h3>
        <ul>
            <li>Panjang pesan dibatasi 140 byte, dan karakter beraksen atau emoji memakai lebih dari 1 byte</li>
            <li>Suara data tidak dienkripsi, jadi jangan mengirim kata sandi atau data sensitif</li>
            <li>Kebisingan, jarak yang jauh, dan speaker atau mikrofon berkualitas rendah bisa membuat pesan gagal terbaca</li>
            <li>Mode ultrasonik tidak didukung oleh sebagian besar speaker dan mikrofon HP</li>
        </ul>

        <h3>Butuh solusi AI atau otomasi untuk bisnis Anda?</h3>
        <p>Gibberlink Translator hanyalah eksperimen teknologi. Untuk kebutuhan nyata seperti asisten percakapan pelanggan, lihat layanan <a href="{{ url('/jasa-pembuatan-chatbot-ai') }}">pembuatan chatbot AI</a> kami, atau mulai dari website yang kuat lewat <a href="{{ url('/layanan/jasa-pembuatan-website') }}">jasa pembuatan website Azolatekno</a>.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
@vite('resources/js/gibberlink.js')
@endpush
