@extends('layouts.app')

@php
    $toolSlug = 'keyword-density-checker';
    $toolName = 'Keyword Density Checker';
    $faqs = [
        ['q' => 'Berapa keyword density yang ideal untuk SEO?', 'a' => 'Umumnya kepadatan kata kunci fokus disarankan berada di kisaran 1-3% dari total kata. Lebih dari itu berisiko dianggap keyword stuffing oleh Google, sedangkan terlalu rendah membuat relevansi topik kurang jelas.'],
        ['q' => 'Apa itu keyword stuffing?', 'a' => 'Keyword stuffing adalah praktik memasukkan kata kunci secara berlebihan dan tidak alami ke dalam konten dengan tujuan memanipulasi ranking, dan ini bisa berdampak negatif pada SEO.'],
        ['q' => 'Apakah keyword density satu-satunya faktor SEO on-page?', 'a' => 'Bukan. Keyword density hanya salah satu indikator. Faktor lain seperti struktur heading, kualitas konten, internal linking, dan pengalaman pengguna sama pentingnya.'],
        ['q' => 'Apakah teks yang saya tempel di sini disimpan?', 'a' => 'Tidak. Semua analisis dilakukan langsung di browser Anda (client-side), teks tidak dikirim atau disimpan ke server manapun.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'Keyword Density Checker',
    'heroSubtitle' => 'Analisis kepadatan kata kunci dalam artikel Anda agar tidak kurang optimal maupun berlebihan (keyword stuffing).',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-3xl p-8 sm:p-10">
        <h2 class="text-xl">Analisis Kepadatan Kata Kunci</h2>

        <div class="mt-6 space-y-5">
            <div>
                <label class="field-label">Tempel Isi Artikel</label>
                <textarea id="kd-text" rows="8" class="field-input" placeholder="Tempel isi artikel Anda di sini..."></textarea>
            </div>
            <div>
                <label class="field-label">Kata Kunci Fokus (opsional)</label>
                <input type="text" id="kd-keyword" class="field-input" placeholder="cth: jasa pembuatan website">
            </div>
        </div>

        <div class="mt-8 border-t border-ink-100 pt-6">
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                <div class="rounded-2xl bg-ink-50 p-4 text-center">
                    <p class="text-2xl font-semibold text-ink-900" id="kd-wordcount">0</p>
                    <p class="text-xs text-ink-500">Total Kata</p>
                </div>
                <div class="rounded-2xl bg-ink-50 p-4 text-center">
                    <p class="text-2xl font-semibold text-ink-900" id="kd-charcount">0</p>
                    <p class="text-xs text-ink-500">Total Karakter</p>
                </div>
                <div class="rounded-2xl bg-ink-50 p-4 text-center">
                    <p class="text-2xl font-semibold text-ink-900" id="kd-kwcount">0</p>
                    <p class="text-xs text-ink-500">Muncul Kata Kunci</p>
                </div>
                <div class="rounded-2xl bg-ink-50 p-4 text-center">
                    <p class="text-2xl font-semibold text-brand-700" id="kd-density">0%</p>
                    <p class="text-xs text-ink-500">Kepadatan Kata Kunci</p>
                </div>
            </div>

            <div class="mt-8 grid gap-8 sm:grid-cols-2">
                <div>
                    <h3 class="text-sm font-semibold text-ink-900">Kata Paling Sering Muncul</h3>
                    <table class="mt-3 w-full text-left text-sm">
                        <tbody id="kd-top-words" class="divide-y divide-ink-100"></tbody>
                    </table>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-ink-900">Frasa 2 Kata Paling Sering Muncul</h3>
                    <table class="mt-3 w-full text-left text-sm">
                        <tbody id="kd-top-phrases" class="divide-y divide-ink-100"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Apa itu Keyword Density?</h2>
        <p>Keyword density (kepadatan kata kunci) adalah persentase kemunculan sebuah kata kunci dibandingkan total kata dalam satu halaman konten. Metrik ini membantu memastikan sebuah artikel cukup relevan dengan topik yang ditarget, tanpa berlebihan menyisipkan kata kunci secara tidak alami.</p>

        <h3>Cara Menggunakan Keyword Density Checker</h3>
        <ul>
            <li>Tempel seluruh isi artikel pada kolom yang tersedia</li>
            <li>Masukkan kata kunci fokus yang ingin dicek kepadatannya (opsional)</li>
            <li>Lihat hasil analisis: total kata, jumlah kemunculan kata kunci, persentase kepadatan, serta daftar kata dan frasa yang paling sering muncul</li>
        </ul>

        <h3>Tips Menjaga Keyword Density yang Sehat</h3>
        <ul>
            <li>Gunakan kata kunci utama secara alami di paragraf pembuka, minimal satu subjudul, dan penutup</li>
            <li>Manfaatkan sinonim dan variasi kata kunci (LSI keywords) agar bacaan tetap mengalir</li>
            <li>Hindari mengulang kata kunci yang sama berkali-kali di satu paragraf hanya demi SEO</li>
        </ul>

        <h3>Butuh Konten SEO yang Ditulis Profesional?</h3>
        <p>Selain kepadatan kata kunci, konten yang ranking bagus butuh riset topik, struktur heading yang tepat, dan gaya bahasa yang natural. Tim <a href="{{ url('/layanan/jasa-seo-google-ai') }}">Jasa SEO Google &amp; AI Azolatekno</a> membantu menyusun strategi konten yang seimbang antara kebutuhan mesin pencari dan kenyamanan pembaca.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
<script>
(function () {
    const STOPWORDS = new Set(['yang','dan','di','ke','dari','ini','itu','untuk','dengan','pada','adalah','akan','atau','juga','tidak','ada','sudah','saya','anda','kami','kita','dalam','oleh','sebagai','karena','jika','maka','tersebut','dapat','bisa','secara','para','se','nya','yaitu','agar','saat','ketika','antara','lebih','sangat','banyak','satu','dua','tiga','apa','siapa','bagaimana','kenapa','mengapa','the','and','of','to','a','is','in','for','on','with']);

    const textEl = document.getElementById('kd-text');
    const keywordEl = document.getElementById('kd-keyword');
    const wordcountEl = document.getElementById('kd-wordcount');
    const charcountEl = document.getElementById('kd-charcount');
    const kwcountEl = document.getElementById('kd-kwcount');
    const densityEl = document.getElementById('kd-density');
    const topWordsEl = document.getElementById('kd-top-words');
    const topPhrasesEl = document.getElementById('kd-top-phrases');

    let timer = null;
    function debounceAnalyze() {
        clearTimeout(timer);
        timer = setTimeout(analyze, 200);
    }

    function analyze() {
        const raw = textEl.value;
        const words = (raw.toLowerCase().match(/[a-z0-9À-ɏ]+/g) || []);
        const totalWords = words.length;

        wordcountEl.textContent = totalWords;
        charcountEl.textContent = raw.length;

        const keyword = keywordEl.value.trim().toLowerCase();
        let kwCount = 0;
        if (keyword) {
            const escaped = keyword.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
            const matches = raw.toLowerCase().match(new RegExp(escaped, 'g'));
            kwCount = matches ? matches.length : 0;
        }
        kwcountEl.textContent = kwCount;
        densityEl.textContent = totalWords > 0 ? ((kwCount / totalWords) * 100).toFixed(2) + '%' : '0%';

        const freq = {};
        words.forEach(w => {
            if (STOPWORDS.has(w) || w.length < 3) return;
            freq[w] = (freq[w] || 0) + 1;
        });
        const topWords = Object.entries(freq).sort((a, b) => b[1] - a[1]).slice(0, 10);
        topWordsEl.innerHTML = topWords.length
            ? topWords.map(([w, c]) => `<tr><td class="py-1.5 text-ink-600">${w}</td><td class="py-1.5 text-right text-ink-900">${c}x</td></tr>`).join('')
            : '<tr><td class="py-1.5 text-ink-400">Belum ada data</td></tr>';

        const phraseFreq = {};
        for (let i = 0; i < words.length - 1; i++) {
            if (STOPWORDS.has(words[i]) || STOPWORDS.has(words[i + 1])) continue;
            const phrase = words[i] + ' ' + words[i + 1];
            phraseFreq[phrase] = (phraseFreq[phrase] || 0) + 1;
        }
        const topPhrases = Object.entries(phraseFreq).filter(([, c]) => c > 1).sort((a, b) => b[1] - a[1]).slice(0, 5);
        topPhrasesEl.innerHTML = topPhrases.length
            ? topPhrases.map(([w, c]) => `<tr><td class="py-1.5 text-ink-600">${w}</td><td class="py-1.5 text-right text-ink-900">${c}x</td></tr>`).join('')
            : '<tr><td class="py-1.5 text-ink-400">Belum ada data</td></tr>';
    }

    textEl.addEventListener('input', debounceAnalyze);
    keywordEl.addEventListener('input', debounceAnalyze);
    analyze();
})();
</script>
@endpush
