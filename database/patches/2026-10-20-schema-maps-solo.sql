-- Azolatekno: Update LocalBusiness Schema Halaman Jasa Solo (2026-10-20)
-- Menyambungkan Google Maps resmi (hasMap), GeoCoordinates, SameAs, dan OpeningHours

SET NAMES utf8mb4;

UPDATE custom_content 
SET isi = REGEXP_REPLACE(
    isi,
    '<script type="application/ld\\+json">\\s*\\{\\s*"@context":\\s*"https://schema\\.org",\\s*"@type":\\s*"LocalBusiness".*?</script>',
    '<script type="application/ld+json">\r\n{\r\n  "@context": "https://schema.org",\r\n  "@type": "LocalBusiness",\r\n  "@id": "https://azolatekno.com/#organization",\r\n  "name": "Azolatekno - Jasa Pembuatan Website Solo",\r\n  "alternateName": "Azolatekno",\r\n  "image": "https://azolatekno.com/img/content/jasa-pembuatan-web-solo.jpg",\r\n  "url": "https://azolatekno.com/jasa-pembuatan-web-solo",\r\n  "telephone": "+6285129370703",\r\n  "email": "info@azolatekno.com",\r\n  "hasMap": "https://maps.app.goo.gl/PLLuAZZwtphEzbkM8",\r\n  "sameAs": [\r\n    "https://maps.app.goo.gl/PLLuAZZwtphEzbkM8",\r\n    "https://www.instagram.com/azolateknoofficial/",\r\n    "https://www.facebook.com/profile.php?id=61594874112370",\r\n    "https://x.com/Azolateknoofc",\r\n    "https://www.youtube.com/@AzolateknoOfficial",\r\n    "https://www.tiktok.com/@azolatekno.offici"\r\n  ],\r\n  "address": {\r\n    "@type": "PostalAddress",\r\n    "streetAddress": "Dalon, RT 03 RW 04 Sroyo, Kec. Jaten",\r\n    "addressLocality": "Karanganyar",\r\n    "addressRegion": "Jawa Tengah",\r\n    "postalCode": "57731",\r\n    "addressCountry": "ID"\r\n  },\r\n  "geo": {\r\n    "@type": "GeoCoordinates",\r\n    "latitude": -7.5451852,\r\n    "longitude": 110.8748674\r\n  },\r\n  "openingHoursSpecification": [\r\n    {\r\n      "@type": "OpeningHoursSpecification",\r\n      "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"],\r\n      "opens": "08:00",\r\n      "closes": "21:00"\r\n    }\r\n  ],\r\n  "priceRange": "Rp500.000 - Rp6.000.000",\r\n  "areaServed": [\r\n    { "@type": "City", "name": "Solo" },\r\n    { "@type": "AdministrativeArea", "name": "Solo Raya" },\r\n    { "@type": "Country", "name": "Indonesia" }\r\n  ]\r\n}\r\n</script>'
)
WHERE slug_content = 'jasa-pembuatan-web-solo';
