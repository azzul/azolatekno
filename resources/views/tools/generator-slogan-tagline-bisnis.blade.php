@extends('layouts.app')

@php
    $toolSlug = 'generator-slogan-tagline-bisnis';
    $toolName = 'Generator Slogan & Tagline Bisnis';
    $faqs = [
        ['q' => 'Apa bedanya slogan dan tagline?', 'a' => 'Keduanya sering dipakai bergantian. Secara umum, tagline lebih melekat pada identitas brand dalam jangka panjang, sedangkan slogan bisa lebih fleksibel digunakan untuk kampanye tertentu.'],
        ['q' => 'Berapa panjang slogan yang ideal?', 'a' => 'Slogan yang efektif biasanya singkat, sekitar 3-7 kata, mudah diingat, dan langsung menonjolkan satu keunggulan utama bisnis Anda.'],
        ['q' => 'Apakah slogan hasil generator ini bisa langsung dipakai?', 'a' => 'Bisa dijadikan titik awal yang baik. Namun sebaiknya disesuaikan sedikit dengan gaya bahasa dan karakter unik brand Anda agar terasa lebih otentik.'],
        ['q' => 'Apakah tagline perlu didaftarkan secara hukum?', 'a' => 'Jika tagline akan menjadi bagian penting dan permanen dari identitas brand Anda, sebaiknya didaftarkan bersama merek dagang untuk perlindungan hukum jangka panjang.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Generator Slogan & Tagline Bisnis',
    'heroSubtitle' => 'Buat slogan atau tagline yang catchy sesuai keunggulan dan bidang usaha Anda dalam sekali klik.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-2xl p-8 sm:p-10">
        <h2 class="text-xl">Buat Slogan</h2>

        <div class="mt-6 space-y-5">
            <div>
                <label class="field-label">Nama Usaha</label>
                <input type="text" id="sg-nama" class="field-input" placeholder="cth: Azolatekno">
            </div>
            <div>
                <label class="field-label">Bidang Usaha</label>
                <input type="text" id="sg-niche" class="field-input" placeholder="cth: jasa pembuatan website">
            </div>
            <div>
                <label class="field-label">Keunggulan Utama</label>
                <select id="sg-value" class="field-input">
                    <option value="kualitas">Kualitas Terbaik</option>
                    <option value="harga">Harga Terjangkau</option>
                    <option value="kecepatan">Kecepatan Layanan</option>
                    <option value="kepercayaan">Kepercayaan &amp; Reputasi</option>
                    <option value="kreativitas">Kreativitas</option>
                    <option value="kenyamanan">Kenyamanan Pelanggan</option>
                </select>
            </div>
            <button type="button" id="sg-generate" class="btn-primary w-full">Buat Slogan</button>
        </div>

        <div id="sg-result" class="mt-8 hidden border-t border-ink-100 pt-6">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-semibold text-ink-900">Pilihan Slogan untuk Anda</h3>
                <button type="button" id="sg-regenerate" class="text-sm font-semibold text-brand-700">Buat Ulang</button>
            </div>
            <div id="sg-list" class="mt-4 space-y-2"></div>
        </div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Kenapa Slogan Penting untuk Identitas Brand?</h2>
        <p>Slogan yang kuat merangkum janji dan keunggulan bisnis Anda dalam satu kalimat singkat yang mudah diingat. Slogan yang baik membantu calon pelanggan langsung memahami "kenapa harus memilih Anda" hanya dalam beberapa detik.</p>

        <h3>Cara Menggunakan Generator Slogan Ini</h3>
        <ul>
            <li>Masukkan nama usaha dan bidang usaha Anda</li>
            <li>Pilih satu keunggulan utama yang paling ingin ditonjolkan</li>
            <li>Klik "Buat Slogan" dan pilih beberapa opsi favorit</li>
            <li>Sesuaikan sedikit gaya bahasanya agar terasa lebih personal</li>
        </ul>

        <h3>Ciri Slogan yang Efektif</h3>
        <ul>
            <li>Singkat dan mudah diucapkan</li>
            <li>Fokus pada satu keunggulan utama, bukan mencoba menjelaskan semuanya</li>
            <li>Konsisten dengan pengalaman nyata yang pelanggan dapatkan</li>
        </ul>

        <h3>Butuh Branding yang Konsisten di Setiap Titik Kontak?</h3>
        <p>Slogan akan lebih kuat jika didukung logo, warna, dan tone komunikasi yang konsisten di website maupun media sosial. Tim <a href="{{ url('/layanan/jasa-pembuatan-website') }}">Jasa Pembuatan Website Azolatekno</a> membantu menghadirkan identitas brand yang utuh dan konsisten.</p>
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
    const generateBtn = el('sg-generate');
    const regenerateBtn = el('sg-regenerate');
    const resultWrap = el('sg-result');
    const listWrap = el('sg-list');

    const TEMPLATES = {
        kualitas: (nama, niche) => [`Kualitas Terbaik untuk ${niche} Anda`, `${nama}, Kualitas Nomor Satu`, `Standar Tinggi, Hasil Memuaskan`, `Kualitas yang Bisa Anda Percaya`, `${niche} Berkualitas, Hidup Lebih Mudah`],
        harga: (nama, niche) => [`${niche} Berkualitas, Harga Bersahabat`, `Hemat Tanpa Mengurangi Kualitas`, `Harga Pas di Kantong, Hasil Maksimal`, `${nama}, Solusi ${niche} Terjangkau`, `Kualitas Premium, Harga Bersahabat`],
        kecepatan: (nama, niche) => [`Cepat, Tepat, ${nama}`, `${niche} Kilat, Hasil Akurat`, `Solusi ${niche} Secepat Kilat`, `${nama}, Karena Waktu Anda Berharga`, `Gerak Cepat, Hasil Tepat`],
        kepercayaan: (nama, niche) => [`${nama}, Partner Terpercaya Anda`, `Dipercaya, Terbukti, ${nama}`, `${niche} yang Bisa Diandalkan`, `Bersama ${nama}, Lebih Tenang`, `Terpercaya Sejak Awal`],
        kreativitas: (nama, niche) => [`${niche} Penuh Kreativitas dari ${nama}`, `Ide Segar, Solusi Nyata`, `${nama}, Kreatif Tanpa Batas`, `Berani Beda, Berani Kreatif`],
        kenyamanan: (nama, niche) => [`Nyaman Bersama ${nama}`, `${niche} yang Bikin Anda Tenang`, `Kenyamanan Anda, Prioritas Kami`, `${nama}, Tenang Tanpa Ribet`],
    };
    const GENERIC = (nama, niche) => [`${nama} — ${niche} Andalan Anda`, `Bersama ${nama}, ${niche} Jadi Lebih Mudah`, `${nama}, Solusi ${niche} Anda`];

    function shuffle(arr) {
        const a = arr.slice();
        for (let i = a.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [a[i], a[j]] = [a[j], a[i]];
        }
        return a;
    }

    function generate() {
        const nama = el('sg-nama').value.trim() || 'Bisnis Anda';
        const niche = el('sg-niche').value.trim() || 'layanan Anda';
        const value = el('sg-value').value;
        const slogans = shuffle([...TEMPLATES[value](nama, niche), ...GENERIC(nama, niche)]);

        listWrap.innerHTML = slogans.map(s => `
            <button type="button" class="sg-item flex w-full items-center justify-between rounded-2xl bg-ink-50 px-4 py-3 text-left text-sm text-ink-700 hover:bg-brand-50 hover:text-brand-700">
                <span>"${s}"</span>
                <span class="ml-3 flex-none text-xs text-ink-400">Salin</span>
            </button>
        `).join('');
        listWrap.querySelectorAll('.sg-item').forEach(btn => {
            btn.addEventListener('click', function () { azCopyText(btn.querySelector('span').textContent, btn); });
        });

        resultWrap.classList.remove('hidden');
    }

    generateBtn.addEventListener('click', generate);
    regenerateBtn.addEventListener('click', generate);
})();
</script>
@endpush
