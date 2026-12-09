@extends('layouts.app')

@php
    $toolSlug = 'generator-link-whatsapp';
    $toolName = 'Generator Link WhatsApp';
    $faqs = [
        ['q' => 'Apa itu link WhatsApp wa.me?', 'a' => 'Link wa.me adalah tautan yang langsung membuka chat WhatsApp ke nomor tertentu, bahkan dengan pesan yang sudah terisi. Pelanggan tinggal menekan kirim, tanpa perlu menyimpan nomor Anda terlebih dahulu.'],
        ['q' => 'Bagaimana format nomor yang benar?', 'a' => 'Nomor harus memakai kode negara tanpa tanda plus dan tanpa angka 0 di depan, misalnya 6281234567890. Tool ini mengubah nomor seperti 0812 3456 7890 atau +62 812 3456 7890 ke format itu secara otomatis.'],
        ['q' => 'Untuk apa pesan otomatis dipakai?', 'a' => 'Pesan awal membantu Anda tahu dari mana pelanggan datang, misalnya "Halo, saya tertarik paket website dari Instagram". Cocok untuk bio media sosial, tombol di website, dan materi cetak lewat QR.'],
        ['q' => 'Apakah nomor saya disimpan?', 'a' => 'Tidak. Link dan QR dibuat di browser Anda dan tidak ada data yang dikirim ke server.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Generator Link WhatsApp',
    'heroSubtitle' => 'Buat link wa.me dengan pesan otomatis dan QR code, siap ditaruh di bio Instagram, website, atau materi promosi.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-3xl p-8 sm:p-10">
        <div class="space-y-5">
            <div>
                <label for="wa-phone" class="field-label">Nomor WhatsApp</label>
                <input type="tel" id="wa-phone" class="field-input" placeholder="cth: 0812 3456 7890" autocomplete="off">
            </div>
            <div>
                <label for="wa-msg" class="field-label">Pesan otomatis (opsional)</label>
                <textarea id="wa-msg" rows="3" class="field-input" placeholder="cth: Halo, saya tertarik dengan layanan Anda."></textarea>
            </div>
        </div>
        <p id="wa-error" class="mt-4 hidden text-sm text-red-600"></p>

        <div id="wa-result" class="mt-8 hidden border-t border-ink-100 pt-6">
            <label for="wa-link" class="field-label">Link WhatsApp</label>
            <input type="text" id="wa-link" readonly class="field-input font-mono text-xs">
            <div class="mt-3 flex flex-wrap gap-3">
                <button id="wa-copy" type="button" class="btn-primary">Salin link</button>
                <a id="wa-open" href="#" target="_blank" rel="noopener noreferrer" class="btn-outline">Buka WhatsApp</a>
                <button id="wa-dl" type="button" class="btn-outline">Unduh QR</button>
            </div>
            <div id="wa-qr" class="mt-6 inline-block rounded-2xl bg-white p-4 shadow-sm"></div>
        </div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Kenapa pakai link WhatsApp langsung?</h2>
        <p>Calon pelanggan sering enggan menyimpan nomor baru lalu mencari kontaknya di WhatsApp. Dengan link wa.me, satu ketukan langsung membuka chat dengan pesan yang sudah terisi, sehingga lebih banyak yang benar-benar menghubungi Anda.</p>

        <h3>Ide penempatan link</h3>
        <ul>
            <li>Bio Instagram dan TikTok</li>
            <li>Tombol "Pesan Sekarang" di website dan toko online</li>
            <li>Kemasan, brosur, dan spanduk lewat QR code</li>
            <li>Tambahkan parameter UTM lewat <a href="{{ url('/tools/utm-link-builder') }}">UTM Link Builder</a> bila ingin melacak sumbernya</li>
        </ul>

        <h3>Butuh website dengan tombol WhatsApp yang konversinya tinggi?</h3>
        <p>Tim <a href="{{ url('/layanan/jasa-pembuatan-website') }}">Jasa Pembuatan Website Azolatekno</a> merancang halaman yang mengarahkan pengunjung langsung ke chat.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
@include('tools.partials.copy-script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
(function () {
    const $ = function (id) { return document.getElementById(id); };

    function normalize(raw) {
        let d = raw.replace(/\D/g, '');
        if (d.startsWith('00')) d = d.slice(2);
        if (d.startsWith('0')) d = '62' + d.slice(1);
        else if (d.startsWith('8')) d = '62' + d;
        return d;
    }

    function update() {
        const raw = $('wa-phone').value.trim();
        $('wa-error').classList.add('hidden');
        if (!raw) { $('wa-result').classList.add('hidden'); return; }

        const phone = normalize(raw);
        if (phone.length < 9 || phone.length > 15) {
            $('wa-result').classList.add('hidden');
            $('wa-error').textContent = 'Nomor tidak valid. Gunakan 9 sampai 15 digit termasuk kode negara, contoh 0812 3456 7890.';
            $('wa-error').classList.remove('hidden');
            return;
        }

        const msg = $('wa-msg').value.trim();
        const link = 'https://wa.me/' + phone + (msg ? '?text=' + encodeURIComponent(msg) : '');
        $('wa-link').value = link;
        $('wa-open').href = link;

        const qr = $('wa-qr');
        qr.innerHTML = '';
        if (window.QRCode) new QRCode(qr, { text: link, width: 200, height: 200, correctLevel: QRCode.CorrectLevel.M });
        $('wa-result').classList.remove('hidden');
    }

    $('wa-phone').addEventListener('input', update);
    $('wa-msg').addEventListener('input', update);
    $('wa-copy').addEventListener('click', function () { azCopyText($('wa-link').value, $('wa-copy')); });
    $('wa-dl').addEventListener('click', function () {
        const canvas = $('wa-qr').querySelector('canvas');
        const img = $('wa-qr').querySelector('img');
        const url = canvas ? canvas.toDataURL('image/png') : (img ? img.src : null);
        if (!url) return;
        const a = document.createElement('a');
        a.href = url; a.download = 'qr-whatsapp-azolatekno.png';
        document.body.appendChild(a); a.click(); a.remove();
    });
})();
</script>
@endpush
