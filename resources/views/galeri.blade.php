@extends('layouts.app')

@push('json-ld')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    { "@type": "ListItem", "position": 1, "name": "Beranda", "item": "{{ url('/') }}" },
    { "@type": "ListItem", "position": 2, "name": "Galeri", "item": "{{ url('/galeri') }}" }
  ]
}
</script>
@if ($images->isNotEmpty())
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ImageGallery",
  "name": "Galeri Azolatekno",
  "url": {!! json_encode(url('/galeri')) !!},
  "image": {!! json_encode($images->map(fn ($img) => url('img/gallery/' . $img['file']))->values()->all()) !!}
}
</script>
@endif
@endpush

@section('content')

<section class="relative overflow-hidden bg-ink-950 pb-20 pt-36 sm:pb-24 sm:pt-44">
    <div class="pointer-events-none absolute inset-0 bg-brand-gradient opacity-[0.85]"></div>
    <div class="pointer-events-none absolute inset-0 opacity-[0.07]" style="background-image:radial-gradient(circle,#fff 1px,transparent 1px);background-size:26px 26px;"></div>

    <div class="container-app relative">
        <nav class="text-sm text-white/70">
            <a href="{{ url('/') }}" class="hover:text-white">Beranda</a>
            <span class="mx-2">/</span>
            <span class="text-white">Galeri</span>
        </nav>

        <div class="mx-auto mt-6 max-w-2xl text-center">
            <span class="eyebrow bg-white/10 text-white ring-1 ring-white/25">Galeri</span>
            <h1 class="mt-5 text-4xl font-semibold text-white sm:text-5xl">Dokumentasi Kerja Kami</h1>
            <p class="mx-auto mt-5 max-w-xl text-white/80">
                Cuplikan hasil desain, konten, dan project yang sudah kami kerjakan bersama klien.
            </p>
        </div>
    </div>
</section>

<section class="container-app py-20 sm:py-24">
    @if ($images->isEmpty())
        <div class="reveal card mx-auto max-w-xl p-10 text-center text-ink-500">
            <p>Belum ada gambar di galeri.</p>
            <p class="mt-2 text-sm">Tambahkan file gambar (jpg/png/webp/gif) ke folder <code class="rounded bg-ink-50 px-1.5 py-0.5 text-ink-700">public/img/gallery</code> &mdash; ukuran lebar/tinggi bebas, tampilan akan menyesuaikan otomatis.</p>
        </div>
    @else
        <div class="columns-1 gap-4 sm:columns-3 lg:columns-3">
            @foreach ($images as $img)
                <button
                    type="button"
                    class="gallery-item reveal mb-4 block w-full overflow-hidden rounded-2xl shadow-soft transition-transform duration-300 hover:-translate-y-1"
                    data-full="{{ asset('img/gallery/' . $img['file']) }}"
                    data-alt="{{ $img['alt'] }}"
                >
                    <img
                        src="{{ asset('img/gallery/' . $img['file']) }}"
                        alt="{{ $img['alt'] }}"
                        loading="lazy"
                        class="block w-full"
                    >
                </button>
            @endforeach
        </div>
    @endif
</section>

<div id="gallery-lightbox" class="fixed inset-0 z-[60] hidden items-center justify-center bg-ink-950/90 p-4 sm:p-10" role="dialog" aria-modal="true">
    <button type="button" id="gallery-lightbox-close" aria-label="Tutup" class="absolute right-4 top-4 flex h-10 w-10 items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
    </button>
    <img id="gallery-lightbox-img" src="" alt="" class="max-h-full max-w-full rounded-xl object-contain">
</div>

@push('scripts-bottom')
<script>
(function () {
    var lightbox = document.getElementById('gallery-lightbox');
    if (!lightbox) return;
    var lightboxImg = document.getElementById('gallery-lightbox-img');
    var closeBtn = document.getElementById('gallery-lightbox-close');

    document.querySelectorAll('.gallery-item').forEach(function (item) {
        item.addEventListener('click', function () {
            lightboxImg.src = item.dataset.full;
            lightboxImg.alt = item.dataset.alt || '';
            lightbox.classList.remove('hidden');
            lightbox.classList.add('flex');
        });
    });

    function closeLightbox() {
        lightbox.classList.add('hidden');
        lightbox.classList.remove('flex');
        lightboxImg.src = '';
    }

    closeBtn.addEventListener('click', closeLightbox);
    lightbox.addEventListener('click', function (e) {
        if (e.target === lightbox) closeLightbox();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeLightbox();
    });
})();
</script>
@endpush

@endsection
