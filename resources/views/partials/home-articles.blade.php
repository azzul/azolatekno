{{--
    Artikel terbaru dari blog WordPress (/artikel/).
    Dirender langsung di sisi server (SSR) lengkap dengan gambar Featured Image (_thumbnail_id)
    melalui helper wordpress_latest_posts() supaya tampil dengan thumbnail asli dan langsung
    terindeks oleh Googlebot.
--}}
@php
    $latestArticles = wordpress_latest_posts(6);
@endphp

<section class="container-app py-20 sm:py-24" aria-labelledby="artikel-terbaru" data-latest-posts>
    <div class="reveal mx-auto max-w-2xl text-center">
        <span class="eyebrow">Insight &amp; Blog</span>
        <h2 id="artikel-terbaru" class="mt-4 text-3xl sm:text-4xl">Artikel Terbaru Seputar Website, SEO, dan AI</h2>
        <p class="mt-4 text-ink-500">Riset, panduan teknis, dan tips praktis dari tim Azolatekno untuk membantu bisnis Anda ditemukan di Google maupun mesin pencari AI.</p>
    </div>

    <div data-posts-grid class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($latestArticles as $i => $post)
            <a href="{{ $post['url'] }}" class="reveal card group flex flex-col overflow-hidden" style="transition-delay: {{ ($i % 3) * 100 }}ms">
                <div class="aspect-[16/9] w-full overflow-hidden bg-ink-100">
                    <img
                        src="{{ $post['image'] ?? asset('img/share-azolatekno.jpg') }}"
                        alt="{{ $post['title'] }}"
                        loading="lazy"
                        decoding="async"
                        class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                    >
                </div>
                <div class="flex flex-1 flex-col p-6">
                    <div class="flex items-center gap-2 text-xs text-ink-400">
                        @if (!empty($post['category']))
                            <span class="font-semibold text-brand-700">{{ $post['category'] }}</span>
                            <span>&bull;</span>
                        @endif
                        <time datetime="{{ $post['iso_date'] }}">{{ $post['date'] }}</time>
                    </div>
                    <h3 class="mt-2.5 text-lg leading-snug text-ink-900 group-hover:text-brand-700">{{ $post['title'] }}</h3>
                    <p class="mt-2 line-clamp-2 flex-1 text-sm leading-relaxed text-ink-500">{{ $post['excerpt'] }}</p>
                    <span class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-brand-700">
                        Baca Selengkapnya
                        <svg class="h-3.5 w-3.5 transition-transform group-hover:translate-x-1" viewBox="0 0 20 20" fill="none"><path d="M5 10h10M11 5l5 5-5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                </div>
            </a>
        @endforeach
    </div>

    <div class="reveal mt-10 text-center">
        <a href="{{ url('/artikel/') }}" class="btn-outline">Lihat Semua Artikel</a>
    </div>
</section>


