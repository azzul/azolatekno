{{-- Tautan internal ke halaman jasa per bidang. Anchor memakai kata yang dicari orang. --}}
@php
    $serviceGroups = [
        'Website untuk bisnis Anda' => [
            ['Jasa pembuatan website company profile', '/jasa-pembuatan-website-company-profile'],
            ['Jasa pembuatan website UMKM', '/jasa-pembuatan-website-umkm'],
            ['Jasa pembuatan website toko online', '/jasa-pembuatan-website-toko-online'],
            ['Jasa pembuatan landing page', '/jasa-pembuatan-landing-page'],
            ['Website rental mobil', '/jasa-pembuatan-website-rental-mobil'],
            ['Website restoran dan rumah makan', '/jasa-pembuatan-website-restoran'],
            ['Website klinik dan praktik dokter', '/jasa-pembuatan-website-klinik-dokter'],
            ['Website sekolah dan lembaga pendidikan', '/jasa-pembuatan-website-sekolah'],
            ['Website properti', '/jasa-pembuatan-website-properti'],
        ],
        'SEO, Google, dan AI' => [
            ['Jasa SEO Google dan AI', '/layanan/jasa-seo-google-ai'],
            ['Jasa GEO (Generative Engine Optimization)', '/jasa-geo-generative-engine-optimization'],
            ['Jasa AIO (Artificial Intelligence Optimization)', '/jasa-aio-artificial-intelligence-optimization'],
            ['Jasa SEO specialist dan konsultan SEO', '/jasa-seo-specialist'],
            ['Jasa SEO Solo', '/jasa-seo-google-solo'],
            ['Optimasi Google Maps', '/layanan/optimasi-google-maps'],
            ['Jasa Google Ads', '/jasa-google-ads'],
            ['Layanan integrasi AI', '/layanan/layanan-integrasi-ai'],
            ['Jasa pembuatan chatbot AI', '/jasa-pembuatan-chatbot-ai'],
            ['Konsultan digital marketing', '/konsultan-digital-marketing'],
        ],
        'Aplikasi dan sistem' => [
            ['Jasa pembuatan aplikasi Android', '/jasa-pembuatan-aplikasi-android'],
            ['Aplikasi kasir (POS) custom', '/jasa-pembuatan-aplikasi-kasir-pos'],
            ['Jasa pembuatan sistem informasi', '/jasa-pembuatan-sistem-informasi'],
            ['Jasa maintenance website', '/jasa-maintenance-website'],
        ],
        'Marketplace, sosial media, dan branding' => [
            ['Optimasi toko Shopee', '/jasa-optimasi-shopee'],
            ['Optimasi toko Tokopedia', '/jasa-optimasi-tokopedia'],
            ['Buat toko TikTok Shop', '/jasa-buat-toko-tiktok-shop'],
            ['Kelola affiliate TikTok Shop', '/jasa-affiliate-tiktok-shop'],
            ['Live selling TikTok', '/jasa-live-selling-tiktok'],
            ['Setup Instagram Shopping', '/jasa-instagram-shopping'],
            ['Kelola media sosial bisnis', '/layanan/optimasi-media-sosial'],
            ['Pembuatan logo dan branding', '/jasa-pembuatan-logo-branding'],
            ['Desain UI/UX', '/jasa-desain-ui-ux'],
        ],
    ];
@endphp

<div class="mt-16">
    <h3 class="reveal text-center text-xl sm:text-2xl">Jasa yang Paling Sering Dicari</h3>
    <div class="mt-8 grid gap-x-8 gap-y-8 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($serviceGroups as $group => $links)
            <div class="reveal">
                <p class="text-xs font-semibold uppercase tracking-wider text-brand-700">{{ $group }}</p>
                <ul class="mt-3 space-y-2 text-sm">
                    @foreach ($links as [$label, $path])
                        <li><a href="{{ url($path) }}" class="text-ink-600 hover:text-brand-700 hover:underline">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>
</div>
