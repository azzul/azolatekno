@extends('layouts.app')

@php
    $toolSlug = 'generator-hashtag-instagram-tiktok';
    $toolName = 'Generator Hashtag Instagram & TikTok';
    $faqs = [
        ['q' => 'Berapa jumlah hashtag ideal untuk satu postingan Instagram?', 'a' => 'Instagram mengizinkan hingga 30 hashtag per postingan, namun banyak praktisi merekomendasikan 8-15 hashtag yang relevan dan bervariasi (populer, niche, dan lokal) agar lebih efektif menjangkau audiens yang tepat.'],
        ['q' => 'Apakah hashtag yang sama berlaku untuk Instagram dan TikTok?', 'a' => 'Sebagian besar hashtag berbasis topik bisa digunakan di kedua platform, namun TikTok cenderung lebih menyukai hashtag yang sedang tren/viral, sementara Instagram lebih fleksibel dengan kombinasi hashtag niche dan lokal.'],
        ['q' => 'Kenapa perlu menambahkan hashtag lokal (nama kota)?', 'a' => 'Hashtag lokal membantu bisnis Anda ditemukan oleh audiens di sekitar lokasi usaha, sangat berguna untuk UMKM dan bisnis yang mengandalkan pelanggan dari area tertentu.'],
        ['q' => 'Apakah hashtag saja cukup untuk meningkatkan engagement?', 'a' => 'Hashtag membantu jangkauan (reach), namun engagement tetap paling dipengaruhi oleh kualitas konten, konsistensi posting, dan interaksi dengan audiens.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Generator Hashtag Instagram & TikTok',
    'heroSubtitle' => 'Dapatkan kumpulan hashtag populer, niche, dan lokal berdasarkan topik usaha Anda untuk memperluas jangkauan konten.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-2xl p-8 sm:p-10">
        <h2 class="text-xl">Buat Hashtag</h2>

        <div class="mt-6 space-y-5">
            <div>
                <label class="field-label">Niche / Topik Usaha</label>
                <input type="text" id="ht-niche" class="field-input" placeholder="cth: kedai kopi, fashion muslim, laundry">
            </div>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="field-label">Kota (opsional)</label>
                    <input type="text" id="ht-kota" class="field-input" placeholder="cth: Bekasi">
                </div>
                <div>
                    <label class="field-label">Nama Brand (opsional)</label>
                    <input type="text" id="ht-brand" class="field-input" placeholder="cth: Azolatekno">
                </div>
            </div>
            <button type="button" id="ht-generate" class="btn-primary w-full">Buat Hashtag</button>
        </div>

        <div id="ht-result" class="mt-8 hidden border-t border-ink-100 pt-6">
            <div id="ht-groups" class="space-y-6"></div>
            <button type="button" id="ht-copy-all" class="btn-outline mt-6 text-sm">Salin Semua Hashtag</button>
        </div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Kenapa Hashtag Masih Penting untuk Bisnis di 2026?</h2>
        <p>Hashtag berfungsi sebagai kategori pencarian di Instagram dan TikTok. Dengan hashtag yang tepat, konten Anda berpeluang ditemukan oleh audiens baru yang sedang mencari topik terkait, bukan hanya oleh follower yang sudah ada.</p>

        <h3>Cara Menggunakan Generator Hashtag Ini</h3>
        <ul>
            <li>Masukkan niche atau topik usaha Anda</li>
            <li>Isi nama kota jika ingin menjangkau audiens lokal</li>
            <li>Isi nama brand jika ingin hashtag khusus untuk membangun identitas</li>
            <li>Klik "Buat Hashtag", lalu salin hasil yang paling relevan dengan konten Anda</li>
        </ul>

        <h3>Strategi Kombinasi Hashtag yang Efektif</h3>
        <ul>
            <li><strong>Hashtag populer:</strong> menjangkau audiens luas, tapi persaingan tinggi</li>
            <li><strong>Hashtag niche:</strong> lebih spesifik, persaingan lebih rendah, audiens lebih relevan</li>
            <li><strong>Hashtag lokal:</strong> menjangkau calon pelanggan di sekitar lokasi usaha</li>
            <li><strong>Hashtag branded:</strong> membangun identitas dan memudahkan pelanggan menemukan konten UGC terkait brand Anda</li>
        </ul>

        <h3>Butuh Pengelolaan Media Sosial Secara Menyeluruh?</h3>
        <p>Hashtag hanya satu bagian kecil dari strategi social media. Tim <a href="{{ url('/layanan/optimasi-media-sosial') }}">Social Media Optimization Azolatekno</a> membantu menyusun strategi konten, jadwal posting, hingga engagement yang konsisten untuk bisnis Anda.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
@include('tools.partials.copy-script')
<script>
(function () {
    const nicheEl = document.getElementById('ht-niche');
    const kotaEl = document.getElementById('ht-kota');
    const brandEl = document.getElementById('ht-brand');
    const generateBtn = document.getElementById('ht-generate');
    const resultWrap = document.getElementById('ht-result');
    const groupsWrap = document.getElementById('ht-groups');
    const copyAllBtn = document.getElementById('ht-copy-all');

    function toTag(str) {
        return str.trim().split(/\s+/).map(w => w.charAt(0).toUpperCase() + w.slice(1).toLowerCase()).join('');
    }

    let lastResult = [];

    function generate() {
        const niche = nicheEl.value.trim();
        if (!niche) { nicheEl.focus(); return; }
        const kota = kotaEl.value.trim();
        const brand = brandEl.value.trim();
        const nicheTag = toTag(niche);
        const kotaTag = kota ? toTag(kota) : '';
        const brandTag = brand ? toTag(brand) : '';

        const groups = [];

        groups.push({
            title: 'Populer & Umum',
            tags: ['#' + nicheTag, '#' + nicheTag + 'Indonesia', '#Jualan' + nicheTag, '#Promo' + nicheTag, '#' + nicheTag + 'Online', '#UMKM' + 'Indonesia'],
        });

        groups.push({
            title: 'Niche Spesifik',
            tags: ['#' + nicheTag + 'Murah', '#' + nicheTag + 'Terbaik', '#' + nicheTag + 'Kekinian', '#' + nicheTag + 'Berkualitas', '#' + nicheTag + 'Original', '#Rekomendasi' + nicheTag],
        });

        if (kotaTag) {
            groups.push({
                title: 'Lokal (' + kota + ')',
                tags: ['#' + nicheTag + kotaTag, '#UMKM' + kotaTag, '#Bisnis' + kotaTag, '#Kuliner' + kotaTag, '#Explore' + kotaTag, '#Info' + kotaTag],
            });
        }

        if (brandTag) {
            groups.push({
                title: 'Branded',
                tags: ['#' + brandTag, '#' + brandTag + 'ID', '#' + brandTag + 'Indonesia', '#Kenali' + brandTag],
            });
        }

        lastResult = groups.flatMap(g => g.tags);

        groupsWrap.innerHTML = groups.map(g => `
            <div>
                <p class="text-sm font-semibold text-ink-900">${g.title}</p>
                <div class="mt-2 flex flex-wrap gap-2">
                    ${g.tags.map(t => `<button type="button" class="ht-tag rounded-full bg-brand-50 px-3 py-1.5 text-sm text-brand-700 hover:bg-brand-100">${t}</button>`).join('')}
                </div>
            </div>
        `).join('');

        groupsWrap.querySelectorAll('.ht-tag').forEach(btn => {
            btn.addEventListener('click', function () { azCopyText(btn.textContent, btn); });
        });

        resultWrap.classList.remove('hidden');
    }

    generateBtn.addEventListener('click', generate);
    copyAllBtn.addEventListener('click', function () { azCopyText(lastResult.join(' '), copyAllBtn); });
})();
</script>
@endpush
