@extends('layouts.app')

@push('json-ld')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    { "@type": "ListItem", "position": 1, "name": "Beranda", "item": "{{ url('/') }}" },
    { "@type": "ListItem", "position": 2, "name": "Informasi Penting", "item": "{{ url('/informasi-penting') }}" }
  ]
}
</script>
@endpush

@section('content')

<section class="relative overflow-hidden bg-ink-950 pb-20 pt-36 sm:pb-24 sm:pt-44">
    <div class="pointer-events-none absolute inset-0 bg-brand-gradient opacity-[0.85]"></div>
    <div class="pointer-events-none absolute inset-0 opacity-[0.07]" style="background-image:radial-gradient(circle,#fff 1px,transparent 1px);background-size:26px 26px;"></div>

    <div class="container-app relative">
        <nav class="text-sm text-white/70">
            <a href="{{ url('/') }}" class="hover:text-white">Beranda</a>
            <span class="mx-2">/</span>
            <span class="text-white">Informasi Penting</span>
        </nav>

        <div class="mx-auto mt-6 max-w-2xl text-center">
            <span class="eyebrow bg-white/10 text-white ring-1 ring-white/25">Informasi Penting</span>
            <h1 class="mt-5 text-4xl font-semibold text-white sm:text-5xl">Panduan &amp; Insight Jasa Digital</h1>
            <p class="mx-auto mt-5 max-w-xl text-white/80">
                Kumpulan panduan seputar pembuatan website, SEO, Google Maps, hingga optimasi TikTok Shop &mdash; ditulis berdasarkan pengalaman kerja nyata Azolatekno bersama klien.
            </p>
        </div>
    </div>
</section>

<section class="container-app py-20 sm:py-24">
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($pages as $i => $page)
            <a href="{{ url('/' . $page->slug_content) }}" class="reveal card group flex flex-col overflow-hidden" style="transition-delay: {{ ($i % 3) * 100 }}ms">
                <div class="aspect-[40/21] w-full overflow-hidden">
                    <x-content-image :path="'img/content/' . $page->img_content" :alt="$page->judul" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105" />
                </div>
                <div class="flex flex-1 flex-col p-6">
                    <span class="eyebrow w-fit">{{ $page->kategori_konten ?? 'Jasa Digital' }}</span>
                    <h2 class="mt-3 text-lg leading-snug text-ink-800 group-hover:text-brand-700">{{ $page->judul }}</h2>
                    <p class="mt-2 flex-1 text-sm leading-relaxed text-ink-500">
                        {{ \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($page->short_desc))), 110) }}
                    </p>
                    <span class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-brand-700">
                        Baca Selengkapnya
                        <svg class="h-3.5 w-3.5 transition-transform group-hover:translate-x-1" viewBox="0 0 20 20" fill="none"><path d="M5 10h10M11 5l5 5-5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                </div>
            </a>
        @endforeach
    </div>

    <div class="mt-14">
        <x-affiliate-jagoanhosting
            title="Rekomendasi Hosting & Server Terbaik untuk Bisnis Anda"
            description="Semua website dan sistem informasi klien Azolatekno dibangun di atas pondasi server yang stabil dan kencang. Dapatkan diskon ekstra 10% untuk Cloud Hosting & VPS di Jagoan Hosting menggunakan kupon resmi Azolatekno."
        />
    </div>
</section>

@include('partials.home-articles')

<section class="container-app pb-24">
    <div class="reveal relative overflow-hidden rounded-3xl bg-brand-gradient px-8 py-16 text-center sm:px-16">
        <div class="pointer-events-none absolute inset-0 opacity-[0.08]" style="background-image:radial-gradient(circle,#fff 1px,transparent 1px);background-size:22px 22px;"></div>
        <div class="relative mx-auto max-w-xl">
            <h2 class="text-3xl text-white sm:text-4xl">Butuh Solusi Digital untuk Bisnis Anda?</h2>
            <p class="mt-4 text-white/85">Konsultasikan kebutuhan website, SEO, atau optimasi marketplace Anda sekarang &mdash; gratis, tanpa komitmen.</p>
            <a href="https://wa.me/6285129370703?text={{ rawurlencode('Halo admin Azolatekno, saya mau tanya jasa azolatekno.') }}" target="_blank" rel="noopener" class="btn-ghost-light mt-8 bg-white text-brand-700 ring-0 hover:bg-white/90">
                Mulai Konsultasi Gratis
            </a>
        </div>
    </div>
</section>

@endsection
