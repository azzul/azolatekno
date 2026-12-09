<?php

/*
| Data identitas bisnis, satu sumber untuk structured data (Organization, WebSite,
| LocalBusiness, Service). Ubah di sini, jangan di tiap view. Pastikan nama, alamat,
| telepon, dan jam buka sama persis dengan Google Business Profile.
*/
/*
| Akun resmi. Satu sumber untuk ikon di footer, sameAs di structured data, twitter:site,
| dan llms.txt. Untuk menambah akun baru, tambah satu baris di sini lalu tambahkan ikonnya
| di resources/views/components/social-icon.blade.php.
*/
$social = [
    ['key' => 'instagram', 'label' => 'Instagram', 'handle' => '@azolateknoofficial', 'url' => 'https://www.instagram.com/azolateknoofficial/'],
    ['key' => 'facebook', 'label' => 'Facebook', 'handle' => 'Azolatekno', 'url' => 'https://www.facebook.com/profile.php?id=61594874112370'],
    ['key' => 'x', 'label' => 'X (Twitter)', 'handle' => '@Azolateknoofc', 'url' => 'https://x.com/Azolateknoofc'],
    ['key' => 'youtube', 'label' => 'YouTube', 'handle' => '@AzolateknoOfficial', 'url' => 'https://www.youtube.com/@AzolateknoOfficial'],
    ['key' => 'tiktok', 'label' => 'TikTok', 'handle' => '@azolatekno.offici', 'url' => 'https://www.tiktok.com/@azolatekno.offici'],
];

// Profil lain yang menegaskan entitas yang sama (selain akun sosial)
$profiles = [
    'https://maps.app.goo.gl/PLLuAZZwtphEzbkM8',
];

return [
    'name' => 'Azolatekno',
    'legal_name' => 'Azolatekno',
    'tagline' => 'Kami mengatasi Solusi bukan hanya membuat aplikasi dan website',
    'description' => 'Azolatekno adalah agency jasa digital di Karanganyar, Solo Raya, untuk pembuatan website, SEO, optimasi AI, social media, branding, dan e-commerce.',
    'founding_year' => '2018',
    'url' => rtrim(env('CANONICAL_URL', 'https://azolatekno.com'), '/'),
    'logo' => '/img/logo-azolatekno.png',
    'image' => '/img/share.jpg',
    'email' => 'info@azolatekno.com',
    'telephone' => '+6285129370703',
    'price_range' => 'Rp500.000 - Rp25.000.000',
    'opening_hours' => ['Mo-Sa 08:00-21:00'],
    'address' => [
        'street' => 'Dalon, RT 03 RW 04 Sroyo, Kec. Jaten',
        'locality' => 'Karanganyar',
        'region' => 'Jawa Tengah',
        'postal_code' => '57731',
        'country' => 'ID',
    ],
    'geo' => ['lat' => -7.5451852, 'lng' => 110.8748674],

    // Akun resmi (lihat variabel $social di atas)
    'social' => $social,

    // Handle X untuk meta twitter:site
    'twitter_handle' => '@Azolateknoofc',

    'profiles' => $profiles,

    // Semua URL untuk sameAs: akun sosial lalu profil lain, tanpa duplikat
    'same_as' => array_values(array_unique(array_merge(array_column($social, 'url'), $profiles))),
];
