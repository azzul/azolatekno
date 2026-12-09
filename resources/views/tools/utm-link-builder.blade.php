@extends('layouts.app')

@php
    $toolSlug = 'utm-link-builder';
    $toolName = 'UTM Link Builder';
    $faqs = [
        ['q' => 'Apa itu parameter UTM?', 'a' => 'UTM adalah tambahan di akhir URL (misalnya ?utm_source=instagram&utm_medium=social) yang memberi tahu Google Analytics dari mana pengunjung datang, lewat kampanye apa, dan dari tautan yang mana.'],
        ['q' => 'Parameter mana yang wajib diisi?', 'a' => 'Tiga yang paling penting adalah utm_source (asal, misalnya instagram), utm_medium (jenis saluran, misalnya social atau email), dan utm_campaign (nama kampanye). utm_term dan utm_content bersifat opsional.'],
        ['q' => 'Kenapa penulisan UTM harus konsisten?', 'a' => 'Google Analytics membedakan huruf besar dan kecil. "Instagram" dan "instagram" akan tercatat sebagai dua sumber berbeda. Karena itu tool ini otomatis mengubah nilai ke huruf kecil dan spasi menjadi garis bawah.'],
        ['q' => 'Apakah URL saya dikirim ke server?', 'a' => 'Tidak. Link dibuat sepenuhnya di browser Anda.'],
    ];
@endphp

@push('json-ld')
@include('tools.partials.jsonld', ['toolName' => $toolName, 'toolSlug' => $toolSlug, 'faqs' => $faqs])
@endpush

@section('content')

@include('tools.partials.hero', [
    'toolName' => $toolName,
    'heroTitle' => 'UTM Link Builder',
    'heroSubtitle' => 'Tambahkan parameter UTM ke link kampanye agar sumber pengunjung bisa dilacak di Google Analytics.',
])

<section class="container-app py-16 sm:py-20">
    <div class="reveal card mx-auto max-w-3xl p-8 sm:p-10">
        <div class="grid gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label for="ut-url" class="field-label">URL tujuan</label>
                <input type="text" id="ut-url" class="field-input" placeholder="cth: https://domainanda.com/promo">
            </div>
            <div>
                <label for="ut-source" class="field-label">Source (wajib)</label>
                <input type="text" id="ut-source" class="field-input" list="ut-source-list" placeholder="cth: instagram">
                <datalist id="ut-source-list"><option value="instagram"><option value="facebook"><option value="tiktok"><option value="whatsapp"><option value="google"><option value="newsletter"></datalist>
            </div>
            <div>
                <label for="ut-medium" class="field-label">Medium (wajib)</label>
                <input type="text" id="ut-medium" class="field-input" list="ut-medium-list" placeholder="cth: social">
                <datalist id="ut-medium-list"><option value="social"><option value="cpc"><option value="email"><option value="referral"><option value="qr"></datalist>
            </div>
            <div>
                <label for="ut-campaign" class="field-label">Campaign (wajib)</label>
                <input type="text" id="ut-campaign" class="field-input" placeholder="cth: promo_lebaran">
            </div>
            <div>
                <label for="ut-term" class="field-label">Term (opsional)</label>
                <input type="text" id="ut-term" class="field-input" placeholder="cth: jasa_website">
            </div>
            <div class="sm:col-span-2">
                <label for="ut-content" class="field-label">Content (opsional)</label>
                <input type="text" id="ut-content" class="field-input" placeholder="cth: banner_a">
            </div>
        </div>
        <p id="ut-error" class="mt-4 hidden text-sm text-red-600"></p>

        <div id="ut-result" class="mt-8 hidden border-t border-ink-100 pt-6">
            <label for="ut-output" class="field-label">Link hasil</label>
            <textarea id="ut-output" rows="3" readonly class="field-input font-mono text-xs"></textarea>
            <button id="ut-copy" type="button" class="btn-primary mt-3">Salin link</button>
        </div>
    </div>
</section>

@include('tools.partials.faq-section', ['faqs' => $faqs])

<section class="container-app py-16 sm:py-20">
    <article class="reveal prose prose-slate mx-auto max-w-3xl prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
        <h2>Kenapa UTM penting untuk mengukur promosi?</h2>
        <p>Tanpa UTM, kunjungan dari Instagram, WhatsApp, dan iklan sering bercampur di laporan sebagai "direct" atau "referral". Dengan UTM, Anda tahu persis kampanye mana yang benar-benar mendatangkan pengunjung dan penjualan.</p>

        <h3>Contoh penamaan yang rapi</h3>
        <ul>
            <li>source: instagram, medium: social, campaign: promo_lebaran</li>
            <li>source: newsletter, medium: email, campaign: edisi_oktober</li>
            <li>Gunakan huruf kecil dan garis bawah, hindari spasi</li>
        </ul>

        <h3>Mau tracking dan website yang lebih akurat?</h3>
        <p>Lengkapi dengan <a href="{{ url('/tools/generator-link-whatsapp') }}">Generator Link WhatsApp</a> untuk saluran chat, atau serahkan strategi pemasaran digital ke <a href="{{ url('/konsultan-digital-marketing') }}">konsultan digital marketing Azolatekno</a>.</p>
    </article>

    @include('tools.partials.cta')
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
@include('tools.partials.copy-script')
<script>
(function () {
    const $ = function (id) { return document.getElementById(id); };
    const FIELDS = [['ut-source', 'utm_source'], ['ut-medium', 'utm_medium'], ['ut-campaign', 'utm_campaign'], ['ut-term', 'utm_term'], ['ut-content', 'utm_content']];

    function clean(v) { return v.trim().toLowerCase().replace(/\s+/g, '_'); }

    function update() {
        $('ut-error').classList.add('hidden');
        const raw = $('ut-url').value.trim();
        const filled = FIELDS.some(function (f) { return $(f[0]).value.trim(); });
        if (!raw && !filled) { $('ut-result').classList.add('hidden'); return; }

        let url;
        try {
            url = new URL(/^https?:\/\//i.test(raw) ? raw : 'https://' + raw);
            if (!raw || !url.hostname.includes('.')) throw new Error('x');
        } catch (e) {
            $('ut-result').classList.add('hidden');
            if (raw) { $('ut-error').textContent = 'URL tujuan belum valid, contoh: https://domainanda.com/promo'; $('ut-error').classList.remove('hidden'); }
            return;
        }

        const missing = FIELDS.slice(0, 3).filter(function (f) { return !$(f[0]).value.trim(); }).map(function (f) { return f[1]; });
        if (missing.length) {
            $('ut-result').classList.add('hidden');
            $('ut-error').textContent = 'Lengkapi dulu: ' + missing.join(', ') + '.';
            $('ut-error').classList.remove('hidden');
            return;
        }

        FIELDS.forEach(function (f) {
            const v = clean($(f[0]).value);
            if (v) url.searchParams.set(f[1], v); else url.searchParams.delete(f[1]);
        });
        $('ut-output').value = url.toString();
        $('ut-result').classList.remove('hidden');
    }

    ['ut-url'].concat(FIELDS.map(function (f) { return f[0]; })).forEach(function (id) { $(id).addEventListener('input', update); });
    $('ut-copy').addEventListener('click', function () { azCopyText($('ut-output').value, $('ut-copy')); });
})();
</script>
@endpush
