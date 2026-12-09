@extends('layouts.app')

@php
    $toolSlug = 'similarity-checker-duplikat-konten';
    $toolName = 'Similarity Checker (Deteksi Duplikat Konten)';
    $faqs = [
        ['q' => 'Bagaimana persentase kemiripan dihitung?', 'a' => 'Menggunakan kombinasi kemiripan kata (Jaccard similarity) dan pencocokan frasa 3 kata berurutan (3-gram) untuk mendeteksi bagian teks yang benar-benar identik, bukan hanya kata yang sama.'],
        ['q' => 'Berapa persen kemiripan yang dianggap berisiko duplikat konten?', 'a' => 'Umumnya di atas 70% dianggap berisiko tinggi duplikat konten dan sebaiknya salah satu teks ditulis ulang secara signifikan.'],
        ['q' => 'Apakah tool ini bisa membandingkan dengan website lain secara online?', 'a' => 'Tidak. Tool ini hanya membandingkan dua teks yang Anda tempel langsung, bukan mencari duplikasi di internet secara luas.'],
        ['q' => 'Apakah teks saya disimpan di server?', 'a' => 'Tidak, seluruh perbandingan dilakukan langsung di browser Anda tanpa mengirim data ke server manapun.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Similarity Checker (Deteksi Duplikat Konten)',
    'heroSubtitle' => 'Bandingkan dua teks untuk melihat persentase kemiripan, bantu deteksi risiko duplikat konten antar halaman.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-4xl p-8 sm:p-10">
        <div class="grid gap-6 sm:grid-cols-2">
            <div>
                <label class="field-label">Teks 1</label>
                <textarea id="sc-text1" rows="10" class="field-input" placeholder="Tempel teks pertama..."></textarea>
            </div>
            <div>
                <label class="field-label">Teks 2</label>
                <textarea id="sc-text2" rows="10" class="field-input" placeholder="Tempel teks kedua..."></textarea>
            </div>
        </div>
        <button id="sc-submit" type="button" class="btn-primary mt-5">Bandingkan Sekarang</button>

        <div id="sc-result" class="mt-8 hidden">
            <div class="flex flex-col items-center gap-2 text-center">
                <p class="text-5xl font-semibold" id="sc-score">-</p>
                <p class="text-sm text-ink-500" id="sc-label"></p>
            </div>

            <div id="sc-phrases-wrap" class="mt-8 hidden">
                <h3 class="text-sm font-semibold text-ink-900">Frasa yang Identik Ditemukan</h3>
                <div id="sc-phrases" class="mt-3 flex flex-wrap gap-2"></div>
            </div>
        </div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Kenapa Duplikat Konten Merugikan SEO?</h2>
        <p>Google cenderung hanya menampilkan satu versi dari konten yang mirip di hasil pencarian. Jika dua halaman di website Anda terlalu identik, salah satunya berisiko tidak terindeks optimal atau bahkan saling "bersaing" satu sama lain (keyword cannibalization).</p>

        <h3>Kapan Tool Ini Berguna?</h3>
        <ul>
            <li>Sebelum publish artikel baru, cek apakah isinya terlalu mirip dengan artikel lama</li>
            <li>Saat menulis halaman layanan untuk beberapa kota/cabang berbeda, pastikan kontennya cukup unik satu sama lain</li>
            <li>Mengecek apakah deskripsi produk hasil rewrite sudah cukup berbeda dari aslinya</li>
        </ul>

        <h3>Butuh Konten Unik untuk Banyak Halaman?</h3>
        <p>Tim <a href="{{ url('/layanan/jasa-seo-google-ai') }}">Jasa SEO Azolatekno</a> menulis konten yang genuinely berbeda untuk setiap halaman, bukan sekadar ganti nama kota di template yang sama.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
<script>
(function () {
    const text1El = document.getElementById('sc-text1');
    const text2El = document.getElementById('sc-text2');
    const submitBtn = document.getElementById('sc-submit');
    const resultEl = document.getElementById('sc-result');
    const scoreEl = document.getElementById('sc-score');
    const labelEl = document.getElementById('sc-label');
    const phrasesWrap = document.getElementById('sc-phrases-wrap');
    const phrasesEl = document.getElementById('sc-phrases');

    const STOPWORDS = new Set(['yang','dan','di','ke','dari','ini','itu','untuk','dengan','pada','adalah','akan','atau','juga','tidak','ada','sudah','saya','anda','kami','kita','dalam','oleh','sebagai','karena','jika','maka','tersebut','dapat','bisa','secara','para','se','nya','yaitu','agar','saat','ketika','antara','lebih','sangat','banyak','satu','dua','tiga']);

    function escapeHtml(str) {
        return String(str).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    function tokenize(text) {
        return (text.toLowerCase().match(/[a-z0-9À-ɏ]+/g) || []);
    }

    function jaccard(wordsA, wordsB) {
        const setA = new Set(wordsA.filter(function (w) { return !STOPWORDS.has(w) && w.length > 2; }));
        const setB = new Set(wordsB.filter(function (w) { return !STOPWORDS.has(w) && w.length > 2; }));
        if (setA.size === 0 || setB.size === 0) return 0;
        let intersection = 0;
        setA.forEach(function (w) { if (setB.has(w)) intersection++; });
        const union = setA.size + setB.size - intersection;
        return union === 0 ? 0 : intersection / union;
    }

    function findMatchingPhrases(wordsA, wordsB, n) {
        const shinglesA = new Set();
        for (let i = 0; i <= wordsA.length - n; i++) shinglesA.add(wordsA.slice(i, i + n).join(' '));
        const matches = new Set();
        for (let i = 0; i <= wordsB.length - n; i++) {
            const phrase = wordsB.slice(i, i + n).join(' ');
            if (shinglesA.has(phrase)) matches.add(phrase);
        }
        return Array.from(matches);
    }

    function runCompare() {
        const text1 = text1El.value.trim();
        const text2 = text2El.value.trim();
        if (!text1 || !text2) return;

        const wordsA = tokenize(text1);
        const wordsB = tokenize(text2);

        const jaccardScore = jaccard(wordsA, wordsB);
        const phraseMatches = findMatchingPhrases(wordsA, wordsB, 5);
        const phraseScore = wordsB.length > 0 ? Math.min(1, (phraseMatches.length * 5) / wordsB.length) : 0;

        const finalScore = Math.round((jaccardScore * 0.5 + phraseScore * 0.5) * 100);

        let label = 'Risiko Duplikat Rendah';
        let color = 'text-emerald-600';
        if (finalScore >= 70) { label = 'Risiko Duplikat Tinggi'; color = 'text-red-600'; }
        else if (finalScore >= 40) { label = 'Risiko Duplikat Sedang'; color = 'text-amber-600'; }

        scoreEl.textContent = finalScore + '%';
        scoreEl.className = 'text-5xl font-semibold ' + color;
        labelEl.textContent = label;

        if (phraseMatches.length) {
            phrasesEl.innerHTML = phraseMatches.slice(0, 15).map(function (p) {
                return '<span class="rounded-full bg-red-50 px-3 py-1.5 text-xs text-red-600">' + escapeHtml(p) + '</span>';
            }).join('');
            phrasesWrap.classList.remove('hidden');
        } else {
            phrasesWrap.classList.add('hidden');
        }

        resultEl.classList.remove('hidden');
    }

    submitBtn.addEventListener('click', runCompare);
})();
</script>
@endpush
