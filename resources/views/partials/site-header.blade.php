@php
    $navLinks = [
        ['label' => 'Beranda', 'href' => url('/')],
        ['label' => 'Klien Kami', 'href' => url('/klien-kami')],
        ['label' => 'Galeri', 'href' => url('/galeri')],
        ['label' => 'Tentang Kami', 'href' => url('/about-us')],
        ['label' => 'Testimonial', 'href' => url('/testimonial')],
    ];
    $serviceLinks = [
        [
            'label' => 'Jasa Pembuatan Website',
            'desc' => 'Company profile, UMKM, dan custom web',
            'href' => url('/layanan/jasa-pembuatan-website')
        ],
        [
            'label' => 'Jasa SEO Google & AI',
            'desc' => 'Optimasi ranking halaman 1 & AI Overview',
            'href' => url('/layanan/jasa-seo-google-ai')
        ],
        [
            'label' => 'Paket Web + Hosting + SEO',
            'desc' => 'Solusi all-in-one langsung siap online',
            'href' => url('/layanan/paket-web-hosting-seo')
        ],
        [
            'label' => 'Layanan Integrasi AI & Chatbot',
            'desc' => 'Bot WhatsApp, API, dan automasi AI bisnis',
            'href' => url('/layanan/layanan-integrasi-ai')
        ],
        [
            'label' => 'Optimasi Google Maps (Local SEO)',
            'desc' => 'Dominasi pencarian lokal & Google Maps',
            'href' => url('/layanan/optimasi-google-maps')
        ],
        [
            'label' => 'Daftar Harga & Paket (Pricelist)',
            'desc' => 'Transparan, mulai dari 500 ribuan',
            'href' => url('/pricelist')
        ],
    ];
    $toolLinks = [
        ['label' => 'Struk Online Generator', 'href' => url('/tools/struk-online-generator')],
        ['label' => 'Invoice Generator', 'href' => url('/tools/invoice-generator-online-gratis-pdf')],
        ['label' => 'Kalkulator HPP', 'href' => url('/tools/hpp-calculator-online')],
        ['label' => 'Buat Penawaran Online', 'href' => url('/tools/quotation-penawaran-harga-online-gratis')],
        ['label' => 'Semua Tools Gratis', 'href' => url('/tools')],
    ];
    $infoLinks = [
        ['label' => 'Informasi Penting', 'href' => url('/informasi-penting')],
        ['label' => 'Program Afiliasi (10%)', 'href' => url('/affiliate')],
        ['label' => 'Artikel & Insight', 'href' => url('/artikel/')],
        ['label' => 'Kontak Kami', 'href' => url('/contact-us')],
    ];
    $waHref = 'https://wa.me/6285129370703?text=' . rawurlencode('Halo admin Azolatekno, saya mau tanya jasa azolatekno.');
@endphp

<header id="site-header" class="fixed inset-x-0 top-0 z-50 border-b border-transparent bg-white/85 backdrop-blur-md transition-shadow duration-300 [&.is-scrolled]:shadow-soft [&.is-scrolled]:border-ink-100">
    <div class="container-app flex h-20 items-center justify-between py-3">
        <a href="{{ url('/') }}" class="flex shrink-0 items-center" title="Azolatekno">
            <img src="{{ asset('img/azolatekno-width.webp') }}" alt="Azolatekno" class="h-9 w-auto sm:h-10" width="180" height="40">
        </a>

        <nav class="hidden items-center gap-1 lg:flex">
            <a href="{{ url('/') }}" class="rounded-full px-3.5 py-2 text-sm font-semibold text-ink-600 transition-colors hover:bg-brand-50 hover:text-brand-700">
                Beranda
            </a>

            {{-- Dropdown Layanan Nasional & Komersial --}}
            <div class="group relative">
                <button type="button" class="flex items-center gap-1 rounded-full px-3.5 py-2 text-sm font-semibold text-ink-600 transition-colors hover:bg-brand-50 hover:text-brand-700">
                    Layanan
                    <svg class="h-3.5 w-3.5 transition-transform group-hover:rotate-180" viewBox="0 0 20 20" fill="none"><path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
                <div class="invisible absolute left-1/2 -translate-x-1/2 top-full w-96 pt-3 opacity-0 transition-all duration-200 group-hover:visible group-hover:opacity-100">
                    <div class="overflow-hidden rounded-2xl border border-ink-100 bg-white p-2 shadow-soft-lg">
                        <div class="space-y-1">
                            @foreach ($serviceLinks as $service)
                                <a href="{{ $service['href'] }}" class="block rounded-xl px-3.5 py-2.5 transition-colors hover:bg-brand-50 group/item">
                                    <div class="text-sm font-semibold text-ink-800 group-hover/item:text-brand-700">{{ $service['label'] }}</div>
                                    <div class="text-xs text-ink-400">{{ $service['desc'] }}</div>
                                </a>
                            @endforeach
                        </div>
                        <div class="mt-2 border-t border-ink-100 pt-2">
                            <a href="{{ url('/jasa-pembuatan-web-solo') }}" class="flex items-center justify-between rounded-xl px-3.5 py-2 text-xs font-semibold text-brand-700 transition-colors hover:bg-brand-50">
                                <span>Kantor Solo Raya (Jawa Tengah)</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                            <a href="{{ url('/layanan') }}" class="flex items-center justify-between rounded-xl px-3.5 py-2 text-xs font-medium text-ink-500 transition-colors hover:bg-brand-50 hover:text-brand-700">
                                <span>Semua Layanan Digital</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            @foreach ($navLinks as $link)
                @if ($link['label'] !== 'Beranda')
                    <a href="{{ $link['href'] }}" class="rounded-full px-3.5 py-2 text-sm font-semibold text-ink-600 transition-colors hover:bg-brand-50 hover:text-brand-700">
                        {{ $link['label'] }}
                    </a>
                @endif
            @endforeach

            {{-- Dropdown Tools Gratis --}}
            <div class="group relative">
                <button type="button" class="flex items-center gap-1 rounded-full px-3.5 py-2 text-sm font-semibold text-ink-600 transition-colors hover:bg-brand-50 hover:text-brand-700">
                    Tools Gratis
                    <svg class="h-3.5 w-3.5 transition-transform group-hover:rotate-180" viewBox="0 0 20 20" fill="none"><path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
                <div class="invisible absolute left-1/2 top-full w-72 -translate-x-1/2 pt-3 opacity-0 transition-all duration-200 group-hover:visible group-hover:opacity-100">
                    <div class="overflow-hidden rounded-2xl border border-ink-100 bg-white p-2 shadow-soft-lg">
                        @foreach ($toolLinks as $tool)
                            <a href="{{ $tool['href'] }}" class="block rounded-xl px-4 py-2.5 text-sm font-medium text-ink-700 hover:bg-brand-50 hover:text-brand-700">
                                {{ $tool['label'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Dropdown Informasi --}}
            <div class="group relative">
                <button type="button" class="flex items-center gap-1 rounded-full px-3.5 py-2 text-sm font-semibold text-ink-600 transition-colors hover:bg-brand-50 hover:text-brand-700">
                    Informasi
                    <svg class="h-3.5 w-3.5 transition-transform group-hover:rotate-180" viewBox="0 0 20 20" fill="none"><path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
                <div class="invisible absolute left-1/2 top-full w-56 -translate-x-1/2 pt-3 opacity-0 transition-all duration-200 group-hover:visible group-hover:opacity-100">
                    <div class="overflow-hidden rounded-2xl border border-ink-100 bg-white p-2 shadow-soft-lg">
                        @foreach ($infoLinks as $info)
                            <a href="{{ $info['href'] }}" class="block rounded-xl px-4 py-2.5 text-sm font-medium text-ink-700 hover:bg-brand-50 hover:text-brand-700">
                                {{ $info['label'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </nav>

        <div class="hidden items-center gap-3 lg:flex">
            <a href="{{ $waHref }}" target="_blank" rel="noopener" class="btn-primary">
                Konsultasi Gratis
            </a>
        </div>

        <button id="nav-toggle" type="button" aria-label="Buka menu navigasi" aria-expanded="false" class="flex h-10 w-10 items-center justify-center rounded-full text-ink-700 hover:bg-ink-50 lg:hidden">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none"><path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
        </button>
    </div>
</header>

<div id="mobile-menu" class="fixed inset-0 z-40 hidden pt-24 backdrop-blur-xl [&.is-open]:flex" style="flex-direction:column; background-color: rgba(10, 16, 26, 0.95);">
    <nav class="container-app flex flex-1 flex-col gap-1 overflow-y-auto pb-8">
        <a href="{{ url('/') }}" class="rounded-2xl px-4 py-3 text-lg font-semibold text-white transition-colors hover:bg-white/10">
            Beranda
        </a>

        <p class="mt-3 px-4 text-xs font-semibold uppercase tracking-wider text-brand-400">Layanan Nasional & Lokal</p>
        @foreach ($serviceLinks as $service)
            <a href="{{ $service['href'] }}" class="rounded-2xl px-4 py-2 text-base font-medium text-white transition-colors hover:bg-white/10" style="color: #ffffff;">
                {{ $service['label'] }}
            </a>
        @endforeach
        <a href="{{ url('/jasa-pembuatan-web-solo') }}" class="rounded-2xl px-4 py-2 text-sm font-semibold text-brand-400 transition-colors hover:bg-white/10">
            &bull; Wilayah Kantor Solo Raya & Jawa Tengah
        </a>

        <p class="mt-4 px-4 text-xs font-semibold uppercase tracking-wider" style="color: rgba(255, 255, 255, 0.5);">Navigasi</p>
        @foreach ($navLinks as $link)
            @if ($link['label'] !== 'Beranda')
                <a href="{{ $link['href'] }}" class="rounded-2xl px-4 py-2 text-base font-medium text-white transition-colors hover:bg-white/10" style="color: #ffffff;">
                    {{ $link['label'] }}
                </a>
            @endif
        @endforeach

        <p class="mt-4 px-4 text-xs font-semibold uppercase tracking-wider" style="color: rgba(255, 255, 255, 0.5);">Tools Gratis</p>
        @foreach ($toolLinks as $tool)
            <a href="{{ $tool['href'] }}" class="rounded-2xl px-4 py-2 text-base font-medium text-white/90 transition-colors hover:bg-white/10" style="color: rgba(255, 255, 255, 0.9);">
                {{ $tool['label'] }}
            </a>
        @endforeach

        <p class="mt-4 px-4 text-xs font-semibold uppercase tracking-wider" style="color: rgba(255, 255, 255, 0.5);">Informasi</p>
        @foreach ($infoLinks as $info)
            <a href="{{ $info['href'] }}" class="rounded-2xl px-4 py-2 text-base font-medium text-white/90 transition-colors hover:bg-white/10" style="color: rgba(255, 255, 255, 0.9);">
                {{ $info['label'] }}
            </a>
        @endforeach

        <a href="{{ $waHref }}" target="_blank" rel="noopener" class="btn-primary mx-4 mt-6">
            Konsultasi Gratis
        </a>
    </nav>
</div>
