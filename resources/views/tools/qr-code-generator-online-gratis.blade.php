@extends('layouts.app')

@php
    $toolSlug = 'qr-code-generator-online-gratis';
    $toolName = 'QR Code Generator Online Gratis';
    $faqs = [
        ['q' => 'Apakah kode QR yang dibuat di sini berlaku selamanya?', 'a' => 'Ya. QR code yang dihasilkan berupa gambar statis berisi data yang Anda masukkan langsung (bukan link pintasan/shortener), sehingga tidak akan kedaluwarsa atau berhenti berfungsi.'],
        ['q' => 'Untuk apa saja QR code bisa digunakan dalam bisnis?', 'a' => 'QR code cocok untuk link menu digital di meja restoran, katalog produk, link WhatsApp order cepat, akses WiFi tamu, hingga link ke profil media sosial pada materi promosi cetak seperti brosur atau kartu nama.'],
        ['q' => 'Apakah data yang saya masukkan untuk membuat QR dikirim ke server?', 'a' => 'Tidak. QR code dibuat sepenuhnya di browser Anda (client-side), sehingga nomor WhatsApp, password WiFi, atau data lain yang Anda masukkan tidak pernah dikirim ke server manapun.'],
        ['q' => 'Format gambar apa yang dihasilkan?', 'a' => 'Hasil bisa diunduh dalam format PNG dengan resolusi sesuai ukuran yang Anda pilih, siap dicetak di brosur, stiker, atau materi promosi lainnya.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'QR Code Generator Online Gratis',
    'heroSubtitle' => 'Buat kode QR untuk link WhatsApp, akun sosial media, WiFi, atau teks bebas, lalu langsung unduh dalam format gambar.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-2xl p-8 sm:p-10">
        <h2 class="text-xl">Buat QR Code</h2>

        <div class="mt-6 space-y-5">
            <div>
                <label class="field-label">Jenis QR Code</label>
                <select id="qr-type" class="field-input">
                    <option value="text">Link / Teks Bebas</option>
                    <option value="whatsapp">Link WhatsApp</option>
                    <option value="wifi">Akses WiFi</option>
                </select>
            </div>

            <div id="qr-fields-text" class="space-y-4">
                <div>
                    <label class="field-label">URL atau Teks</label>
                    <input type="text" id="qr-text-value" class="field-input" placeholder="https://instagram.com/azolatekno">
                </div>
            </div>

            <div id="qr-fields-whatsapp" class="hidden space-y-4">
                <div>
                    <label class="field-label">Nomor WhatsApp</label>
                    <input type="text" id="qr-wa-number" class="field-input" placeholder="08123456789">
                </div>
                <div>
                    <label class="field-label">Pesan Otomatis (opsional)</label>
                    <input type="text" id="qr-wa-message" class="field-input" placeholder="cth: Halo, saya mau tanya-tanya produk">
                </div>
            </div>

            <div id="qr-fields-wifi" class="hidden space-y-4">
                <div>
                    <label class="field-label">Nama WiFi (SSID)</label>
                    <input type="text" id="qr-wifi-ssid" class="field-input" placeholder="cth: WiFi-Toko-Kami">
                </div>
                <div>
                    <label class="field-label">Password WiFi</label>
                    <input type="text" id="qr-wifi-password" class="field-input" placeholder="Password WiFi">
                </div>
                <div>
                    <label class="field-label">Jenis Keamanan</label>
                    <select id="qr-wifi-enc" class="field-input">
                        <option value="WPA">WPA/WPA2</option>
                        <option value="WEP">WEP</option>
                        <option value="nopass">Tanpa Password</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="field-label">Ukuran</label>
                <select id="qr-size" class="field-input">
                    <option value="200">Kecil (200x200 px)</option>
                    <option value="300" selected>Sedang (300x300 px)</option>
                    <option value="500">Besar (500x500 px)</option>
                </select>
            </div>

            <button type="button" id="qr-generate" class="btn-primary w-full">Buat QR Code</button>
        </div>

        <div id="qr-result" class="mt-8 hidden flex-col items-center border-t border-ink-100 pt-6 text-center">
            <div id="qr-canvas-wrap" class="inline-block rounded-2xl bg-white p-4 shadow-sm"></div>
            <button type="button" id="qr-download" class="btn-outline mt-5 text-sm">Unduh PNG</button>
        </div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Apa itu QR Code dan Kenapa Berguna untuk Bisnis?</h2>
        <p>QR code adalah kode dua dimensi yang bisa dipindai kamera ponsel untuk langsung membuka link, mengirim pesan, atau menghubungkan ke jaringan WiFi tanpa perlu mengetik manual. Untuk bisnis, ini mempercepat interaksi pelanggan tanpa hambatan.</p>

        <h3>Cara Menggunakan QR Code Generator Ini</h3>
        <ul>
            <li>Pilih jenis QR: link/teks bebas, WhatsApp, atau akses WiFi</li>
            <li>Isi data sesuai jenis yang dipilih</li>
            <li>Pilih ukuran gambar sesuai kebutuhan (kecil untuk digital, besar untuk cetak)</li>
            <li>Klik "Buat QR Code", lalu unduh hasilnya dalam format PNG</li>
        </ul>

        <h3>Contoh Penggunaan QR Code untuk UMKM</h3>
        <ul>
            <li>Tempel QR link WhatsApp di kasir agar pelanggan mudah order ulang</li>
            <li>Cetak QR menu digital di meja restoran atau kafe</li>
            <li>Sematkan QR akses WiFi tamu di ruang tunggu atau kafe</li>
            <li>Cantumkan QR link Instagram/TikTok di kartu nama atau kemasan produk</li>
        </ul>

        <h3>Ingin QR Code Terintegrasi dengan Strategi Promosi?</h3>
        <p>QR code paling efektif jika diarahkan ke halaman yang memang dirancang untuk konversi, misalnya katalog produk atau profil media sosial yang aktif. Tim <a href="{{ url('/layanan/optimasi-media-sosial') }}">Social Media Optimization Azolatekno</a> membantu memastikan setiap titik kontak digital bisnis Anda, termasuk QR code, benar-benar mendukung pertumbuhan bisnis.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
(function () {
    const el = id => document.getElementById(id);
    const typeEl = el('qr-type');
    const sizeEl = el('qr-size');
    const generateBtn = el('qr-generate');
    const downloadBtn = el('qr-download');
    const resultWrap = el('qr-result');
    const canvasWrap = el('qr-canvas-wrap');

    const fieldGroups = {
        text: el('qr-fields-text'),
        whatsapp: el('qr-fields-whatsapp'),
        wifi: el('qr-fields-wifi'),
    };

    typeEl.addEventListener('change', function () {
        Object.keys(fieldGroups).forEach(k => fieldGroups[k].classList.toggle('hidden', k !== typeEl.value));
    });

    function escapeWifi(str) {
        return str.replace(/([\\;,:"])/g, '\\$1');
    }

    function buildContent() {
        const type = typeEl.value;
        if (type === 'whatsapp') {
            let phone = el('qr-wa-number').value.replace(/\D/g, '');
            if (phone.startsWith('0')) phone = '62' + phone.slice(1);
            const message = el('qr-wa-message').value.trim();
            return 'https://wa.me/' + phone + (message ? '?text=' + encodeURIComponent(message) : '');
        }
        if (type === 'wifi') {
            const ssid = escapeWifi(el('qr-wifi-ssid').value.trim());
            const enc = el('qr-wifi-enc').value;
            const pass = enc === 'nopass' ? '' : escapeWifi(el('qr-wifi-password').value.trim());
            return 'WIFI:T:' + enc + ';S:' + ssid + ';P:' + pass + ';;';
        }
        return el('qr-text-value').value.trim();
    }

    generateBtn.addEventListener('click', function () {
        const content = buildContent();
        if (!content) return;
        const size = parseInt(sizeEl.value, 10);
        canvasWrap.innerHTML = '';
        new QRCode(canvasWrap, {
            text: content,
            width: size,
            height: size,
            correctLevel: QRCode.CorrectLevel.M,
        });
        resultWrap.classList.remove('hidden');
        resultWrap.style.display = 'flex';
    });

    downloadBtn.addEventListener('click', function () {
        const canvas = canvasWrap.querySelector('canvas');
        const img = canvasWrap.querySelector('img');
        const dataUrl = canvas ? canvas.toDataURL('image/png') : (img ? img.src : null);
        if (!dataUrl) return;
        const link = document.createElement('a');
        link.href = dataUrl;
        link.download = 'qr-code-azolatekno.png';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    });
})();
</script>
@endpush
