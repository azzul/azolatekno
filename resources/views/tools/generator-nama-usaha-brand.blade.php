@extends('layouts.app')

@php
    $toolSlug = 'generator-nama-usaha-brand';
    $toolName = 'Generator Nama Usaha & Brand';
    $faqs = [
        ['q' => 'Bagaimana cara memilih nama usaha yang bagus?', 'a' => 'Nama usaha yang bagus umumnya singkat, mudah diucapkan, mudah diingat, merepresentasikan bidang usaha, dan idealnya tersedia sebagai domain atau username media sosial.'],
        ['q' => 'Apakah nama yang dihasilkan tool ini dijamin belum dipakai orang lain?', 'a' => 'Tidak. Tool ini hanya membantu memunculkan ide nama. Anda tetap perlu mengecek ketersediaan nama tersebut di pendaftaran merek (DJKI/PANDI) maupun ketersediaan domain dan username media sosial sebelum digunakan resmi.'],
        ['q' => 'Berapa banyak ide nama yang bisa dihasilkan?', 'a' => 'Tool ini menghasilkan belasan ide nama sekaligus berdasarkan kata kunci dan gaya yang Anda pilih. Anda bisa klik "Buat Ulang" untuk melihat kombinasi lain.'],
        ['q' => 'Apakah saya perlu mendaftarkan merek dagang setelah menentukan nama?', 'a' => 'Sangat disarankan, terutama jika bisnis akan berkembang jangka panjang, agar nama dan logo brand Anda terlindungi secara hukum.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Generator Nama Usaha & Brand',
    'heroSubtitle' => 'Dapatkan puluhan ide nama usaha atau brand berdasarkan kata kunci dan gaya yang Anda inginkan.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-2xl p-8 sm:p-10">
        <h2 class="text-xl">Buat Ide Nama</h2>

        <div class="mt-6 space-y-5">
            <div>
                <label class="field-label">Kata Kunci Usaha</label>
                <input type="text" id="nb-keyword" class="field-input" placeholder="cth: kopi, laundry, kreasi, jaya">
            </div>
            <div>
                <label class="field-label">Gaya Nama</label>
                <select id="nb-style" class="field-input">
                    <option value="modern">Modern</option>
                    <option value="lokal">Lokal / Nusantara</option>
                    <option value="internasional">Internasional</option>
                    <option value="playful">Playful / Ceria</option>
                </select>
            </div>
            <button type="button" id="nb-generate" class="btn-primary w-full">Buat Ide Nama</button>
        </div>

        <div id="nb-result" class="mt-8 hidden border-t border-ink-100 pt-6">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-semibold text-ink-900">Ide Nama untuk Anda</h3>
                <button type="button" id="nb-regenerate" class="text-sm font-semibold text-brand-700">Buat Ulang</button>
            </div>
            <div id="nb-names" class="mt-4 grid grid-cols-1 gap-2 sm:grid-cols-2"></div>
            <p class="mt-4 text-xs text-ink-400">Cek dulu ketersediaan domain, username media sosial, dan pendaftaran merek dagang sebelum memutuskan nama secara resmi.</p>
        </div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Kenapa Nama Usaha Adalah Fondasi Branding?</h2>
        <p>Nama usaha adalah elemen branding pertama yang akan diingat calon pelanggan, sekaligus menjadi dasar dari logo, warna, tone komunikasi, hingga domain website. Nama yang tepat membuat proses branding selanjutnya jauh lebih mudah dan konsisten.</p>

        <h3>Cara Menggunakan Generator Nama Ini</h3>
        <ul>
            <li>Masukkan kata kunci yang merepresentasikan bidang atau nilai usaha Anda</li>
            <li>Pilih gaya nama yang sesuai target pasar Anda</li>
            <li>Klik "Buat Ide Nama" dan pilih beberapa kandidat favorit</li>
            <li>Cek ketersediaan domain dan media sosial sebelum memutuskan</li>
        </ul>

        <h3>Tips Memilih Nama Usaha yang Tepat</h3>
        <ul>
            <li>Pilih nama yang mudah dieja saat diucapkan lewat telepon</li>
            <li>Hindari nama yang terlalu mirip dengan kompetitor di niche yang sama</li>
            <li>Pastikan nama masih relevan meski bisnis Anda berkembang ke lini produk baru</li>
        </ul>

        <h3>Sudah Punya Nama? Saatnya Bangun Identitas Visual</h3>
        <p>Setelah nama ditentukan, langkah selanjutnya adalah membangun logo, warna, dan website yang konsisten dengan identitas tersebut. Tim <a href="{{ url('/layanan/jasa-pembuatan-website') }}">Jasa Pembuatan Website Azolatekno</a> membantu mewujudkan brand Anda secara utuh, dari tampilan hingga fungsionalitas.</p>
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
    const generateBtn = el('nb-generate');
    const regenerateBtn = el('nb-regenerate');
    const resultWrap = el('nb-result');
    const namesWrap = el('nb-names');

    function toTitle(str) {
        return str.trim().split(/\s+/).map(w => w.charAt(0).toUpperCase() + w.slice(1).toLowerCase()).join(' ');
    }

    const TEMPLATES = {
        modern: (K) => [`${K} Studio`, `${K}.id`, `${K} Hub`, `Nex${K}`, `${K} Labs`, `Modern ${K}`, `${K} Digital`, `Pro${K}`, `${K} Space`, `${K} Works`],
        lokal: (K) => [`Kedai ${K}`, `Rumah ${K}`, `Griya ${K}`, `Warung ${K}`, `${K} Nusantara`, `Sari ${K}`, `${K} Asli`, `Nusa ${K}`, `${K} Sejahtera`, `Cita ${K}`],
        internasional: (K) => [`${K} Global`, `${K} International`, `World of ${K}`, `${K} Co.`, `${K} Group`, `Global ${K}`, `${K} Inc`, `${K} Enterprise`, `Meta ${K}`, `${K} Prime`],
        playful: (K) => [`${K}ku`, `Si ${K}`, `${K} Ceria`, `${K} Kita`, `${K} Asik`, `Yuk ${K}`, `${K} Happy`, `${K} Seru`, `Kece ${K}`, `${K} Gemoy`],
    };
    const GENERIC = (K) => [`${K} Prima`, `${K} Utama`, `${K} Jaya`, `${K} Berkah`];

    function shuffle(arr) {
        const a = arr.slice();
        for (let i = a.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [a[i], a[j]] = [a[j], a[i]];
        }
        return a;
    }

    function generate() {
        const keyword = el('nb-keyword').value.trim();
        if (!keyword) { el('nb-keyword').focus(); return; }
        const K = toTitle(keyword);
        const style = el('nb-style').value;
        const names = shuffle([...TEMPLATES[style](K), ...GENERIC(K)]);

        namesWrap.innerHTML = names.map(n => `
            <button type="button" class="nb-name flex items-center justify-between rounded-2xl bg-ink-50 px-4 py-3 text-left text-sm text-ink-700 hover:bg-brand-50 hover:text-brand-700">
                <span>${n}</span>
                <span class="text-xs text-ink-400">Salin</span>
            </button>
        `).join('');
        namesWrap.querySelectorAll('.nb-name').forEach(btn => {
            btn.addEventListener('click', function () { azCopyText(btn.querySelector('span').textContent, btn); });
        });

        resultWrap.classList.remove('hidden');
    }

    generateBtn.addEventListener('click', generate);
    regenerateBtn.addEventListener('click', generate);
})();
</script>
@endpush
