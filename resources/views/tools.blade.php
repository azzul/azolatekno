@extends('layouts.app')

@push('json-ld')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    { "@type": "ListItem", "position": 1, "name": "Beranda", "item": "{{ url('/') }}" },
    { "@type": "ListItem", "position": 2, "name": "Tools Bisnis Gratis", "item": "{{ url('/tools') }}" }
  ]
}
</script>
@endpush

@section('content')

@php
    $categoryBlurb = [
        'seo-website'  => 'Alat bantu untuk optimasi teknis website dan SEO on-page, mendukung layanan Jasa Pembuatan Website & Jasa SEO Azolatekno.',
        'aio'          => 'Alat bantu agar konten Anda lebih mudah dikutip Google AI Overview, ChatGPT, dan Perplexity.',
        'social-media' => 'Alat bantu untuk mempercepat produksi konten Instagram, TikTok, dan promosi bisnis di media sosial.',
        'branding'     => 'Alat bantu untuk merancang identitas brand: nama usaha, tagline, hingga palet warna.',
        'bisnis'       => 'Alat bantu operasional harian: dokumen bisnis, kalkulator harga, hingga efektivitas iklan.',
        'teknologi'    => 'Eksperimen teknologi yang berjalan langsung di browser, tanpa instalasi dan tanpa mengirim data ke server.',
    ];
    $allTools = collect($toolsRegistry['items'] ?? []);
@endphp

<section class="relative overflow-hidden bg-ink-950 pb-16 pt-32 sm:pb-20 sm:pt-40">
    <div class="pointer-events-none absolute inset-0 bg-brand-gradient opacity-[0.85]"></div>
    <div class="pointer-events-none absolute inset-0 opacity-[0.07]" style="background-image:radial-gradient(circle,#fff 1px,transparent 1px);background-size:26px 26px;"></div>
    <div class="container-app relative">
        <nav class="text-sm text-white/70">
            <a href="{{ url('/') }}" class="hover:text-white">Beranda</a>
            <span class="mx-2">/</span>
            <span class="text-white">Tools</span>
        </nav>
        <div class="mx-auto mt-6 max-w-2xl text-center">
            <span class="eyebrow bg-white/10 text-white ring-1 ring-white/25">{{ $allTools->count() }} Tools Gratis</span>
            <h1 class="mt-5 text-3xl font-semibold text-white sm:text-4xl">Kumpulan Tools Online Gratis Untuk Bisnis dan UMKM</h1>
            <p class="mx-auto mt-4 max-w-xl text-white/80">Tools SEO, AIO, social media, branding, hingga kalkulator bisnis &mdash; gratis, tanpa daftar, tanpa iklan. Langsung pakai.</p>
        </div>
    </div>
</section>

@foreach ($toolsRegistry['categories'] as $catKey => $catLabel)
    @php $catItems = $allTools->where('category', $catKey)->values(); @endphp
    @continue($catItems->isEmpty())
    <section class="{{ $loop->odd ? '' : 'bg-ink-50/60' }} py-16 sm:py-20">
        <div class="container-app">
            <div class="reveal mx-auto max-w-2xl text-center">
                <span class="eyebrow">Kategori Tools</span>
                <h2 class="mt-4 text-3xl">{{ $catLabel }}</h2>
                <p class="mt-4 text-ink-500">{{ $categoryBlurb[$catKey] ?? '' }}</p>
            </div>
            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($catItems as $i => $tool)
                    <a href="{{ url('/tools/' . $tool['slug']) }}" class="reveal card group flex flex-col p-8" style="transition-delay: {{ ($i % 3) * 100 }}ms">
                        <div class="flex items-start justify-between">
                            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-brand-50 text-brand-700">
                                @include('tools.partials.icon', ['icon' => $tool['icon']])
                            </div>
                            @if(!empty($tool['is_new']))
                                <span class="rounded-full bg-brand-100 px-2.5 py-0.5 text-xs font-semibold text-brand-700">Baru</span>
                            @endif
                        </div>
                        <h3 class="mt-4 text-lg">{{ $tool['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink-500">{{ $tool['card_description'] }}</p>
                        <span class="mt-4 text-sm font-semibold text-brand-700">Coba Sekarang &rarr;</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endforeach

<section class="container-app py-20 sm:py-28">
    <div class="reveal mx-auto max-w-2xl text-center">
        <span class="eyebrow">Kenapa Azolatekno</span>
        <h2 class="mt-4 text-3xl sm:text-4xl">Kenapa Azolatekno Menjadi Pilihan Terbaik untuk Website, SEO, dan AI?</h2>
        <p class="mt-4 text-ink-500">Azolatekno adalah partner digital terpercaya sejak 2018 yang telah membantu puluhan klien mencapai posisi Top 1 Google. Beberapa website buatan kami bahkan telah direkomendasikan langsung oleh ChatGPT untuk kata kunci tertentu.</p>
    </div>

    <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <div class="reveal card p-8">
            <img src="{{ asset('img/icon/custom-solution.webp') }}" alt="Pembuatan Website dan Aplikasi Sesuai Kebutuhan" loading="lazy" class="h-11 w-11">
            <h3 class="mt-5 text-lg">Solusi Aplikasi &amp; Website Custom</h3>
            <p class="mt-2 text-sm leading-relaxed text-ink-500">Setiap proyek dirancang khusus untuk memenuhi kebutuhan bisnis Anda, dari tampilan hingga fungsionalitas.</p>
        </div>
        <div class="reveal card p-8" style="transition-delay: 100ms">
            <img src="{{ asset('img/icon/seo-optimized.webp') }}" alt="Website SEO Friendly Top 1 Google" loading="lazy" class="h-11 w-11">
            <h3 class="mt-5 text-lg">Website SEO Friendly</h3>
            <p class="mt-2 text-sm leading-relaxed text-ink-500">Website yang kami kembangkan telah terbukti menembus peringkat #1 Google di berbagai kata kunci lokal maupun nasional.</p>
        </div>
        <div class="reveal card p-8" style="transition-delay: 200ms">
            <img src="{{ asset('img/icon/ai-integration.webp') }}" alt="Integrasi Kecerdasan Buatan AI untuk Bisnis" loading="lazy" class="h-11 w-11">
            <h3 class="mt-5 text-lg">Integrasi AI &amp; Automasi Bisnis</h3>
            <p class="mt-2 text-sm leading-relaxed text-ink-500">Kami bantu bisnis Anda lebih efisien dengan solusi AI seperti chatbot, workflow otomatis, dan analitik prediktif.</p>
        </div>
        <div class="reveal card p-8" style="transition-delay: 300ms">
            <img src="{{ asset('img/icon/recognized.webp') }}" alt="Website Rekomendasi ChatGPT" loading="lazy" class="h-11 w-11">
            <h3 class="mt-5 text-lg">Direkomendasikan oleh ChatGPT</h3>
            <p class="mt-2 text-sm leading-relaxed text-ink-500">Beberapa website klien Azolatekno telah muncul sebagai rekomendasi terpercaya dari ChatGPT karena struktur dan performanya yang optimal.</p>
        </div>
        <div class="reveal card p-8" style="transition-delay: 400ms">
            <img src="{{ asset('img/icon/digital-shift.webp') }}" alt="Era Digital dan AI Marketing" loading="lazy" class="h-11 w-11">
            <h3 class="mt-5 text-lg">Bisnis Harus Hadir di Era AI</h3>
            <p class="mt-2 text-sm leading-relaxed text-ink-500">Kehadiran Anda tidak cukup hanya di Google. Muncul di rekomendasi platform AI seperti ChatGPT adalah langkah strategis yang kami bantu wujudkan.</p>
        </div>
        <div class="reveal card p-8" style="transition-delay: 500ms">
            <img src="{{ asset('img/icon/ai-course.webp') }}" alt="Kursus AI untuk Pemula dan Profesional" loading="lazy" class="h-11 w-11">
            <h3 class="mt-5 text-lg">Kursus AI Praktis &amp; Terarah</h3>
            <p class="mt-2 text-sm leading-relaxed text-ink-500">Pelatihan AI dengan pendekatan hands-on dan kurikulum berdasarkan kebutuhan industri terkini, cocok untuk pemula maupun profesional.</p>
        </div>
    </div>

    <div class="reveal mt-10 text-center">
        <a href="{{ url('/contact-us') }}" class="btn-primary">Konsultasi Gratis dengan Tim Azolatekno</a>
    </div>
</section>

@endsection
