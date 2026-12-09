@extends('layouts.app')

@php
    $toolSlug = 'skor-keterbacaan-konten';
    $toolName = 'Skor Keterbacaan Konten (Readability)';
    $faqs = [
        ['q' => 'Bagaimana skor keterbacaan ini dihitung?', 'a' => 'Skor dihitung dari kombinasi rata-rata panjang kalimat (jumlah kata per kalimat) dan rata-rata jumlah suku kata per kata, dua indikator utama yang mempengaruhi seberapa mudah sebuah teks dipahami pembaca.'],
        ['q' => 'Apakah ini sama dengan Flesch Reading Ease?', 'a' => 'Konsepnya terinspirasi dari metode tersebut, namun disesuaikan untuk pola Bahasa Indonesia karena formula Flesch asli dikalibrasi khusus untuk Bahasa Inggris.'],
        ['q' => 'Kalimat seperti apa yang dianggap terlalu panjang?', 'a' => 'Kalimat dengan lebih dari 25 kata umumnya mulai sulit diikuti pembaca dan berisiko membuat maksud tulisan kabur.'],
        ['q' => 'Apakah teks saya disimpan di server?', 'a' => 'Tidak. Seluruh analisis dilakukan langsung di browser Anda, teks tidak dikirim ke server manapun.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Skor Keterbacaan Konten (Readability)',
    'heroSubtitle' => 'Analisis keterbacaan artikel Bahasa Indonesia Anda: panjang kalimat, variasi kata, dan saran perbaikan agar lebih mudah dibaca.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-3xl p-8 sm:p-10">
        <h2 class="text-xl">Tempel Isi Artikel</h2>
        <textarea id="rd-text" rows="10" class="field-input mt-4" placeholder="Tempel isi artikel Anda di sini..."></textarea>

        <div class="mt-8 flex flex-col items-center gap-3 border-t border-ink-100 pt-6 sm:flex-row sm:justify-between">
            <div class="text-center sm:text-left">
                <p class="text-4xl font-semibold" id="rd-score">-</p>
                <p class="text-sm text-ink-500" id="rd-category">Belum ada teks</p>
            </div>
            <div class="grid grid-cols-2 gap-3 text-center text-sm">
                <div class="rounded-xl bg-ink-50 px-4 py-3"><p class="font-semibold text-ink-900" id="rd-avg-words">0</p><p class="text-xs text-ink-500">Kata / Kalimat</p></div>
                <div class="rounded-xl bg-ink-50 px-4 py-3"><p class="font-semibold text-ink-900" id="rd-avg-syllables">0</p><p class="text-xs text-ink-500">Suku Kata / Kata</p></div>
            </div>
        </div>

        <div id="rd-long-sentences" class="mt-6 hidden">
            <h3 class="text-sm font-semibold text-ink-900">Kalimat yang Terlalu Panjang (&gt;25 kata)</h3>
            <ul id="rd-long-list" class="mt-3 space-y-2 text-sm text-ink-600"></ul>
        </div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Kenapa Keterbacaan Mempengaruhi SEO?</h2>
        <p>Konten yang mudah dibaca membuat pengunjung bertahan lebih lama di halaman Anda (menurunkan bounce rate), sekaligus lebih mudah dipahami dan dikutip oleh AI Overview maupun ChatGPT karena struktur kalimatnya jelas dan tidak berbelit.</p>

        <h3>Tips Meningkatkan Keterbacaan</h3>
        <ul>
            <li>Pecah kalimat panjang menjadi 2 kalimat pendek yang lebih jelas</li>
            <li>Gunakan kata-kata sehari-hari dibanding istilah teknis yang rumit, kecuali memang perlu</li>
            <li>Manfaatkan paragraf pendek (3-4 kalimat) dan sub-heading untuk memecah topik</li>
        </ul>

        <h3>Butuh Konten yang Ditulis Profesional?</h3>
        <p>Tim <a href="{{ url('/layanan/jasa-seo-google-ai') }}">Jasa SEO Azolatekno</a> menulis konten yang seimbang antara kebutuhan SEO dan kenyamanan membaca pengunjung.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
<script>
(function () {
    const textEl = document.getElementById('rd-text');
    const scoreEl = document.getElementById('rd-score');
    const categoryEl = document.getElementById('rd-category');
    const avgWordsEl = document.getElementById('rd-avg-words');
    const avgSyllablesEl = document.getElementById('rd-avg-syllables');
    const longWrap = document.getElementById('rd-long-sentences');
    const longList = document.getElementById('rd-long-list');

    function escapeHtml(str) {
        return String(str).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    function countSyllables(word) {
        const matches = word.toLowerCase().match(/[aiueo]+/g);
        return matches ? matches.length : 1;
    }

    function scoreColor(score) {
        if (score >= 80) return 'text-emerald-600';
        if (score >= 60) return 'text-brand-700';
        if (score >= 40) return 'text-amber-600';
        return 'text-red-600';
    }

    let timer = null;
    function debounce() { clearTimeout(timer); timer = setTimeout(analyze, 250); }

    function analyze() {
        const raw = textEl.value.trim();
        if (!raw) {
            scoreEl.textContent = '-';
            categoryEl.textContent = 'Belum ada teks';
            avgWordsEl.textContent = '0';
            avgSyllablesEl.textContent = '0';
            longWrap.classList.add('hidden');
            return;
        }

        const sentences = raw.split(/(?<=[.!?])\s+/).map(function (s) { return s.trim(); }).filter(Boolean);
        const words = raw.match(/[a-zA-ZÀ-ɏ]+/g) || [];

        const totalWords = words.length || 1;
        const avgWordsPerSentence = totalWords / (sentences.length || 1);
        const totalSyllables = words.reduce(function (sum, w) { return sum + countSyllables(w); }, 0);
        const avgSyllablesPerWord = totalSyllables / totalWords;

        const sentenceScore = Math.max(0, Math.min(100, 100 - (avgWordsPerSentence - 10) * 4));
        const wordScore = Math.max(0, Math.min(100, 100 - (avgSyllablesPerWord - 2) * 30));
        const finalScore = Math.round((sentenceScore + wordScore) / 2);

        let category = 'Sangat Sulit';
        if (finalScore >= 80) category = 'Sangat Mudah Dibaca';
        else if (finalScore >= 60) category = 'Mudah Dibaca';
        else if (finalScore >= 40) category = 'Sedang';
        else if (finalScore >= 20) category = 'Sulit Dibaca';

        scoreEl.textContent = finalScore;
        scoreEl.className = 'text-4xl font-semibold ' + scoreColor(finalScore);
        categoryEl.textContent = category;
        avgWordsEl.textContent = avgWordsPerSentence.toFixed(1);
        avgSyllablesEl.textContent = avgSyllablesPerWord.toFixed(1);

        const longSentences = sentences.filter(function (s) { return (s.match(/[a-zA-ZÀ-ɏ]+/g) || []).length > 25; });
        if (longSentences.length) {
            longList.innerHTML = longSentences.slice(0, 5).map(function (s) {
                const display = s.length > 160 ? s.slice(0, 160) + '...' : s;
                return '<li class="rounded-lg bg-amber-50 p-3">' + escapeHtml(display) + '</li>';
            }).join('');
            longWrap.classList.remove('hidden');
        } else {
            longWrap.classList.add('hidden');
        }
    }

    textEl.addEventListener('input', debounce);
})();
</script>
@endpush
