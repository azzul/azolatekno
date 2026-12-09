@extends('layouts.app')

@php
    $toolSlug = 'pembaca-qr-kamera';
    $toolName = 'Pembaca QR Code via Kamera';
    $faqs = [
        ['q' => 'Bagaimana cara memindai QR code dengan tool ini?', 'a' => 'Klik Mulai kamera dan izinkan akses kamera, lalu arahkan ke QR code. Hasilnya muncul otomatis. Bila tidak ingin memakai kamera, unggah gambar QR dari galeri atau tangkapan layar.'],
        ['q' => 'Apakah gambar dari kamera saya dikirim ke server?', 'a' => 'Tidak. Pemindaian dilakukan di browser Anda. Video dan gambar tidak diunggah atau disimpan di server Azolatekno.'],
        ['q' => 'Kenapa tool ini tidak membuka link otomatis?', 'a' => 'Demi keamanan. QR code bisa berisi link berbahaya (phishing), jadi isi QR hanya ditampilkan dulu. Anda memutuskan sendiri apakah ingin membukanya, dan bisa memeriksanya lewat tool Cek Keamanan Link.'],
        ['q' => 'Kenapa kamera tidak bisa dibuka?', 'a' => 'Browser hanya mengizinkan kamera di halaman HTTPS dan setelah Anda memberi izin. Pastikan alamat diawali https://, izinkan Kamera lewat ikon gembok di address bar, dan tutup aplikasi lain yang sedang memakai kamera.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Pembaca QR Code via Kamera',
    'heroSubtitle' => 'Pindai QR code langsung dari kamera atau unggah gambar, tanpa instal aplikasi dan tanpa kirim data ke server.',
])

<section class="container-app py-16 sm:py-20" id="qr-app">
    <div class="reveal card mx-auto max-w-2xl p-8 sm:p-10">
        <div id="qr-frame" class="mb-6 hidden overflow-hidden rounded-2xl bg-ink-900">
            <video id="qr-video" class="aspect-video w-full object-cover" playsinline muted></video>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row">
            <button id="qr-toggle" type="button" class="btn-primary flex-1" aria-pressed="false">Mulai kamera</button>
            <label class="btn-outline flex-1 cursor-pointer">
                Unggah gambar QR
                <input id="qr-file" type="file" accept="image/*" class="sr-only">
            </label>
        </div>
        <p id="qr-status" class="mt-4 text-sm text-ink-500" role="status" aria-live="polite"></p>

        <div id="qr-result" class="mt-6 hidden rounded-2xl bg-brand-50 p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-ink-400">Isi QR code</p>
            <p id="qr-text" class="mt-2 break-all text-sm text-ink-900"></p>
            <div class="mt-4 flex flex-wrap gap-3">
                <button id="qr-copy" type="button" class="btn-primary">Salin</button>
                <a id="qr-open" href="#" target="_blank" rel="noopener noreferrer nofollow" class="btn-outline hidden">Buka link (periksa dulu)</a>
            </div>
            <p class="mt-3 text-xs text-ink-500">Sebelum membuka link dari sumber tak dikenal, cek lewat <a href="{{ url('/tools/cek-keamanan-link') }}" class="text-brand-700 underline">Cek Keamanan Link</a>.</p>
        </div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Apa itu pembaca QR code online?</h2>
        <p>Pembaca QR online adalah alat di browser yang membuka kamera atau membaca gambar, lalu mengubah pola kotak QR menjadi teks atau link di dalamnya. Berguna saat kamera bawaan HP tidak mengenali QR, atau saat Anda membaca QR dari laptop.</p>

        <h3>Tips memindai agar cepat terbaca</h3>
        <ul>
            <li>Pastikan QR code berada dalam cahaya yang cukup dan tidak silau</li>
            <li>Jaga jarak agar seluruh kotak QR terlihat penuh di kamera</li>
            <li>Untuk QR di layar komputer, gunakan fitur unggah gambar dari tangkapan layar</li>
        </ul>

        <h3>Mau membuat QR code sendiri?</h3>
        <p>Gunakan <a href="{{ url('/tools/qr-code-generator-online-gratis') }}">QR Code Generator</a> atau <a href="{{ url('/tools/generator-link-whatsapp') }}">Generator Link WhatsApp</a> kami.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
@vite('resources/js/qr-reader.js')
@endpush
