{{-- FAQ beranda: jawaban langsung di awal agar mudah dikutip, dengan FAQPage JSON-LD dari data yang sama. --}}
@php
    $homeFaqs = [
        [
            'q' => 'Berapa biaya jasa pembuatan website di Azolatekno?',
            'a' => 'Biaya mulai dari Rp500.000 untuk landing page. Paket website dengan hosting dan domain 1 tahun mulai Rp1.800.000, dan dengan SEO dasar mulai Rp2.100.000. Harga belum termasuk PPN, dan website toko online dihitung setelah konsultasi sesuai jumlah produk dan fitur.',
        ],
        [
            'q' => 'Berapa lama pembuatan website?',
            'a' => 'Landing page dan company profile selesai dalam 3 hari, sedangkan website toko online 14 hari. Jadwal pastinya kami sampaikan sebelum pengerjaan dimulai.',
        ],
        [
            'q' => 'Apakah Azolatekno melayani bisnis di luar Solo?',
            'a' => 'Ya. Kantor kami di Karanganyar, Solo Raya, tetapi konsultasi dan pengerjaan dilakukan online sehingga bisnis di seluruh Indonesia bisa dilayani. Klien kami berasal dari Jakarta, Solo Raya, dan Palembang.',
        ],
        [
            'q' => 'Apa garansi dan ketentuan revisinya?',
            'a' => 'Revisi dilakukan sampai hasilnya sesuai. Setelah website tayang berlaku garansi 3 bulan, dan dukungan perbaikan error tersedia sampai 1 tahun.',
        ],
        [
            'q' => 'Apa bedanya Azolatekno dengan sekadar pembuat website?',
            'a' => 'Kami memulai dari masalah bisnis Anda, bukan dari teknologinya. Website, SEO, optimasi AI, social media, branding, dan e-commerce ditangani satu tim yang strateginya saling terhubung, sehingga hasilnya terukur dan bukan sekadar website yang selesai dibuat.',
        ],
        [
            'q' => 'Berapa lama SEO mulai terlihat hasilnya?',
            'a' => 'Umumnya 2 sampai 4 bulan, tergantung persaingan kata kunci dan kondisi website. Tidak ada penyedia jasa yang jujur bisa menjamin posisi tertentu, jadi kami menetapkan target yang jelas dan melaporkan perkembangannya secara terbuka.',
        ],
    ];
@endphp

@push('json-ld')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(fn ($f) => [
        '@type' => 'Question',
        'name' => $f['q'],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
    ], $homeFaqs),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
</script>
@endpush

<section class="bg-ink-50/60 py-20 sm:py-24" aria-labelledby="faq-beranda">
    <div class="container-app">
        <div class="reveal mx-auto max-w-2xl text-center">
            <span class="eyebrow">Pertanyaan Umum</span>
            <h2 id="faq-beranda" class="mt-4 text-3xl sm:text-4xl">Pertanyaan yang Sering Ditanyakan</h2>
        </div>

        <div class="mx-auto mt-12 max-w-3xl space-y-3">
            @foreach ($homeFaqs as $i => $faq)
                <details class="reveal group rounded-2xl border border-ink-100 bg-white px-6 py-5 shadow-soft" style="transition-delay: {{ $i * 60 }}ms">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-base font-semibold text-ink-900">
                        <span>{{ $faq['q'] }}</span>
                        <span class="text-xl text-brand-600 transition-transform group-open:rotate-45" aria-hidden="true">+</span>
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-ink-500">{{ $faq['a'] }}</p>
                </details>
            @endforeach
        </div>

        <div class="reveal mt-10 text-center">
            <p class="text-sm text-ink-500">Pertanyaan lain? <a href="{{ $waHref }}" target="_blank" rel="noopener" class="font-semibold text-brand-700 underline">Tanyakan langsung lewat WhatsApp</a>.</p>
        </div>
    </div>
</section>
