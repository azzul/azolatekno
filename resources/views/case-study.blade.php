@extends('layouts.app')

@php
    $initials = collect(explode(' ', $case['name']))->map(fn($w) => mb_substr($w, 0, 1))->take(2)->implode('');
@endphp

@push('json-ld')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    { "@type": "ListItem", "position": 1, "name": "Beranda", "item": "{{ url('/') }}" },
    { "@type": "ListItem", "position": 2, "name": "Klien Kami", "item": "{{ url('/klien-kami') }}" },
    { "@type": "ListItem", "position": 3, "name": {!! json_encode($case['name']) !!}, "item": "{{ url('/klien-kami/' . $case['slug']) }}" }
  ]
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "CreativeWork",
  "name": {!! json_encode('Studi Kasus ' . $case['name']) !!},
  "about": {!! json_encode($case['name']) !!},
  "description": {!! json_encode($case['meta']['description']) !!},
  "url": "{{ url('/klien-kami/' . $case['slug']) }}",
  "creator": { "@type": "Organization", "name": "Azolatekno", "url": "https://azolatekno.com", "sameAs": {!! json_encode(config('site.same_as'), JSON_UNESCAPED_SLASHES) !!} }
}
</script>
@if (!empty($case['faqs']))
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    @foreach ($case['faqs'] as $faq)
    { "@type": "Question", "name": {!! json_encode($faq['q']) !!}, "acceptedAnswer": { "@type": "Answer", "text": {!! json_encode($faq['a']) !!} } }@if(!$loop->last),@endif
    @endforeach
  ]
}
</script>
@endif
@endpush

@section('content')

<section class="relative overflow-hidden bg-ink-950 pb-16 pt-32 sm:pb-20 sm:pt-40">
    <div class="pointer-events-none absolute inset-0 bg-brand-gradient opacity-[0.85]"></div>
    <div class="pointer-events-none absolute inset-0 opacity-[0.07]" style="background-image:radial-gradient(circle,#fff 1px,transparent 1px);background-size:26px 26px;"></div>
    <div class="container-app relative">
        <nav class="text-sm text-white/70">
            <a href="{{ url('/') }}" class="hover:text-white">Beranda</a>
            <span class="mx-2">/</span>
            <a href="{{ url('/klien-kami') }}" class="hover:text-white">Klien Kami</a>
            <span class="mx-2">/</span>
            <span class="text-white">{{ $case['name'] }}</span>
        </nav>

        <div class="mx-auto mt-8 flex max-w-2xl flex-col items-center text-center">
            @php
                $caseLogo = null;
                if (!empty($case['logo'])) {
                    $caseLogo = (str_starts_with($case['logo'], 'http') || str_starts_with($case['logo'], 'img/'))
                        ? asset($case['logo'])
                        : asset('storage/' . $case['logo']);
                }
            @endphp
            @if ($caseLogo)
                <img src="{{ $caseLogo }}" alt="Logo {{ $case['name'] }}" loading="lazy" class="h-14 w-auto max-w-[180px] object-contain">
            @else
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white/10 text-lg font-semibold text-white ring-1 ring-white/25">{{ $initials }}</div>
            @endif
            <span class="eyebrow mt-5 bg-white/10 text-white ring-1 ring-white/25">{{ $case['sector'] }}{{ $case['city'] ? ' · ' . $case['city'] : '' }}</span>
            <h1 class="mt-4 text-3xl font-semibold text-white sm:text-4xl">Studi Kasus {{ $case['name'] }}</h1>
            <p class="mt-4 max-w-xl text-white/80">{{ $case['hero_subtitle'] }}</p>

            <div class="mt-6 flex flex-wrap justify-center gap-2">
                @foreach ($case['services'] as $service)
                    <span class="rounded-full bg-white/10 px-3 py-1.5 text-xs text-white/85 ring-1 ring-white/20">{{ $service }}</span>
                @endforeach
            </div>

            @if (!empty($case['website']))
                <a href="{{ $case['website'] }}" target="_blank" rel="nofollow noopener" class="mt-6 inline-flex items-center gap-1 text-sm font-semibold text-white hover:text-white/80">
                    Kunjungi {{ parse_url($case['website'], PHP_URL_HOST) }}
                    <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="none"><path d="M5 10h10M11 5l5 5-5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
            @endif
        </div>
    </div>
</section>

<section class="container-app py-16 sm:py-20">
    <div class="mx-auto grid max-w-4xl gap-8 sm:grid-cols-2">
        <div class="reveal card p-8">
            <span class="eyebrow">Tantangan</span>
            <div class="mt-4 space-y-3 text-sm leading-relaxed text-ink-600">
                @foreach ($case['challenge'] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
        </div>
        <div class="reveal card p-8" style="transition-delay: 100ms">
            <span class="eyebrow">Solusi dari Azolatekno</span>
            <p class="mt-4 text-sm leading-relaxed text-ink-600">{{ $case['solution_intro'] }}</p>
            <ul class="mt-4 space-y-2 text-sm leading-relaxed text-ink-600">
                @foreach ($case['solution_points'] as $point)
                    <li class="flex gap-2"><span class="mt-1 flex h-1.5 w-1.5 flex-none rounded-full bg-brand-500"></span>{{ $point }}</li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="reveal mx-auto mt-8 max-w-4xl rounded-3xl bg-brand-gradient p-8 sm:p-10">
        <span class="eyebrow bg-white/15 text-white ring-1 ring-white/25">Hasil yang Dicapai</span>
        <ul class="mt-4 space-y-3">
            @foreach ($case['results'] as $result)
                <li class="flex gap-3 text-sm leading-relaxed text-white sm:text-base">
                    <svg class="mt-0.5 h-5 w-5 flex-none text-white" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 010 1.4l-7.5 7.5a1 1 0 01-1.4 0l-3.5-3.5a1 1 0 111.4-1.4l2.8 2.8 6.8-6.8a1 1 0 011.4 0z" clip-rule="evenodd"/></svg>
                    {{ $result }}
                </li>
            @endforeach
        </ul>
    </div>
</section>

@if (!empty($case['related_products']))
<section class="bg-ink-50/60 py-16 sm:py-20">
    <div class="container-app">
        <div class="reveal mx-auto max-w-2xl text-center">
            <span class="eyebrow">Layanan Terkait</span>
            <h2 class="mt-4 text-3xl">Butuh Solusi Serupa untuk Bisnis Anda?</h2>
        </div>
        <div class="mt-10 flex flex-wrap justify-center gap-4">
            @foreach ($case['related_products'] as $product)
                <a href="{{ url('/layanan/' . $product['slug']) }}" class="btn-outline">{{ $product['label'] }}</a>
            @endforeach
        </div>
    </div>
</section>
@endif

@if (!empty($case['faqs']))
<section class="container-app py-16 sm:py-20">
    <div class="reveal mx-auto max-w-2xl text-center">
        <span class="eyebrow">FAQ</span>
        <h2 class="mt-4 text-3xl">Pertanyaan Seputar Studi Kasus Ini</h2>
    </div>
    <div class="faq-accordion reveal mx-auto mt-10 max-w-2xl">
        @foreach ($case['faqs'] as $faq)
        <div class="faq-item">
            <button class="faq-question">{{ $faq['q'] }}</button>
            <div class="faq-answer"><p>{{ $faq['a'] }}</p></div>
        </div>
        @endforeach
    </div>
</section>
@endif

<section class="container-app pb-24">
    <div class="reveal relative mx-auto max-w-4xl overflow-hidden rounded-3xl bg-ink-950 px-8 py-16 text-center sm:px-16">
        <div class="pointer-events-none absolute inset-0 opacity-[0.08]" style="background-image:radial-gradient(circle,#fff 1px,transparent 1px);background-size:22px 22px;"></div>
        <div class="relative mx-auto max-w-xl">
            <h2 class="text-3xl text-white sm:text-4xl">Ingin Hasil Serupa untuk Bisnis Anda?</h2>
            <p class="mt-4 text-white/85">Ceritakan kebutuhan digital bisnis Anda, tim Azolatekno bantu rancang strategi yang tepat.</p>
            <a href="{{ url('/contact-us') }}" class="btn-ghost-light mt-8 bg-white text-brand-700 ring-0 hover:bg-white/90">Konsultasi Gratis Sekarang</a>
        </div>
    </div>
</section>

@endsection

@push('scripts-bottom')
@include('tools.partials.faq-toggle-script')
@endpush
