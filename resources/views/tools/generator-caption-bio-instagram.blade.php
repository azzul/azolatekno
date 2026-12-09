@extends('layouts.app')

@php
    $toolSlug = 'generator-caption-bio-instagram';
    $toolName = 'Generator Caption & Bio Instagram';
    $faqs = [
        ['q' => 'Berapa panjang caption Instagram yang ideal?', 'a' => 'Instagram mengizinkan hingga 2.200 karakter, namun 1-3 kalimat pertama paling menentukan karena hanya itu yang langsung terlihat sebelum pengguna menekan "selengkapnya".'],
        ['q' => 'Apakah bio Instagram bisa memakai baris baru (enter)?', 'a' => 'Bisa. Bio Instagram mendukung beberapa baris teks (maksimal 150 karakter), sehingga cocok dipisah menjadi nama usaha, keunggulan singkat, dan call-to-action.'],
        ['q' => 'Apakah hasil caption ini sudah pasti unik dan tidak duplikat dengan akun lain?', 'a' => 'Hasil dari tool ini adalah template yang disesuaikan dengan input Anda. Disarankan tetap menyesuaikan sedikit gaya bahasa agar sesuai karakter brand Anda sepenuhnya.'],
        ['q' => 'Apakah data usaha yang saya masukkan disimpan?', 'a' => 'Tidak. Semua proses pembuatan caption dan bio berjalan langsung di browser Anda, tidak ada data yang dikirim ke server.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Generator Caption & Bio Instagram',
    'heroSubtitle' => 'Buat beberapa variasi caption dan bio Instagram yang menarik untuk bisnis Anda hanya dalam beberapa detik.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-2xl p-8 sm:p-10">
        <h2 class="text-xl">Buat Caption &amp; Bio</h2>

        <div class="mt-6 space-y-5">
            <div>
                <label class="field-label">Nama Usaha</label>
                <input type="text" id="cb-nama" class="field-input" placeholder="cth: Azolatekno">
            </div>
            <div>
                <label class="field-label">Niche / Bidang Usaha</label>
                <input type="text" id="cb-niche" class="field-input" placeholder="cth: jasa pembuatan website">
            </div>
            <div>
                <label class="field-label">Keunggulan Utama</label>
                <input type="text" id="cb-value" class="field-input" placeholder="cth: proses cepat, harga bersahabat">
            </div>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="field-label">Call-to-Action</label>
                    <input type="text" id="cb-cta" class="field-input" placeholder="cth: Konsultasi gratis sekarang">
                </div>
                <div>
                    <label class="field-label">Gaya Bahasa</label>
                    <select id="cb-tone" class="field-input">
                        <option value="santai">Santai &amp; Ramah</option>
                        <option value="profesional">Profesional</option>
                        <option value="promo">Promo &amp; Heboh</option>
                    </select>
                </div>
            </div>
            <button type="button" id="cb-generate" class="btn-primary w-full">Buat Caption &amp; Bio</button>
        </div>

        <div id="cb-result" class="mt-8 hidden space-y-8 border-t border-ink-100 pt-6">
            <div>
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-ink-900">Pilihan Caption</h3>
                    <button type="button" id="cb-regenerate" class="text-sm font-semibold text-brand-700">Buat Ulang</button>
                </div>
                <div id="cb-captions" class="mt-3 space-y-3"></div>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-ink-900">Pilihan Bio</h3>
                <div id="cb-bios" class="mt-3 space-y-3"></div>
            </div>
        </div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Kenapa Caption dan Bio Instagram Penting untuk Bisnis?</h2>
        <p>Bio adalah "etalase" pertama akun bisnis Anda &mdash; dalam beberapa detik, pengunjung memutuskan apakah akan follow atau langsung pergi. Sementara caption yang menarik mendorong audiens untuk berhenti scroll, membaca, dan akhirnya melakukan aksi (like, comment, DM, atau order).</p>

        <h3>Cara Menggunakan Generator Ini</h3>
        <ul>
            <li>Isi nama usaha, niche, dan keunggulan utama bisnis Anda</li>
            <li>Tentukan call-to-action yang ingin ditonjolkan</li>
            <li>Pilih gaya bahasa yang sesuai karakter brand Anda</li>
            <li>Klik "Buat Caption & Bio", lalu pilih dan sesuaikan hasil yang paling pas</li>
        </ul>

        <h3>Tips Menyesuaikan Hasil Generator</h3>
        <ul>
            <li>Tambahkan emoji secukupnya agar lebih personal, tapi jangan berlebihan</li>
            <li>Sesuaikan CTA dengan tujuan spesifik postingan (follow, DM, kunjungi link di bio)</li>
            <li>Gunakan bio yang konsisten dengan nada bicara di seluruh caption Anda</li>
        </ul>

        <h3>Butuh Strategi Konten Sosial Media yang Konsisten?</h3>
        <p>Caption yang bagus akan lebih maksimal jika didukung strategi konten, jadwal posting, dan analisis performa yang konsisten. Tim <a href="{{ url('/layanan/optimasi-media-sosial') }}">Social Media Optimization Azolatekno</a> siap membantu mengelola akun bisnis Anda secara menyeluruh.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
@include('tools.partials.copy-script')
<script>
(function () {
    const el = id => document.getElementById(id);
    const generateBtn = el('cb-generate');
    const regenerateBtn = el('cb-regenerate');
    const resultWrap = el('cb-result');
    const captionsWrap = el('cb-captions');
    const biosWrap = el('cb-bios');

    const EMOJI = { santai: '✨', profesional: '', promo: '🔥' };

    const CAPTION_TEMPLATES = {
        santai: [
            (d) => `${EMOJI.santai} ${d.value} bareng ${d.nama}! Butuh ${d.niche}? ${d.cta} yuk~`,
            (d) => `Cari ${d.niche} yang pas buat kamu? ${d.nama} jawabannya! ${d.value}. ${d.cta} 😍`,
            (d) => `Halo Sobat! ${d.nama} hadir buat kamu yang lagi butuh ${d.niche}. ${d.value}. ${d.cta} yaa!`,
            (d) => `Psst, ${d.nama} punya ${d.niche} dengan ${d.value} loh. ${d.cta} sekarang!`,
            (d) => `${d.value}? Itu kita banget! ${d.nama} siap bantu urusan ${d.niche} kamu. ${d.cta} ✨`,
            (d) => `Ngobrolin ${d.niche} emang seru kalau sama ${d.nama}. ${d.value}. ${d.cta} sekarang juga!`,
        ],
        profesional: [
            (d) => `${d.nama} menghadirkan ${d.niche} dengan ${d.value}. ${d.cta}.`,
            (d) => `Percayakan kebutuhan ${d.niche} Anda kepada ${d.nama}. ${d.value}. ${d.cta}.`,
            (d) => `${d.nama} — solusi ${d.niche} terpercaya untuk bisnis Anda. ${d.value}. ${d.cta}.`,
            (d) => `Kami di ${d.nama} berkomitmen menghadirkan ${d.niche} dengan standar profesional. ${d.value}. ${d.cta}.`,
            (d) => `Butuh partner untuk ${d.niche}? ${d.nama} hadir dengan ${d.value}. ${d.cta} melalui tautan di bio.`,
            (d) => `${d.nama} membantu Anda mendapatkan ${d.niche} terbaik. ${d.value}. ${d.cta}.`,
        ],
        promo: [
            (d) => `🔥 PROMO! ${d.nama} kasih ${d.value} khusus buat kamu yang butuh ${d.niche}. ${d.cta} sebelum kehabisan!`,
            (d) => `Jangan sampai kelewatan! ${d.niche} dari ${d.nama} lagi ${d.value}. ${d.cta} sekarang juga!`,
            (d) => `Diskon spesial dari ${d.nama} untuk ${d.niche}. ${d.value}. ${d.cta} hari ini!`,
            (d) => `Buruan! ${d.nama} lagi kasih ${d.value} buat layanan ${d.niche}. ${d.cta} sebelum promo berakhir!`,
            (d) => `Kesempatan terbatas dari ${d.nama}: ${d.niche} dengan ${d.value}. ${d.cta} sekarang!`,
            (d) => `Promo ${d.niche} dari ${d.nama} lagi berlangsung: ${d.value}. ${d.cta}!`,
        ],
    };

    const BIO_TEMPLATES = {
        santai: [
            (d) => `${EMOJI.santai} ${d.niche} kekinian dari ${d.nama}\n${d.value}\n👉 ${d.cta}`,
            (d) => `${d.nama} | ${d.niche}\n${d.value} loh!\n👉 ${d.cta}`,
        ],
        profesional: [
            (d) => `${d.nama} | ${d.niche}\n${d.value}\n${d.cta}`,
            (d) => `${d.nama}\nPartner ${d.niche} terpercaya\n${d.value} — ${d.cta}`,
        ],
        promo: [
            (d) => `${d.nama} 🔥 ${d.niche}\n${d.value}\nPromo terbatas, ${d.cta}`,
            (d) => `${d.nama} | ${d.niche}\n${d.value}!\n${d.cta} sekarang`,
        ],
    };

    let captionOffset = 0;

    function renderList(container, items) {
        container.innerHTML = items.map(text => `
            <div class="flex items-start justify-between gap-3 rounded-2xl bg-ink-50 p-4">
                <p class="whitespace-pre-line text-sm text-ink-700">${text}</p>
                <button type="button" class="cb-copy btn-outline flex-none text-xs">Salin</button>
            </div>
        `).join('');
        container.querySelectorAll('.cb-copy').forEach((btn, i) => {
            btn.addEventListener('click', function () { azCopyText(items[i], btn); });
        });
    }

    function generate() {
        const data = {
            nama: el('cb-nama').value.trim() || 'Bisnis Anda',
            niche: el('cb-niche').value.trim() || 'produk/jasa Anda',
            value: el('cb-value').value.trim() || 'kualitas terbaik',
            cta: el('cb-cta').value.trim() || 'Hubungi kami sekarang',
        };
        const tone = el('cb-tone').value;

        const pool = CAPTION_TEMPLATES[tone];
        const picked = [];
        for (let i = 0; i < 3; i++) {
            picked.push(pool[(captionOffset + i) % pool.length](data));
        }
        renderList(captionsWrap, picked);

        const bioPool = BIO_TEMPLATES[tone];
        renderList(biosWrap, bioPool.map(fn => fn(data)));

        resultWrap.classList.remove('hidden');
    }

    generateBtn.addEventListener('click', function () { captionOffset = 0; generate(); });
    regenerateBtn.addEventListener('click', function () {
        captionOffset = (captionOffset + 3) % CAPTION_TEMPLATES[el('cb-tone').value].length;
        generate();
    });
})();
</script>
@endpush
