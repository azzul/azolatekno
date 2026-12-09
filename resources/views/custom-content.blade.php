@extends('layouts.app')

@php
    $waHref = 'https://wa.me/6285129370703?text=' . rawurlencode('Halo admin Azolatekno, saya mau tanya ' . $konten->page_name . '. Saya dapat info dari ' . url()->current());

    // FAQ gabungan: kolom faq (admin) + FAQ microdata di dalam isi, tanpa duplikat. Dipakai untuk JSON-LD.
    $faqItems = content_faq_items($konten->faq ?? [], $konten->isi ?? '');
    $adminFaq = collect($konten->faq ?? [])->filter(fn ($f) => ! empty($f['pertanyaan']) && ! empty($f['jawaban']))->values();

    $galleryItems = $konten->gallery ?? [];
    if (is_string($galleryItems)) {
        $galleryItems = json_decode($galleryItems, true) ?? [];
    }

    // Daftar isi dibuat di server dari heading H2/H3 supaya terbaca crawler dan punya tautan jangkar.
    $toc = content_toc($konten->isi ?? '');
    $tocItems = $toc['items'];
    if (!empty($galleryItems) && count($galleryItems) > 0) {
        $tocItems[] = ['level' => 2, 'text' => 'Bukti Hasil Pengerjaan & Portofolio', 'id' => 'galeri-bukti'];
    }
    if ($adminFaq->isNotEmpty()) {
        $tocItems[] = ['level' => 2, 'text' => 'Pertanyaan yang Sering Ditanyakan', 'id' => 'pertanyaan-umum'];
    }
    $showToc = ($konten->tampilkan_daftar_isi ?? true) && count($tocItems) >= 2;
    $keywordList = trim(implode(', ', array_filter([$konten->keyword_utama, $konten->keyword_sampingan]))) ?: (string) $konten->keyword;
@endphp

@push('json-ld')
@unless (str_contains((string) ($konten->isi ?? ''), '"@type": "Service"'))
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    'name' => $konten->page_name ?: $konten->judul,
    'serviceType' => $konten->page_name ?: $konten->judul,
    'description' => trim(preg_replace('/\s+/', ' ', strip_tags($konten->short_desc))),
    'url' => url()->current(),
    'provider' => ['@type' => 'Organization', '@id' => config('site.url') . '/#organization', 'name' => config('site.name'), 'url' => config('site.url') . '/'],
    'areaServed' => ['@type' => 'Country', 'name' => 'Indonesia'],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
</script>
@endunless
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebPage",
  "name": {!! json_encode($konten->judul) !!},
  "url": {!! json_encode(url()->current()) !!},
  "description": {!! json_encode(trim(preg_replace('/\s+/', ' ', strip_tags($konten->short_desc)))) !!},
  @if ($keywordList !== '')
  "keywords": {!! json_encode($keywordList, JSON_UNESCAPED_UNICODE) !!},
  @endif
  @if ($showToc)
  "hasPart": {!! json_encode(array_map(fn ($t) => ['@type' => 'WebPageElement', 'name' => $t['text'], 'url' => url()->current() . '#' . $t['id']], array_values(array_filter($tocItems, fn ($t) => $t['level'] === 2))), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!},
  @endif
  "publisher": {
    "@type": "Organization",
    "name": "Azolatekno",
    "sameAs": {!! json_encode(config('site.same_as'), JSON_UNESCAPED_SLASHES) !!},
    "url": "https://azolatekno.com",
    "logo": { "@type": "ImageObject", "url": "https://azolatekno.com/img/azolatekno-square.webp" }
  }
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    { "@type": "ListItem", "position": 1, "name": "Beranda", "item": "{{ url('/') }}" },
    { "@type": "ListItem", "position": 2, "name": "Informasi Penting", "item": "{{ url('/informasi-penting') }}" },
    { "@type": "ListItem", "position": 3, "name": "{{ $konten->page_name }}", "item": "{{ url()->current() }}" }
  ]
}
</script>
@if (count($faqItems))
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    @foreach ($faqItems as $faq)
    {
      "@type": "Question",
      "name": {!! json_encode($faq['question']) !!},
      "acceptedAnswer": { "@type": "Answer", "text": {!! json_encode($faq['answer']) !!} }
    }@if (!$loop->last),@endif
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
            <a href="{{ url('/informasi-penting') }}" class="hover:text-white">Informasi Penting</a>
            <span class="mx-2">/</span>
            <span class="text-white">{{ $konten->page_name }}</span>
        </nav>
        <div class="mx-auto mt-6 max-w-2xl text-center">
            <h1 class="text-3xl font-semibold text-white sm:text-4xl">{{ preg_replace('/\s+[–|-]\s*Azolatekno\s*$/iu', '', $konten->judul) }}</h1>
            @if (!empty($konten->short_desc))
                <p class="mx-auto mt-4 max-w-xl text-white/80">{{ trim(preg_replace('/\s+/', ' ', strip_tags($konten->short_desc))) }}</p>
            @endif
        </div>
    </div>
</section>

<section class="container-app py-16 sm:py-20">
    <div class="grid gap-10 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <div class="reveal aspect-[40/21] w-full overflow-hidden rounded-3xl bg-ink-100">
                <x-content-image :path="'img/content/' . $konten->img_content" :alt="$konten->judul" class="h-full w-full object-cover" />
            </div>

            @if ($showToc)
                <details class="card mt-8 p-5 lg:hidden" open>
                    <summary class="cursor-pointer text-sm font-semibold text-ink-900">Daftar Isi</summary>
                    @include('partials.content-toc-list', ['tocItems' => $tocItems])
                </details>
            @endif

            @php
                $contentParts = split_html_before_faq(clean_dashes($toc['html']));
            @endphp

            <article id="contentWrapper" class="reveal prose prose-slate mt-10 max-w-none prose-headings:scroll-mt-28 prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
                {!! $contentParts['before'] !!}
            </article>

            @if (str_contains($konten->slug_content, 'hosting') || str_contains($konten->slug_content, 'upload-project-ai'))
                <x-affiliate-jagoanhosting
                    title="Belum Punya Hosting atau VPS untuk Project Anda?"
                    description="Jagoan Hosting menyediakan Cloud Hosting & VPS performa tinggi (LiteSpeed) yang sangat cocok untuk deploy web, script Python, bot AI, atau framework Laravel. Dapatkan potongan harga ekstra 10% dengan kode promo Azolatekno."
                />
            @endif

            {{-- Section Galeri & Bukti Hasil Pengerjaan (di antara Deskripsi dan FAQ) --}}
            @include('partials.service-gallery', [
                'galleryItems' => $galleryItems,
                'contextName' => $konten->page_name ?: $konten->judul,
                'subtitle' => 'Dokumentasi hasil pengerjaan, dashboard performa, dan portofolio nyata proyek klien bersama Azolatekno.',
            ])

            @if ($contentParts['after'] !== '')
                <article class="reveal prose prose-slate mt-6 max-w-none prose-headings:scroll-mt-28 prose-headings:font-display prose-headings:font-medium prose-headings:text-ink-900 prose-a:text-brand-700 prose-strong:text-ink-900">
                    {!! $contentParts['after'] !!}
                </article>
            @endif

            @if ($adminFaq->isNotEmpty())
                <section id="pertanyaan-umum" class="mt-12 scroll-mt-28" aria-labelledby="faq-heading">
                    <h2 id="faq-heading" class="text-2xl font-medium text-ink-900">Pertanyaan yang Sering Ditanyakan</h2>
                    <div class="mt-6 space-y-3">
                        @foreach ($adminFaq as $faq)
                            <details class="group rounded-2xl border border-ink-100 bg-white px-6 py-5 shadow-soft">
                                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-base font-semibold text-ink-900">
                                    <span>{{ clean_dashes($faq['pertanyaan']) }}</span>
                                    <span class="text-xl text-brand-600 transition-transform group-open:rotate-45" aria-hidden="true">+</span>
                                </summary>
                                <p class="mt-3 text-sm leading-relaxed text-ink-500">{!! nl2br(e(clean_dashes($faq['jawaban']))) !!}</p>
                            </details>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>

        <aside class="lg:col-span-1">
            <div class="reveal card sticky top-28 p-8">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('img/azolatekno-square.webp') }}" alt="Logo Azolatekno" class="h-12 w-12 rounded-xl object-cover" loading="lazy">
                    <div>
                        <p class="text-sm font-semibold text-ink-900">Azolatekno</p>
                        <p class="text-xs text-ink-400">Rating 5,0 di Google Maps</p>
                    </div>
                </div>
                <a href="{{ $waHref }}" target="_blank" rel="nofollow noopener noreferrer" class="btn-primary mt-6 w-full">
                    Konsultasi via WhatsApp
                </a>
                <a href="tel:+6285129370703" class="btn-outline mt-3 w-full">
                    +62 851 2937 0703
                </a>

                @if ($showToc)
                    <nav class="mt-6 hidden border-t border-ink-100 pt-6 text-sm lg:block" aria-label="Daftar isi">
                        <p class="mb-3 text-xs font-semibold uppercase tracking-wider text-ink-400">Daftar Isi</p>
                        @include('partials.content-toc-list', ['tocItems' => $tocItems])
                    </nav>
                @endif

                @if (str_contains($konten->slug_content, 'hosting') || str_contains($konten->slug_content, 'upload-project-ai'))
                    <x-affiliate-jagoanhosting variant="sidebar" />
                @endif
            </div>
        </aside>
    </div>
</section>

<section class="bg-ink-50/60 py-16 sm:py-20">
    <div class="container-app">
        <div class="reveal mx-auto max-w-2xl text-center">
            <span class="eyebrow">Layanan Kami</span>
            <h2 class="mt-4 text-3xl">Layanan Lainnya dari Azolatekno</h2>
        </div>

        <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($products as $i => $product)
                <a href="{{ url('/layanan/' . $product->slug_produk) }}" class="reveal card group flex flex-col overflow-hidden" style="transition-delay: {{ ($i % 3) * 100 }}ms">
                    <div class="aspect-[40/21] w-full overflow-hidden bg-ink-100">
                        <x-product-image :product="$product" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
                    </div>
                    <div class="p-6">
                        <h3 class="text-lg">{{ $product->nama_produk }}</h3>
                        <p class="mt-2 line-clamp-2 text-sm text-ink-500">{{ trim(preg_replace('/\s+/', ' ', strip_tags($product->spesifikasi))) }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

@if (!empty($galleryItems) && is_array($galleryItems) && count($galleryItems) > 0)
<div id="custom-gallery-lightbox" class="fixed inset-0 z-[60] hidden items-center justify-center bg-ink-950/90 p-4 sm:p-10" role="dialog" aria-modal="true">
    <button type="button" id="custom-gallery-close" aria-label="Tutup" class="absolute right-4 top-4 flex h-10 w-10 items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20 transition">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
    </button>
    <div class="flex max-h-full max-w-4xl flex-col items-center">
        <img id="custom-gallery-lightbox-img" src="" alt="" class="max-h-[80vh] w-auto rounded-xl object-contain shadow-2xl">
        <p id="custom-gallery-lightbox-caption" class="mt-3 text-center text-sm font-medium text-white/90"></p>
    </div>
</div>

@push('scripts-bottom')
<script>
(function () {
    var lightbox = document.getElementById('custom-gallery-lightbox');
    if (!lightbox) return;
    var lightboxImg = document.getElementById('custom-gallery-lightbox-img');
    var lightboxCaption = document.getElementById('custom-gallery-lightbox-caption');
    var closeBtn = document.getElementById('custom-gallery-close');

    document.querySelectorAll('.custom-gallery-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            lightboxImg.src = btn.dataset.full;
            lightboxCaption.textContent = btn.dataset.caption || '';
            lightbox.classList.remove('hidden');
            lightbox.classList.add('flex');
        });
    });

    function closeLightbox() {
        lightbox.classList.add('hidden');
        lightbox.classList.remove('flex');
        lightboxImg.src = '';
        lightboxCaption.textContent = '';
    }

    if (closeBtn) closeBtn.addEventListener('click', closeLightbox);
    lightbox.addEventListener('click', function (e) {
        if (e.target === lightbox) closeLightbox();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeLightbox();
    });
})();
</script>
@endpush
@endif

@endsection
