<?php

/*
| Satu-satunya tempat daftar redirect 301 permanen (dari path lama ke path baru).
| Dipakai oleh routes/redirects.php, dan slug halaman satu segmen di sini otomatis
| dikeluarkan dari sitemap, llms.txt, dan daftar Informasi Penting (lihat redirected_slugs()).
|
| Aturan: jangan hapus entri setelah deploy. URL lama yang sudah terindeks harus
| tetap 301, bukan 404 (lihat CLAUDE.md bagian Preservasi Route).
*/
return [
    'map' => [
        // Konsolidasi halaman kota di luar area layanan (Solo Raya) atau generik
        '/jasa-pembuatan-website-jogja' => '/layanan/jasa-pembuatan-website',
        '/jasa-pembuatan-website-kediri' => '/layanan/jasa-pembuatan-website',
        '/jasa-pembuatan-website-terdekat' => '/layanan/jasa-pembuatan-website',

        // Konsolidasi keyword cannibalization (2026-10-06): isi dipindah ke halaman tujuan.
        // /jasa-seo-specialist TIDAK digabung: kueri "jasa seo specialist" dan "seo specialist" sudah di posisi 5 sampai 6
        // (Search Console 2026-10-14), jadi halamannya dipertahankan. /layanan/layanan-integrasi-ai diaktifkan lagi
        // karena ada permintaan nyata untuk jasa integrasi AI.
        '/jasa-kelola-media-sosial-umkm' => '/layanan/optimasi-media-sosial',
        '/jasa-pembuatan-google-maps' => '/layanan/optimasi-google-maps',
        '/jasa-tingkatkan-penjualan-tiktok-shop' => '/layanan/optimasi-social-commerce',
        '/harga-jasa-pembuatan-website' => '/pricelist',

        // Konsolidasi halaman kota Solo Raya ke pilar utama (2026-10-20) untuk memusatkan otoritas & hilangkan doorway pages
        '/jasa-pembuatan-website-karanganyar' => '/jasa-pembuatan-web-solo',
        '/jasa-pembuatan-website-sukoharjo' => '/jasa-pembuatan-web-solo',
        '/jasa-pembuatan-website-wonogiri' => '/jasa-pembuatan-web-solo',
        '/jasa-pembuatan-website-sragen' => '/jasa-pembuatan-web-solo',
        '/jasa-pembuatan-website-boyolali' => '/jasa-pembuatan-web-solo',
        '/jasa-pembuatan-website-klaten' => '/jasa-pembuatan-web-solo',
    ],
];

