{{-- Tools gratis: halaman yang sudah paling banyak dikunjungi dijadikan pintu masuk ke layanan. --}}
@php
    $featuredSlugs = [
        'struk-online-generator',
        'hpp-calculator-online',
        'quotation-penawaran-harga-online-gratis',
        'invoice-generator-online-gratis-pdf',
        'cek-kecepatan-core-web-vitals',
        'ai-readiness-audit',
    ];
    $toolItems = collect(config('tools.items', []))->keyBy('slug');
@endphp

<section class="bg-ink-50/60 py-20 sm:py-24" aria-labelledby="tools-gratis">
    <div class="container-app">
        <div class="reveal mx-auto max-w-2xl text-center">
            <span class="eyebrow">Tools Gratis</span>
            <h2 id="tools-gratis" class="mt-4 text-3xl sm:text-4xl">Tools Online Gratis untuk Bisnis dan UMKM</h2>
            <p class="mt-4 text-ink-500">Alat bantu praktis untuk usaha Anda. Tanpa daftar, tanpa biaya.</p>
        </div>

        <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($featuredSlugs as $i => $slug)
                @continue(! $toolItems->has($slug))
                @php $tool = $toolItems->get($slug); @endphp
                <a href="{{ url('/tools/' . $slug) }}" class="reveal card group flex flex-col p-6" style="transition-delay: {{ ($i % 3) * 80 }}ms">
                    <h3 class="text-base">{{ $tool['title'] }}</h3>
                    <p class="mt-2 flex-1 text-sm leading-relaxed text-ink-500">{{ $tool['card_description'] ?? '' }}</p>
                    <span class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-brand-700">
                        Coba sekarang
                        <svg class="h-3.5 w-3.5 transition-transform group-hover:translate-x-1" viewBox="0 0 20 20" fill="none"><path d="M5 10h10M11 5l5 5-5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                </a>
            @endforeach
        </div>

        <div class="reveal mt-10 text-center">
            <a href="{{ url('/tools') }}" class="btn-outline">Lihat Semua Tools Gratis</a>
        </div>
    </div>
</section>
