{{--
    Hero beranda dengan scroll-story. Foto dibuat dengan Gemini lalu dipotong (resources/hero-src -> public/img/hero).
    Semua teks di panggung (layar laptop, kartu, gelembung chat) adalah HTML dekoratif (aria-hidden),
    sedangkan H1, deskripsi, dan tombol berada di luar "dunia" sehingga tetap terbaca Google dan pembaca layar.
    Butuh: $waHref
--}}
@push('preload')
<link rel="preload" as="image" href="{{ asset('img/hero/scene-dusk.webp') }}" type="image/webp" fetchpriority="high">
@endpush
@push('scripts')
@vite(['resources/css/hero-story.css', 'resources/js/hero-story.js'])
@endpush

<section class="hs" data-hero-story aria-labelledby="hero-title">
    <div class="hs-stage">
        <div class="hs-world" aria-hidden="true">
            <img class="hs-plate" src="{{ asset('img/hero/scene-dusk.webp') }}" width="1376" height="768" alt="" fetchpriority="high" decoding="async">
            <img class="hs-plate hs-plate-lights" src="{{ asset('img/hero/scene-lights.webp') }}" width="1376" height="768" alt="" loading="lazy" fetchpriority="low" decoding="async">

            <div class="hs-shade"></div>

            <div class="hs-lap">
                <img class="hs-lap-img hs-lap-a" src="{{ asset('img/hero/laptop-a.webp') }}" width="791" height="603" alt="" decoding="async">
                <img class="hs-lap-img hs-lap-b" src="{{ asset('img/hero/laptop-b.webp') }}" width="791" height="603" alt="" loading="lazy" fetchpriority="low" decoding="async">
                <img class="hs-lap-img hs-lap-c" src="{{ asset('img/hero/laptop-c.webp') }}" width="791" height="603" alt="" loading="lazy" fetchpriority="low" decoding="async">
                <div class="hs-lap-inner">
                    <div class="hs-site">
                        <div class="hs-bar hs-b1">
                            <span class="hs-dot"></span><span class="hs-logo">Bisnis Anda</span>
                            <span class="hs-nav"></span><span class="hs-nav"></span><span class="hs-nav"></span>
                        </div>
                        <div class="hs-hero hs-b2">
                            <div>
                                <div class="hs-h">Website yang bekerja untuk bisnis Anda</div>
                                <p>Cepat dimuat, mudah ditemukan di Google, dan siap menerima pelanggan.</p>
                                <span class="hs-cta">Hubungi Kami</span>
                            </div>
                            <div class="hs-art"></div>
                        </div>
                        <div class="hs-cards hs-b3">
                            <div class="hs-card"><i></i>Cepat</div>
                            <div class="hs-card"><i></i>Aman</div>
                            <div class="hs-card"><i></i>Ditemukan</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="hs-phone">
                <img src="{{ asset('img/hero/phone-off.webp') }}" width="340" height="696" alt="" decoding="async">
                <img class="hs-phone-on" src="{{ asset('img/hero/phone-on.webp') }}" width="340" height="696" alt="" loading="lazy" fetchpriority="low" decoding="async">
            </div>

            <img class="hs-props" src="{{ asset('img/hero/props.webp') }}" width="1124" height="535" alt="" loading="lazy" fetchpriority="low" decoding="async">

            <div class="hs-chip hs-speed">
                <svg class="hs-ring" viewBox="0 0 100 100"><circle class="tr" cx="50" cy="50" r="42"/><circle class="fg" cx="50" cy="50" r="42"/></svg>
                <span><b>Cepat dimuat</b><small>Kecepatan terjaga</small></span>
            </div>

            <div class="hs-chip hs-rank">
                <span class="u">azolatekno.com</span>
                <span class="t">Jasa Pembuatan Website Profesional</span>
                <span class="d">Website cepat, SEO siap, dan terindeks Google.</span>
                <span class="p">Halaman 1</span>
            </div>

            <div class="hs-bub hs-bub-1">Halo, saya mau tanya jasa website</div>
            <div class="hs-bub me hs-bub-2">Boleh, ceritakan kebutuhannya ya</div>
            <div class="hs-bub hs-bub-3">Terima kasih, saya tunggu kabarnya</div>
        </div>

        <div class="hs-copy">
            <div class="container-app">
                <div class="hs-copy-in">
                    <span class="eyebrow bg-white/10 text-white ring-1 ring-white/25">Kami Mengatasi Solusi, Bukan Sekadar Bikin Website</span>
                    <h1 id="hero-title">Jasa Pembuatan Website, Optimasi SEO Google & AI</h1>
                    <p class="hs-lead">Partner solusi digital terpercaya sejak 2018. Azolatekno membantu bisnis Anda tumbuh lewat pembuatan website modern berkecepatan tinggi, optimasi peringkat halaman 1 Google & AI Overview, hingga otomatisasi bisnis.</p>
                    <div class="hs-btns">
                        <a href="{{ $waHref }}" target="_blank" rel="noopener" class="btn-primary">Konsultasi Gratis Sekarang</a>
                        <a href="{{ url('/layanan') }}" class="btn-ghost-light">Lihat Semua Layanan</a>
                    </div>
                    <div class="hs-rate">
                        <span class="flex text-amber-400">
                            @for ($i = 0; $i < 5; $i++)
                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M10 1.5l2.6 5.4 5.9.7-4.3 4.1 1.1 5.9L10 14.8l-5.3 2.8 1.1-5.9L1.5 7.6l5.9-.7L10 1.5z"/></svg>
                            @endfor
                        </span>
                        <span>Rating 5.0 di Google Maps</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="hs-fin">
            <p>Siap membangun website yang bekerja untuk bisnis Anda?</p>
            <a href="{{ $waHref }}" target="_blank" rel="noopener" class="btn-primary">Konsultasi Gratis Sekarang</a>
        </div>

        <ul class="hs-steps" aria-hidden="true">
            <li class="on">Dibangun</li>
            <li>Dioptimasi</li>
            <li>Ditemukan</li>
            <li>Dihubungi</li>
        </ul>
    </div>
</section>

<section class="bg-ink-950 pb-14 pt-10">
    <div class="container-app">
        <div class="mx-auto grid max-w-3xl grid-cols-2 gap-6 sm:grid-cols-4">
            @foreach ([['7+', 'Tahun Pengalaman'], ['50+', 'Project Selesai'], ['5.0', 'Rating Google'], ['100%', 'Konsultasi Gratis']] as [$num, $label])
                <div class="text-center">
                    <p class="font-display text-2xl font-semibold text-white sm:text-3xl">{{ $num }}</p>
                    <p class="mt-1 text-xs text-white/60 sm:text-sm">{{ $label }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>


