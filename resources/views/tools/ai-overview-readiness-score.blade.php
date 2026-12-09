@extends('layouts.app')

@php
    $toolSlug = 'ai-overview-readiness-score';
    $toolName = 'AI Overview Readiness Score';
    $faqs = [
        ['q' => 'Bagaimana cara menempel konten yang benar?', 'a' => 'Tempel konten apa adanya termasuk judul/sub-judul di barisnya sendiri, dan pisahkan setiap paragraf dengan baris kosong — persis seperti struktur artikel yang biasa Anda tulis.'],
        ['q' => 'Apa yang dimaksud format "jawaban dulu, detail kemudian"?', 'a' => 'Format di mana paragraf pertama langsung menjawab inti pertanyaan secara singkat dan jelas, baru diikuti penjelasan lebih panjang di paragraf berikutnya. AI Overview cenderung mengutip kalimat pembuka yang berdiri sendiri sebagai jawaban.'],
        ['q' => 'Kenapa heading bergaya pertanyaan penting?', 'a' => 'Heading yang ditulis menyerupai pertanyaan natural (misal "Berapa biaya jasa SEO?") lebih mudah dicocokkan dengan query pengguna oleh AI Overview, ChatGPT, dan Perplexity.'],
        ['q' => 'Apakah skor ini menjamin muncul di AI Overview?', 'a' => 'Tidak. Skor ini hanya mengukur kesiapan struktur konten Anda, bukan jaminan tampil. Faktor lain seperti otoritas domain dan relevansi topik juga sangat berpengaruh.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'AI Overview Readiness Score',
    'heroSubtitle' => 'Analisis apakah struktur konten Anda sudah siap dikutip Google AI Overview, ChatGPT, dan Perplexity berdasarkan pola jawaban langsung.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-3xl p-8 sm:p-10">
        <h2 class="text-xl">Tempel Konten Artikel</h2>
        <p class="mt-2 text-sm text-ink-500">Sertakan heading di baris tersendiri, dan pisahkan setiap paragraf dengan baris kosong agar analisis lebih akurat.</p>
        <textarea id="ao-text" rows="12" class="field-input mt-4" placeholder="Tempel konten artikel Anda di sini, lengkap dengan heading..."></textarea>
        <button id="ao-submit" type="button" class="btn-primary mt-4">Analisis Sekarang</button>

        <div id="ao-result" class="mt-8 hidden">
            <div class="flex flex-col items-center gap-2 text-center">
                <p class="text-5xl font-semibold" id="ao-score">-</p>
                <p class="text-sm text-ink-500" id="ao-label"></p>
            </div>
            <ul id="ao-breakdown" class="mt-8 space-y-3 text-sm"></ul>
        </div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Apa itu AIO (AI Overview Optimization)?</h2>
        <p>AIO adalah pendekatan optimasi konten agar lebih mudah dipahami dan dikutip oleh mesin jawaban berbasis AI seperti Google AI Overview, ChatGPT, dan Perplexity — pelengkap dari SEO tradisional yang berfokus pada ranking di hasil pencarian biasa.</p>

        <h3>4 Komponen yang Dinilai</h3>
        <ul>
            <li><strong>Jawaban langsung di awal</strong> — paragraf pembuka singkat dan langsung menjawab topik</li>
            <li><strong>Heading bergaya pertanyaan</strong> — sub-judul yang ditulis seperti pertanyaan natural</li>
            <li><strong>Konten terstruktur</strong> — penggunaan bullet point atau daftar bernomor</li>
            <li><strong>Paragraf yang mudah "dipotong"</strong> — paragraf tidak terlalu panjang sehingga mudah dikutip sebagian oleh AI</li>
        </ul>

        <h3>Butuh Strategi Konten yang Siap AIO?</h3>
        <p>Tim <a href="{{ url('/layanan/jasa-seo-google-ai') }}">Jasa SEO Google &amp; AI Azolatekno</a> menyusun strategi konten yang dioptimalkan untuk mesin pencari sekaligus mesin jawaban AI.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
<script>
(function () {
    const textEl = document.getElementById('ao-text');
    const submitBtn = document.getElementById('ao-submit');
    const resultEl = document.getElementById('ao-result');
    const scoreEl = document.getElementById('ao-score');
    const labelEl = document.getElementById('ao-label');
    const breakdownEl = document.getElementById('ao-breakdown');

    function scoreColor(score) {
        if (score >= 80) return 'text-emerald-600';
        if (score >= 55) return 'text-brand-700';
        if (score >= 30) return 'text-amber-600';
        return 'text-red-600';
    }

    function breakdownItem(label, points, max, note) {
        const pct = Math.round((points / max) * 100);
        const color = pct >= 70 ? 'bg-emerald-500' : pct >= 40 ? 'bg-amber-500' : 'bg-red-500';
        return '<li>' +
            '<div class="flex items-center justify-between"><span class="font-medium text-ink-800">' + label + '</span><span class="text-ink-500">' + points + '/' + max + '</span></div>' +
            '<div class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-ink-100"><div class="h-full ' + color + '" style="width:' + pct + '%"></div></div>' +
            '<p class="mt-1.5 text-xs text-ink-400">' + note + '</p>' +
            '</li>';
    }

    function analyze() {
        const raw = textEl.value.trim();
        if (!raw) { textEl.focus(); return; }

        const blocks = raw.split(/\n\s*\n/).map(function (b) { return b.trim(); }).filter(Boolean);

        const headingBlocks = blocks.filter(function (b) { return b.indexOf('\n') === -1 && b.length < 80 && !/[.]$/.test(b); });
        const questionHeadings = headingBlocks.filter(function (b) { return /\?$/.test(b); });

        const listBlocks = blocks.filter(function (b) {
            const lines = b.split('\n').filter(Boolean);
            if (lines.length < 2) return false;
            const listLike = lines.filter(function (l) { return /^\s*([-•*]|\d+[.)])\s+/.test(l); });
            return listLike.length >= Math.ceil(lines.length * 0.6);
        });

        const paragraphBlocks = blocks.filter(function (b) {
            return headingBlocks.indexOf(b) === -1 && listBlocks.indexOf(b) === -1 && b.split(/\s+/).length > 5;
        });

        // 1. Jawaban langsung di awal (30 pts)
        let openScore = 0;
        const firstParagraph = paragraphBlocks[0] || blocks[0] || '';
        const firstWordCount = firstParagraph.split(/\s+/).length;
        if (firstWordCount > 0 && firstWordCount <= 55) openScore = 30;
        else if (firstWordCount > 55 && firstWordCount <= 90) openScore = 15;

        // 2. Heading bergaya pertanyaan (25 pts)
        let headingScore = 0;
        if (headingBlocks.length > 0) {
            const ratio = questionHeadings.length / headingBlocks.length;
            headingScore = Math.round(Math.min(1, ratio + (headingBlocks.length >= 2 ? 0.15 : 0)) * 25);
        }

        // 3. Konten terstruktur / list (20 pts)
        const listScore = listBlocks.length > 0 ? 20 : 0;

        // 4. Paragraf mudah dipotong (25 pts)
        let chunkScore = 0;
        if (paragraphBlocks.length > 0) {
            const shortEnough = paragraphBlocks.filter(function (p) { return p.split(/\s+/).length <= 150; });
            chunkScore = Math.round((shortEnough.length / paragraphBlocks.length) * 25);
        }

        const total = openScore + headingScore + listScore + chunkScore;

        let label = 'Perlu Banyak Perbaikan';
        if (total >= 80) label = 'Sangat Siap untuk AI Overview';
        else if (total >= 55) label = 'Cukup Siap, Ada Ruang Perbaikan';
        else if (total >= 30) label = 'Perlu Perbaikan Struktur';

        scoreEl.textContent = total;
        scoreEl.className = 'text-5xl font-semibold ' + scoreColor(total);
        labelEl.textContent = label;

        breakdownEl.innerHTML =
            breakdownItem('Jawaban Langsung di Awal', openScore, 30, firstWordCount <= 55 ? 'Paragraf pembuka sudah cukup ringkas.' : 'Paragraf pembuka terlalu panjang, coba persingkat jadi maksimal 2-3 kalimat.') +
            breakdownItem('Heading Bergaya Pertanyaan', headingScore, 25, headingBlocks.length === 0 ? 'Belum ada heading terdeteksi (tulis heading di baris tersendiri).' : questionHeadings.length + ' dari ' + headingBlocks.length + ' heading berbentuk pertanyaan.') +
            breakdownItem('Konten Terstruktur (List)', listScore, 20, listBlocks.length > 0 ? 'Ditemukan ' + listBlocks.length + ' blok daftar/list.' : 'Belum ada bullet point atau daftar bernomor terdeteksi.') +
            breakdownItem('Paragraf Mudah Dipotong AI', chunkScore, 25, paragraphBlocks.length === 0 ? 'Belum ada paragraf yang terdeteksi.' : 'Sebagian besar paragraf sebaiknya di bawah 150 kata.');

        resultEl.classList.remove('hidden');
    }

    submitBtn.addEventListener('click', analyze);
})();
</script>
@endpush
