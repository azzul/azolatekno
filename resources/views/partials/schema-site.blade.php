@php
    $site = config('site');
    $base = $site['url'];
    $graph = [
        [
            '@type' => ['Organization', 'LocalBusiness'],
            '@id' => $base . '/#organization',
            'name' => $site['name'],
            'legalName' => $site['legal_name'],
            'slogan' => $site['tagline'],
            'description' => $site['description'],
            'url' => $base . '/',
            'logo' => ['@type' => 'ImageObject', 'url' => $base . $site['logo']],
            'image' => $base . $site['image'],
            'foundingDate' => $site['founding_year'],
            'email' => $site['email'],
            'telephone' => $site['telephone'],
            'priceRange' => $site['price_range'],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $site['address']['street'],
                'addressLocality' => $site['address']['locality'],
                'addressRegion' => $site['address']['region'],
                'postalCode' => $site['address']['postal_code'],
                'addressCountry' => $site['address']['country'],
            ],
            'geo' => ['@type' => 'GeoCoordinates', 'latitude' => $site['geo']['lat'], 'longitude' => $site['geo']['lng']],
            'openingHours' => $site['opening_hours'],
            'areaServed' => ['@type' => 'Country', 'name' => 'Indonesia'],
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'telephone' => $site['telephone'],
                'contactType' => 'customer support',
                'areaServed' => 'ID',
                'availableLanguage' => ['id', 'en'],
            ],
            'sameAs' => array_values($site['same_as']),
        ],
        [
            '@type' => 'WebSite',
            '@id' => $base . '/#website',
            'url' => $base . '/',
            'name' => $site['name'],
            'inLanguage' => 'id-ID',
            'publisher' => ['@id' => $base . '/#organization'],
        ],
    ];
@endphp
<script type="application/ld+json">
{!! json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
