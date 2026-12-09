@extends('layouts.app')

@php
    $toolSlug = 'aio-content-score-checker';
    $toolName = 'AIO Content Score Checker';
    $faqs = [
        ['q' => 'Apa itu AIO (AI/Answer Engine Optimization)?', 'a' => 'AIO adalah upaya mengoptimalkan konten agar lebih mudah dipahami dan dikutip oleh sistem AI seperti Google AI Overview, ChatGPT, dan Perplexity, selain tetap optimal untuk mesin pencari tradisional.'],
        ['q' => 'Apakah skor di tool ini akurat 100%?', 'a' => 'Skor ini adalah estimasi berbasis heuristik struktur penulisan (bukan model AI penuh), digunakan sebagai panduan awal untuk melihat apakah format konten Anda sudah mengarah ke praktik terbaik AIO.'],
        ['q' => 'Kenapa jawaban di awal paragraf penting untuk AIO?', 'a' => 'AI Overview dan chatbot cenderung mengutip kalimat yang bisa berdiri sendiri sebagai jawaban langsung. Jika jawaban baru muncul di paragraf ke-5, kemungkinan dikutip jauh lebih kecil.'],
        ['q' => 'Apakah tool ini menyimpan artikel yang saya tempel?', 'a' => 'Tidak. Semua analisis berjalan langsung di browser Anda, tidak ada teks yang dikirim atau disimpan ke server.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'AIO Content Score Checker',
    'heroSubtitle' => 'Cek apakah artikel Anda sudah mengikuti format "jawaban dulu, detail kemudian" yang disukai AI Overview, ChatGPT, dan Perplexity.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-3xl p-8 sm:p-10">
        <h2 class="text-xl">Cek Skor Kesiapan AIO</h2>
        <p class="mt-2 text-sm text-ink-500">Tempel artikel Anda di bawah ini. Jika memakai heading, tandai dengan <code>#</code> atau <code>##</code> di depan baris judul agar terdeteksi lebih akurat (opsional).</p>

        <div class="mt-4">
            <textarea id="aio-text" rows="12" class="field-input" placeholder="## Berapa biaya jasa SEO di Azolatekno?&#10;Biaya jasa SEO di Azolatekno mulai dari Rp X juta per bulan, tergantung tingkat persaingan kata kunci...&#10;&#10;Penjelasan lebih lanjut..."></textarea>
        </div>

        <div class="mt-8 border-t border-ink-100 pt-6">
            <div class="flex flex-col items-center gap-2 text-center">
                <p class="text-sm font-semibold uppercase tracking-wide text-ink-400">Skor AIO</p>
                <p class="text-5xl font-semibold" id="aio-score">0</p>
                <p class="text-sm text-ink-500" id="aio-score-label">Tempel artikel untuk mulai analisis</p>
            </div>

            <div id="aio-breakdown" class="mt-8 space-y-4"></div>
        </div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Apa itu AIO Content Score?</h2>
        <p>AIO Content Score adalah estimasi seberapa siap sebuah artikel untuk dikutip oleh mesin jawaban berbasis AI seperti Google AI Overview, ChatGPT, dan Perplexity, dilihat dari struktur penulisannya &mdash; bukan dari kualitas riset atau akurasi faktanya.</p>
        <p>Prinsip utama AIO adalah menulis dengan format <strong>jawaban dulu, detail kemudian</strong>: paragraf pertama setelah sebuah heading sebaiknya langsung menjawab pertanyaan yang diajukan heading tersebut dalam 2-3 kalimat, baru diikuti penjelasan panjang.</p>

        <h3>5 Kriteria yang Dicek Tool Ini</h3>
        <ul>
            <li><strong>Paragraf pembuka ringkas:</strong> apakah kalimat pembuka cukup singkat untuk dikutip berdiri sendiri sebagai jawaban</li>
            <li><strong>Panjang kalimat rata-rata:</strong> kalimat yang terlalu panjang lebih sulit diekstrak AI sebagai satu potongan jawaban</li>
            <li><strong>Struktur heading/subjudul:</strong> heading yang jelas membantu AI memetakan topik per bagian</li>
            <li><strong>Heading bergaya pertanyaan:</strong> heading seperti "Berapa biaya jasa SEO?" lebih mudah dicocokkan dengan pertanyaan pengguna</li>
            <li><strong>Poin-poin/daftar:</strong> list membantu AI mengekstrak informasi dalam bentuk poin ringkas</li>
        </ul>

        <h3>Butuh Strategi Konten AIO yang Menyeluruh?</h3>
        <p>Menulis untuk AIO tetap butuh riset kata kunci, pemetaan pertanyaan pengguna, dan konsistensi struktur di seluruh halaman. Tim <a href="{{ url('/layanan/jasa-seo-google-ai') }}">Jasa SEO Google &amp; AI Azolatekno</a> membantu menyusun strategi konten yang optimal baik untuk mesin pencari tradisional maupun AI Overview.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
<script>
(function () {
    const textEl = document.getElementById('aio-text');
    const scoreEl = document.getElementById('aio-score');
    const labelEl = document.getElementById('aio-score-label');
    const breakdownEl = document.getElementById('aio-breakdown');
    const QUESTION_WORDS = ['apa','bagaimana','kenapa','mengapa','berapa','kapan','dimana','di mana','siapa','mana'];

    let timer = null;
    textEl.addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(analyze, 250);
    });

    function analyze() {
        const raw = textEl.value.trim();
        if (!raw) {
            scoreEl.textContent = '0';
            labelEl.textContent = 'Tempel artikel untuk mulai analisis';
            breakdownEl.innerHTML = '';
            return;
        }

        const lines = raw.split(/\n+/).map(l => l.trim()).filter(Boolean);
        const headingLines = lines.filter(l => /^#{1,3}\s+/.test(l));
        const bodyLines = lines.filter(l => !/^#{1,3}\s+/.test(l));
        const firstParagraph = bodyLines[0] || '';

        const criteria = [];

        // 1. Opening paragraph length
        const openLen = firstParagraph.length;
        const openOk = openLen > 0 && openLen <= 320;
        criteria.push({
            label: 'Paragraf pembuka ringkas & langsung menjawab',
            ok: openOk,
            note: openOk
                ? 'Paragraf pertama Anda cukup ringkas (' + openLen + ' karakter) untuk berpotensi dikutip sebagai jawaban langsung.'
                : (openLen === 0 ? 'Belum terdeteksi paragraf pembuka.' : 'Paragraf pertama terlalu panjang (' + openLen + ' karakter). Coba ringkas jawaban utama menjadi 2-3 kalimat di awal.'),
        });

        // 2. Average sentence length
        const sentences = raw.replace(/#{1,3}\s+/g, '').split(/(?<=[.!?])\s+/).filter(s => s.trim().length > 0);
        const avgWords = sentences.length ? sentences.reduce((sum, s) => sum + s.split(/\s+/).filter(Boolean).length, 0) / sentences.length : 0;
        const sentenceOk = avgWords > 0 && avgWords <= 22;
        criteria.push({
            label: 'Kalimat tidak terlalu panjang (mudah diekstrak AI)',
            ok: sentenceOk,
            note: sentenceOk
                ? 'Rata-rata kalimat Anda sekitar ' + avgWords.toFixed(1) + ' kata, cukup ringkas.'
                : 'Rata-rata kalimat Anda sekitar ' + avgWords.toFixed(1) + ' kata, cenderung panjang. Coba pecah menjadi kalimat-kalimat pendek.',
        });

        // 3. Heading structure
        const headingOk = headingLines.length >= 2;
        criteria.push({
            label: 'Ada minimal 2 heading/subjudul',
            ok: headingOk,
            note: headingOk
                ? 'Terdeteksi ' + headingLines.length + ' heading pada artikel Anda.'
                : 'Baru terdeteksi ' + headingLines.length + ' heading. Tandai baris judul dengan "#" atau "##" agar terdeteksi, dan tambahkan subjudul untuk memecah topik.',
        });

        // 4. Question-style headings
        const questionHeadings = headingLines.filter(h => h.includes('?') || QUESTION_WORDS.some(q => h.toLowerCase().includes(q)));
        const questionOk = questionHeadings.length >= 1;
        criteria.push({
            label: 'Ada heading bergaya pertanyaan',
            ok: questionOk,
            note: questionOk
                ? 'Terdeteksi ' + questionHeadings.length + ' heading bergaya pertanyaan.'
                : 'Belum ada heading bergaya pertanyaan. Coba ubah salah satu subjudul menjadi bentuk pertanyaan natural, misalnya "Berapa biaya ...?".',
        });

        // 5. Lists / bullet points
        const listOk = /(^|\n)\s*([-*]|\d+\.)\s+/.test(raw);
        criteria.push({
            label: 'Ada poin-poin/daftar (list)',
            ok: listOk,
            note: listOk
                ? 'Terdeteksi format daftar/poin pada artikel Anda.'
                : 'Belum terdeteksi format daftar. Tambahkan poin-poin (misalnya diawali "-") untuk merangkum informasi penting.',
        });

        const score = Math.round((criteria.filter(c => c.ok).length / criteria.length) * 100);
        scoreEl.textContent = score;
        scoreEl.className = score >= 70 ? 'text-5xl font-semibold text-green-600' : (score >= 40 ? 'text-5xl font-semibold text-amber-600' : 'text-5xl font-semibold text-red-600');
        labelEl.textContent = score >= 70 ? 'Sudah cukup siap untuk AIO' : (score >= 40 ? 'Masih bisa dioptimalkan' : 'Perlu banyak penyesuaian struktur');

        breakdownEl.innerHTML = criteria.map(c => `
            <div class="flex gap-3 rounded-2xl bg-ink-50 p-4">
                <span class="mt-0.5 flex h-6 w-6 flex-none items-center justify-center rounded-full text-xs font-bold ${c.ok ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700'}">${c.ok ? '✓' : '!'}</span>
                <div>
                    <p class="text-sm font-semibold text-ink-900">${c.label}</p>
                    <p class="mt-1 text-sm text-ink-500">${c.note}</p>
                </div>
            </div>
        `).join('');
    }
})();
</script>
@endpush
