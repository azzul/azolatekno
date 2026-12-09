@php
    // $meta bisa null kalau baris meta_tags belum ada; jangan sampai halaman jadi error 500.
    $meta = $meta ?? new \App\Models\MetaTag();
    $metaTitle = $meta->title ?? 'AzolaTekno: Jasa Pembuatan Website, SEO & AI Profesional';
    $metaDescription = 'Azolatekno membantu bisnis membangun website, SEO, optimasi AI, social media, dan branding yang mendatangkan pelanggan.';
    $ogTitle = $meta->og_title ?? $metaTitle;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="{{ $robots ?? 'index,follow' }}">
    <link rel="canonical" href="{{ config('app.canonical_url') . request()->getPathInfo() }}">
    <link rel="alternate" href="{{ config('app.canonical_url') . request()->getPathInfo() }}" hreflang="id" />
    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $meta->description ?? $metaDescription }}">
    <meta name="keywords" content="{{ $meta->keywords ?? '' }}">
    <meta property="og:title" content="{{ $ogTitle }}">
    <meta property="og:description" content="{{ $meta->og_description ?? $meta->description ?? $metaDescription }}">
    <meta property="og:image" content="{{ asset($meta->og_image ?? 'img/default-og-image.jpg') }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Azolatekno">
    <meta property="og:url" content="{{ config('app.canonical_url') . request()->getPathInfo() }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="{{ config('site.twitter_handle') }}">
    <meta name="twitter:creator" content="{{ config('site.twitter_handle') }}">
    <meta name="twitter:title" content="{{ $ogTitle }}">
    <meta name="twitter:description" content="{{ $meta->og_description ?? $meta->description ?? $metaDescription }}">
    <meta name="twitter:image" content="{{ asset($meta->og_image ?? 'img/default-og-image.jpg') }}">
    <meta name="twitter:url" content="{{ config('app.canonical_url') . request()->getPathInfo() }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="icon" sizes="192x192" href="{{ asset('azolatekno-192x192.png') }}">
    <link rel="icon" sizes="128x128" href="{{ asset('azolatekno-128x128.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('azolatekno-180x180.png') }}">
    <link rel="apple-touch-icon" sizes="152x152" href="{{ asset('azolatekno-152x152.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <meta name="theme-color" content="#0B6B46">
    <link rel="apple-touch-icon" sizes="120x120" href="{{ asset('azolatekno-120x120.png') }}">
    <link rel="alternate" type="text/plain" href="{{ asset('llms.txt') }}" title="LLM Content Guide">
    <meta name="msapplication-TileImage" content="{{ asset('azolatekno-150x150.png') }}">
    <meta name="msapplication-TileColor" content="#129a57">
    <meta name="theme-color" content="#129a57">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap"></noscript>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Organization, WebSite, LocalBusiness: lihat partials/schema-site (dipasang di beranda dan kontak) --}}
    @stack('json-ld')
    @stack('preload')
    <script>
        var BASE_URL = {!! json_encode(url('/')) !!};
    </script>

    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-MBG4JWS');</script>

    @stack('scripts')
</head>
<body class="bg-white pb-16 text-ink-800 sm:pb-0">
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MBG4JWS"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>

@include('partials.site-header')

<main>
    @yield('content')
</main>

@include('partials.site-footer')
@include('partials.mobile-bottom-nav')

<script>
    // Affiliate Referral Tag Auto-Append for WhatsApp Links
    (function() {
        function getReferralCode() {
            var match = document.cookie.match(new RegExp('(^|;\\s*)azolatekno_ref=([^;]+)'));
            if (match) return decodeURIComponent(match[2]);
            var params = new URLSearchParams(window.location.search);
            return params.get('ref') || null;
        }
        var refCode = getReferralCode();
        if (refCode && refCode.trim() !== '') {
            var cleanRef = refCode.trim();
            document.querySelectorAll('a[href*="wa.me"], a[href*="whatsapp.com"]').forEach(function(el) {
                try {
                    var url = new URL(el.href);
                    var currentText = url.searchParams.get('text') || '';
                    var tag = '[Ref: ' + cleanRef + ']';
                    if (!currentText.includes(tag)) {
                        url.searchParams.set('text', currentText ? currentText + ' ' + tag : tag);
                        el.href = url.toString();
                    }
                } catch(e) {}
            });
        }
    })();
</script>

@stack('scripts-bottom')
</body>
</html>

