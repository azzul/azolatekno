<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
@foreach ($sitemapData as $data)
    <url>
        @if (!empty($data['url']))
            <loc>{{ url($data['url']) }}</loc>
        @endif
        @if (!empty($data['lastmod']))
            @php
                $lastmod = \Carbon\Carbon::parse($data['lastmod']);
            @endphp
            <lastmod>{{ $lastmod->format(\DateTime::ATOM) }}</lastmod>
        @endif
        @if (!empty($data['changefreq']))
            <changefreq>{{ $data['changefreq'] }}</changefreq>
        @endif
        @if (!empty($data['priority']))
            <priority>{{ number_format($data['priority'], 1) }}</priority>
        @endif
        @if (!empty($data['images']))
            @foreach ($data['images'] as $img)
                <image:image>
                    <image:loc>{{ $img['loc'] }}</image:loc>
                    @if (!empty($img['title']))
                        <image:title>{{ $img['title'] }}</image:title>
                    @endif
                </image:image>
            @endforeach
        @endif
    </url>
@endforeach
</urlset>
