<?php

// Registry studi kasus klien Azolatekno. Setiap entri otomatis punya halaman sendiri
// di /klien-kami/{slug} lewat CaseStudyController — tanpa perlu bikin route/controller baru.
// Field 'related_products' merujuk ke slug_produk asli di tabel produk (lihat layanan/{slug}).

return [

    // ================= TIKTOKSHOP & SHOPEE (TERPAL) =================
    [
        'slug' => 'terpal-heppi-tiktokshop-shopee',
        'name' => 'Terpal Heppi',
        'sector' => 'Terpal & Perlengkapan Outdoor',
        'city' => null,
        'website' => null,
        'logo' => null,
        'services' => ['Pembuatan & Kelola Toko TikTokShop', 'Pembuatan & Kelola Toko Shopee'],
        'related_products' => [
            ['slug' => 'optimasi-social-commerce', 'label' => 'Optimasi Social Commerce'],
            ['slug' => 'optimasi-toko-online', 'label' => 'Optimasi E-commerce'],
        ],
        'meta' => [
            'title' => 'Studi Kasus Terpal Heppi: Toko TikTokShop & Shopee | AzolaTekno',
            'description' => 'Bagaimana Azolatekno membangun dan mengelola toko TikTokShop & Shopee Terpal Heppi hingga GMV awal tembus Rp8 juta tanpa iklan berbayar.',
            'keywords' => 'studi kasus tiktokshop, jasa kelola tiktokshop, jasa optimasi shopee, terpal heppi, azolatekno',
            'og_title' => 'Studi Kasus Terpal Heppi: Toko TikTokShop & Shopee | AzolaTekno',
            'og_image' => 'img/share-azolatekno.jpg',
            'og_description' => 'Proses Azolatekno membangun toko TikTokShop dan Shopee Terpal Heppi dari nol hingga menghasilkan transaksi organik.',
        ],
        'hero_subtitle' => 'Membangun dan mengelola toko TikTokShop & Shopee Terpal Heppi dari nol hingga menghasilkan transaksi tanpa mengandalkan iklan berbayar.',
        'challenge' => [
            'Terpal Heppi memproduksi dan menjual terpal serta perlengkapan outdoor, namun sebelumnya belum memiliki kanal penjualan di TikTokShop maupun Shopee secara resmi dan terkelola dengan baik.',
            'Tanpa etalase digital yang rapi, foto produk yang optimal, dan strategi konten yang konsisten, potensi penjualan online dari kedua platform tersebut belum tergarap maksimal.',
        ],
        'solution_intro' => 'Tim Azolatekno menangani pembuatan sekaligus pengelolaan harian toko TikTokShop dan Shopee Terpal Heppi, meliputi:',
        'solution_points' => [
            'Setup toko TikTokShop & Shopee dari awal: profil toko, kategori produk, dan kebijakan pengiriman',
            'Optimasi listing produk: judul, deskripsi, dan foto agar sesuai algoritma pencarian di kedua platform',
            'Riset dan penyesuaian harga agar kompetitif di kategori terpal & perlengkapan outdoor',
            'Pengelolaan rutin toko: update stok, respon chat calon pembeli, dan pemantauan performa listing',
        ],
        'results' => [
            'GMV (Gross Merchandise Value) toko sudah tembus sekitar Rp8 juta di masa-masa awal berjalan, murni dari trafik organik tanpa mengandalkan iklan berbayar',
            'Toko TikTokShop dan Shopee Terpal Heppi kini berjalan dengan etalase produk yang rapi dan konsisten',
        ],
        'faqs' => [
            ['q' => 'Apakah Azolatekno hanya membuat toko atau juga mengelolanya?', 'a' => 'Untuk Terpal Heppi, Azolatekno menangani keduanya: pembuatan toko dari awal sekaligus pengelolaan harian seperti update produk dan respon calon pembeli.'],
            ['q' => 'Apakah hasil transaksi Terpal Heppi berasal dari iklan berbayar?', 'a' => 'Tidak. GMV awal sekitar Rp8 juta yang dicapai murni berasal dari optimasi toko dan trafik organik platform, tanpa mengandalkan iklan berbayar.'],
            ['q' => 'Berapa lama proses setup toko TikTokShop dan Shopee?', 'a' => 'Proses setup awal toko umumnya bisa selesai dalam hitungan hari, tergantung kelengkapan data produk yang disiapkan klien, kemudian dilanjutkan dengan pengelolaan rutin.'],
        ],
    ],

    [
        'slug' => 'aussy-terpal-tiktokshop-shopee',
        'name' => 'Aussy Terpal',
        'sector' => 'Terpal & Perlengkapan Outdoor',
        'city' => null,
        'website' => null,
        'logo' => null,
        'services' => ['Pembuatan & Kelola Toko TikTokShop', 'Pembuatan & Kelola Toko Shopee'],
        'related_products' => [
            ['slug' => 'optimasi-social-commerce', 'label' => 'Optimasi Social Commerce'],
            ['slug' => 'optimasi-toko-online', 'label' => 'Optimasi E-commerce'],
        ],
        'meta' => [
            'title' => 'Studi Kasus Aussy Terpal: Toko TikTokShop & Shopee | AzolaTekno',
            'description' => 'Proses Azolatekno membangun dan mengelola toko TikTokShop & Shopee Aussy Terpal hingga menghasilkan penjualan organik tanpa iklan.',
            'keywords' => 'studi kasus tiktokshop, jasa kelola shopee, aussy terpal, jasa social commerce, azolatekno',
            'og_title' => 'Studi Kasus Aussy Terpal: Toko TikTokShop & Shopee | AzolaTekno',
            'og_image' => 'img/share-azolatekno.jpg',
            'og_description' => 'Pengelolaan toko TikTokShop dan Shopee Aussy Terpal oleh tim Azolatekno.',
        ],
        'hero_subtitle' => 'Menata ulang etalase TikTokShop & Shopee Aussy Terpal agar lebih kompetitif dan mudah ditemukan calon pembeli.',
        'challenge' => [
            'Sebagai salah satu pemain di kategori terpal, Aussy Terpal bersaing dengan banyak toko lain di TikTokShop dan Shopee yang menjual produk serupa dengan harga bervariasi.',
            'Tantangan utamanya adalah membuat listing produk cukup menonjol di tengah persaingan, tanpa harus langsung mengandalkan anggaran iklan yang besar.',
        ],
        'solution_intro' => 'Azolatekno membangun dan mengelola toko Aussy Terpal di kedua platform dengan pendekatan berikut:',
        'solution_points' => [
            'Pembuatan toko TikTokShop dan Shopee dengan branding yang konsisten di kedua platform',
            'Penyusunan ulang judul dan deskripsi produk agar lebih relevan dengan kata kunci pencarian pembeli',
            'Pengaturan variasi produk (ukuran, jenis terpal) agar lebih mudah dipilih pembeli',
            'Monitoring dan pengelolaan toko secara berkala untuk menjaga responsivitas terhadap calon pembeli',
        ],
        'results' => [
            'Toko berhasil menghasilkan transaksi organik dengan GMV awal di kisaran Rp8 juta tanpa mengandalkan iklan berbayar',
            'Etalase produk Aussy Terpal kini lebih rapi dan konsisten di TikTokShop maupun Shopee',
        ],
        'faqs' => [
            ['q' => 'Kenapa Aussy Terpal memilih mengelola dua platform sekaligus (TikTokShop dan Shopee)?', 'a' => 'Mengelola dua platform sekaligus memperluas jangkauan pembeli, karena karakter pengguna TikTokShop dan Shopee tidak sepenuhnya sama.'],
            ['q' => 'Apakah pengelolaan toko dilakukan secara rutin oleh Azolatekno?', 'a' => 'Ya, Azolatekno melakukan pengelolaan rutin seperti update produk dan pemantauan performa toko, bukan hanya sebatas setup di awal.'],
            ['q' => 'Apakah strategi ini cocok untuk UMKM lain di kategori serupa?', 'a' => 'Sangat cocok. Pendekatan optimasi listing dan pengelolaan toko yang konsisten ini bisa diterapkan untuk berbagai UMKM yang berjualan di TikTokShop maupun Shopee.'],
        ],
    ],

    [
        'slug' => 'sedulur-terpal-tiktokshop',
        'name' => 'Sedulur Terpal',
        'sector' => 'Terpal & Perlengkapan Outdoor',
        'city' => null,
        'website' => null,
        'logo' => null,
        'services' => ['Pembuatan & Kelola Toko TikTokShop'],
        'related_products' => [
            ['slug' => 'optimasi-social-commerce', 'label' => 'Optimasi Social Commerce'],
        ],
        'meta' => [
            'title' => 'Studi Kasus Sedulur Terpal: Toko TikTokShop | AzolaTekno',
            'description' => 'Proses Azolatekno membangun dan mengelola toko TikTokShop Sedulur Terpal dari nol hingga siap bersaing di kategori terpal.',
            'keywords' => 'studi kasus tiktokshop, jasa buat toko tiktokshop, sedulur terpal, azolatekno',
            'og_title' => 'Studi Kasus Sedulur Terpal: Toko TikTokShop | AzolaTekno',
            'og_image' => 'img/share-azolatekno.jpg',
            'og_description' => 'Pembuatan dan pengelolaan toko TikTokShop Sedulur Terpal oleh tim Azolatekno.',
        ],
        'hero_subtitle' => 'Membangun toko TikTokShop Sedulur Terpal dari nol dengan fokus pada kelengkapan etalase dan kesiapan operasional.',
        'challenge' => [
            'Sedulur Terpal ingin memiliki kanal penjualan resmi di TikTokShop, namun belum memiliki pengalaman mengatur toko, kategori produk, maupun alur operasional pesanan di platform tersebut.',
        ],
        'solution_intro' => 'Azolatekno membantu Sedulur Terpal mulai dari nol dengan langkah berikut:',
        'solution_points' => [
            'Pembuatan akun dan setup toko TikTokShop, termasuk pengaturan kategori dan kebijakan pengiriman',
            'Penyusunan listing produk terpal dengan judul dan deskripsi yang jelas',
            'Pengaturan foto produk agar tampil rapi di etalase toko',
            'Pendampingan pengelolaan toko di masa-masa awal operasional',
        ],
        'results' => [
            'Toko TikTokShop Sedulur Terpal berhasil beroperasi dan mulai menghasilkan transaksi organik tanpa mengandalkan iklan berbayar',
            'Alur operasional toko (dari listing hingga respon pesanan) kini lebih tertata',
        ],
        'faqs' => [
            ['q' => 'Apakah Azolatekno membantu dari nol untuk toko yang belum pernah ada di TikTokShop?', 'a' => 'Ya, untuk Sedulur Terpal, Azolatekno menangani seluruh proses dari pembuatan toko hingga pengelolaan awal, cocok untuk UMKM yang baru pertama kali berjualan di TikTokShop.'],
            ['q' => 'Apa saja yang perlu disiapkan pemilik usaha sebelum toko dibuat?', 'a' => 'Umumnya cukup data produk (foto, deskripsi, harga) dan dokumen usaha yang dibutuhkan platform untuk verifikasi toko.'],
            ['q' => 'Apakah layanan ini bisa dikombinasikan dengan Shopee di kemudian hari?', 'a' => 'Bisa. Banyak klien Azolatekno memulai dari satu platform seperti TikTokShop, kemudian memperluas ke Shopee setelah toko pertama berjalan stabil.'],
        ],
    ],

    // ================= KONSTRUKSI & EKSPEDISI ALAT BERAT =================
    [
        'slug' => 'jensina-group-website-seo-sosmed',
        'name' => 'Jensina Group',
        'sector' => 'Konstruksi & Ekspedisi Alat Berat',
        'city' => null,
        'website' => 'https://jensina.id',
        'logo' => null,
        'services' => ['Pembuatan Website', 'SEO', 'Hosting & Domain', 'Kelola Media Sosial'],
        'related_products' => [
            ['slug' => 'paket-web-hosting-seo', 'label' => 'Paket Web + Hosting + SEO'],
            ['slug' => 'optimasi-media-sosial', 'label' => 'Social Media Optimization'],
        ],
        'meta' => [
            'title' => 'Studi Kasus Jensina Group: Website & SEO Alat Berat | AzolaTekno',
            'description' => 'Bagaimana Azolatekno membangun website, SEO, hosting, dan kelola media sosial Jensina Group hingga masuk halaman satu Google tanpa iklan.',
            'keywords' => 'jasa website konstruksi, jasa seo alat berat, jensina group, azolatekno',
            'og_title' => 'Studi Kasus Jensina Group: Website & SEO Alat Berat | AzolaTekno',
            'og_image' => 'img/share-azolatekno.jpg',
            'og_description' => 'Pembuatan website, SEO, hosting, domain, dan pengelolaan media sosial untuk Jensina Group.',
        ],
        'hero_subtitle' => 'Membangun kehadiran digital menyeluruh untuk Jensina Group, dari website, SEO, hingga media sosial, di niche konstruksi dan ekspedisi alat berat.',
        'challenge' => [
            'Jensina Group bergerak di bidang konstruksi dan ekspedisi alat berat, sebuah niche B2B yang sangat kompetitif di kata kunci Google namun minim contoh website yang benar-benar dioptimasi untuk pencarian.',
            'Sebelumnya, Jensina Group belum memiliki satu kanal digital resmi yang bisa menjadi pusat informasi sekaligus alat kepercayaan bagi calon klien korporat maupun proyek.',
        ],
        'solution_intro' => 'Azolatekno menangani kebutuhan digital Jensina Group secara menyeluruh (jensina.id), meliputi:',
        'solution_points' => [
            'Pembuatan website company profile dengan struktur informasi layanan konstruksi & ekspedisi alat berat yang jelas',
            'Pengaturan hosting dan domain jensina.id agar performa website stabil dan cepat diakses',
            'Optimasi SEO on-page dan struktur konten agar relevan dengan kata kunci pencarian di niche alat berat',
            'Pengelolaan media sosial untuk mendukung kredibilitas dan jangkauan brand Jensina Group',
        ],
        'results' => [
            'Website jensina.id berhasil masuk ke halaman pertama Google secara organik untuk kata kunci bisnisnya, tanpa mengandalkan iklan berbayar',
            'Kehadiran digital Jensina Group kini lebih konsisten antara website dan media sosial',
        ],
        'faqs' => [
            ['q' => 'Kenapa niche konstruksi dan alat berat butuh strategi SEO khusus?', 'a' => 'Niche ini umumnya B2B dengan volume pencarian lebih spesifik dan persaingan konten yang minim, sehingga strategi kata kunci dan struktur kontennya perlu disesuaikan agar benar-benar menjangkau calon klien proyek, bukan sekadar pencari informasi umum.'],
            ['q' => 'Apakah hasil ranking Jensina Group didapat dari iklan?', 'a' => 'Tidak. Posisi di halaman pertama Google dicapai secara organik melalui optimasi SEO, bukan dari iklan berbayar.'],
            ['q' => 'Apa saja yang dikelola Azolatekno di media sosial Jensina Group?', 'a' => 'Azolatekno membantu menjaga konsistensi konten dan branding di media sosial agar selaras dengan pesan dan kredibilitas yang dibangun di website.'],
        ],
    ],

    [
        'slug' => 'ud-berkah-jaya-website-seo-sosmed',
        'name' => 'UD Berkah Jaya',
        'sector' => 'Konstruksi, Ekspedisi Alat Berat & Pengepul Barang Bekas',
        'city' => null,
        'website' => 'https://berkahjaya.id',
        'logo' => null,
        'services' => ['Pembuatan Website', 'SEO', 'Hosting & Domain', 'Kelola Media Sosial'],
        'related_products' => [
            ['slug' => 'paket-web-hosting-seo', 'label' => 'Paket Web + Hosting + SEO'],
            ['slug' => 'optimasi-media-sosial', 'label' => 'Social Media Optimization'],
        ],
        'meta' => [
            'title' => 'Studi Kasus UD Berkah Jaya: Website & SEO Dua Niche | AzolaTekno',
            'description' => 'Azolatekno membangun website, SEO, hosting, dan media sosial UD Berkah Jaya untuk niche alat berat sekaligus pengepul barang bekas & besi tua.',
            'keywords' => 'jasa website pengepul barang bekas, jasa seo besi tua, ud berkah jaya, azolatekno',
            'og_title' => 'Studi Kasus UD Berkah Jaya: Website & SEO Dua Niche | AzolaTekno',
            'og_image' => 'img/share-azolatekno.jpg',
            'og_description' => 'Website, SEO, hosting, domain, dan pengelolaan media sosial UD Berkah Jaya untuk dua lini bisnis sekaligus.',
        ],
        'hero_subtitle' => 'Membangun satu kehadiran digital yang mewakili dua lini bisnis UD Berkah Jaya: alat berat dan pengepul barang bekas/besi tua.',
        'challenge' => [
            'UD Berkah Jaya menjalankan dua lini bisnis sekaligus: ekspedisi/konstruksi alat berat, serta pengepulan barang bekas, besi tua, dan pemborongan alat pabrik.',
            'Tantangannya adalah menyusun satu website dan strategi SEO yang bisa menjangkau dua audiens dengan kebutuhan pencarian yang cukup berbeda, tanpa membuat pesan bisnis menjadi tidak jelas.',
        ],
        'solution_intro' => 'Azolatekno merancang strategi digital UD Berkah Jaya (berkahjaya.id) dengan pendekatan berikut:',
        'solution_points' => [
            'Struktur website yang memisahkan dengan jelas informasi layanan alat berat dan layanan pengepulan barang bekas/besi tua',
            'Riset dan pemetaan kata kunci terpisah untuk masing-masing lini bisnis agar tidak saling bersaing di hasil pencarian yang sama',
            'Pengaturan hosting dan domain berkahjaya.id untuk performa website yang stabil',
            'Pengelolaan media sosial untuk memperkuat kepercayaan di kedua segmen pasar',
        ],
        'results' => [
            'Website berkahjaya.id berhasil menembus halaman pertama Google secara organik untuk kata kunci bisnisnya, tanpa mengandalkan iklan berbayar',
            'Kedua lini bisnis kini memiliki representasi digital yang jelas dalam satu website terstruktur',
        ],
        'faqs' => [
            ['q' => 'Apakah satu website bisa efektif untuk dua lini bisnis berbeda?', 'a' => 'Bisa, selama strukturnya dirancang dengan jelas dan strategi kata kuncinya dipisah per lini bisnis, seperti yang diterapkan pada website UD Berkah Jaya.'],
            ['q' => 'Kenapa penting memisahkan strategi SEO untuk niche alat berat dan barang bekas?', 'a' => 'Kedua niche memiliki audiens dan kata kunci pencarian yang berbeda, sehingga jika digabung tanpa struktur yang jelas berisiko membingungkan pengunjung maupun mesin pencari.'],
            ['q' => 'Apakah hasil ranking organik ini bisa bertahan lama?', 'a' => 'Ranking organik yang dibangun dengan fondasi SEO teknis dan konten yang tepat cenderung lebih stabil jangka panjang dibanding hasil yang hanya bergantung pada iklan.'],
        ],
    ],

    [
        'slug' => 'ud-kusuma-abadi-website-seo-ads',
        'name' => 'UD Kusuma Abadi',
        'sector' => 'Konstruksi, Ekspedisi Alat Berat & Pengepul Barang Bekas',
        'city' => null,
        'website' => 'https://kusumaabadi.id',
        'logo' => 'img/client/kusuma-width.webp',
        'services' => ['Pembuatan Website', 'SEO', 'Hosting & Domain', 'Kelola Media Sosial', 'SEO Google & AI Aktif', 'Google Ads'],
        'related_products' => [
            ['slug' => 'paket-web-hosting-seo', 'label' => 'Paket Web + Hosting + SEO'],
            ['slug' => 'jasa-seo-google-ai', 'label' => 'Jasa SEO Google dan AI'],
            ['slug' => 'optimasi-media-sosial', 'label' => 'Social Media Optimization'],
        ],
        'meta' => [
            'title' => 'Studi Kasus UD Kusuma Abadi: Website, SEO & Google Ads | AzolaTekno',
            'description' => 'UD Kusuma Abadi dibantu Azolatekno membangun website, SEO aktif, media sosial, hingga Google Ads untuk niche alat berat dan barang bekas.',
            'keywords' => 'jasa seo barang bekas, jasa google ads, ud kusuma abadi, azolatekno',
            'og_title' => 'Studi Kasus UD Kusuma Abadi: Website, SEO & Google Ads | AzolaTekno',
            'og_image' => 'img/share-azolatekno.jpg',
            'og_description' => 'Website, SEO Google & AI aktif, media sosial, dan Google Ads untuk UD Kusuma Abadi.',
        ],
        'hero_subtitle' => 'Kombinasi SEO organik yang aktif dan Google Ads untuk mempercepat akuisisi calon klien UD Kusuma Abadi.',
        'challenge' => [
            'UD Kusuma Abadi bergerak di niche alat berat sekaligus pengepulan barang bekas dan besi tua, dua segmen yang membutuhkan kepercayaan tinggi dari calon klien sebelum melakukan transaksi bernilai besar.',
            'Selain butuh fondasi SEO jangka panjang, UD Kusuma Abadi juga ingin akuisisi calon klien yang lebih cepat melalui iklan, tanpa mengabaikan pertumbuhan organik.',
        ],
        'solution_intro' => 'Azolatekno menjalankan strategi digital menyeluruh untuk UD Kusuma Abadi (kusumaabadi.id):',
        'solution_points' => [
            'Pembuatan website dengan struktur informasi yang mencakup dua lini bisnis sekaligus',
            'Pengelolaan hosting, domain, dan SEO Google & AI secara aktif dan berkelanjutan',
            'Pengelolaan media sosial untuk memperkuat kepercayaan brand di kedua segmen pasar',
            'Setting dan pengelolaan kampanye Google Ads sebagai kanal akuisisi tambahan di luar hasil organik',
        ],
        'results' => [
            'Melalui layanan SEO Google & AI yang aktif, performa organik kusumaabadi.id berhasil menembus halaman pertama Google untuk kata kunci bisnisnya tanpa mengandalkan iklan berbayar',
            'Kampanye Google Ads berjalan sebagai kanal tambahan untuk akuisisi calon klien secara lebih cepat, melengkapi hasil organik yang sudah dibangun',
        ],
        'faqs' => [
            ['q' => 'Kenapa UD Kusuma Abadi memakai SEO dan Google Ads sekaligus?', 'a' => 'Keduanya saling melengkapi: SEO membangun fondasi trafik organik jangka panjang, sementara Google Ads memberi akuisisi calon klien yang lebih cepat sambil menunggu hasil SEO makin matang.'],
            ['q' => 'Apakah hasil di halaman pertama Google berasal dari Google Ads?', 'a' => 'Tidak, posisi tersebut dicapai secara organik lewat layanan SEO Google & AI yang dikelola aktif, terpisah dari kampanye Google Ads yang berjalan sebagai kanal tambahan.'],
            ['q' => 'Apa yang dimaksud SEO Google & AI Aktif?', 'a' => 'Artinya optimasi SEO dilakukan secara berkelanjutan dan dipantau rutin, termasuk penyesuaian terhadap perkembangan algoritma Google dan tren pencarian berbasis AI seperti Google AI Overview.'],
        ],
    ],

    // ================= KONVEKSI SERAGAM SEKOLAH =================
    [
        'slug' => 'pusat-seragam-sekolah-website-seo',
        'name' => 'Pusat Seragam Sekolah',
        'sector' => 'Konveksi Seragam Sekolah',
        'city' => null,
        'website' => 'https://pusatseragamsekolah.com',
        'logo' => 'img/client/seragam-width.webp',
        'services' => ['Pembuatan Website', 'SEO', 'Hosting & Domain'],
        'related_products' => [
            ['slug' => 'paket-web-hosting-seo', 'label' => 'Paket Web + Hosting + SEO'],
        ],
        'meta' => [
            'title' => 'Studi Kasus Pusat Seragam Sekolah: Website & SEO | AzolaTekno',
            'description' => 'Azolatekno membangun website, SEO, hosting, dan domain Pusat Seragam Sekolah hingga menembus halaman satu Google secara organik.',
            'keywords' => 'jasa website konveksi, jasa seo seragam sekolah, pusat seragam sekolah, azolatekno',
            'og_title' => 'Studi Kasus Pusat Seragam Sekolah: Website & SEO | AzolaTekno',
            'og_image' => 'img/share-azolatekno.jpg',
            'og_description' => 'Pembuatan website, SEO, hosting, dan domain untuk usaha konveksi seragam sekolah, Pusat Seragam Sekolah.',
        ],
        'hero_subtitle' => 'Membangun etalase digital untuk Pusat Seragam Sekolah agar mudah ditemukan calon pelanggan musiman menjelang tahun ajaran baru.',
        'challenge' => [
            'Bisnis konveksi seragam sekolah memiliki pola pencarian yang musiman, terutama menjelang tahun ajaran baru, sehingga kehadiran di hasil pencarian Google pada momen tersebut sangat menentukan.',
            'Pusat Seragam Sekolah membutuhkan website katalog yang informatif sekaligus fondasi SEO yang solid agar tidak kalah bersaing dengan konveksi lain yang sudah lebih dulu online.',
        ],
        'solution_intro' => 'Azolatekno membangun kehadiran digital Pusat Seragam Sekolah (pusatseragamsekolah.com) meliputi:',
        'solution_points' => [
            'Pembuatan website katalog produk seragam sekolah yang informatif dan mudah dinavigasi',
            'Pengaturan hosting dan domain pusatseragamsekolah.com',
            'Optimasi SEO on-page dengan struktur konten yang relevan untuk kata kunci pencarian seragam sekolah',
            'Penyusunan konten yang mengantisipasi pola pencarian musiman menjelang tahun ajaran baru',
        ],
        'results' => [
            'Website pusatseragamsekolah.com berhasil masuk halaman pertama Google secara organik untuk kata kunci bisnisnya, tanpa mengandalkan iklan berbayar',
        ],
        'faqs' => [
            ['q' => 'Kenapa SEO penting untuk bisnis musiman seperti konveksi seragam sekolah?', 'a' => 'Karena volume pencarian melonjak pada periode tertentu (menjelang tahun ajaran baru), fondasi SEO yang sudah matang sebelum musim ramai membantu website lebih siap menangkap lonjakan pencarian tersebut.'],
            ['q' => 'Apakah website ini hanya berupa katalog atau bisa transaksi online?', 'a' => 'Website dirancang sebagai katalog informatif untuk menampilkan produk dan mempermudah calon pelanggan menghubungi Pusat Seragam Sekolah untuk pemesanan.'],
            ['q' => 'Apakah hasil ranking ini didapat dari iklan berbayar?', 'a' => 'Tidak, posisi di halaman pertama Google dicapai secara organik melalui optimasi SEO on-page dan struktur konten.'],
        ],
    ],

    // ================= TEKSTIL & PRODUSEN PLASTIK =================
    [
        'slug' => 'altratex-group-seo-website-sosmed',
        'name' => 'Altratex Group',
        'sector' => 'Tekstil & Produsen Plastik',
        'city' => null,
        'website' => 'https://altratex.com',
        'logo' => 'img/client/altra-width.webp',
        'services' => ['Pembuatan Website', 'SEO', 'Hosting & Domain', 'Kelola Media Sosial', 'SEO Google & AI Aktif'],
        'related_products' => [
            ['slug' => 'paket-web-hosting-seo', 'label' => 'Paket Web + Hosting + SEO'],
            ['slug' => 'jasa-seo-google-ai', 'label' => 'Jasa SEO Google dan AI'],
            ['slug' => 'optimasi-media-sosial', 'label' => 'Social Media Optimization'],
        ],
        'meta' => [
            'title' => 'Studi Kasus Altratex Group: Website & SEO Aktif Tekstil | AzolaTekno',
            'description' => 'Azolatekno mengelola website, SEO Google & AI aktif, hosting, domain, dan media sosial Altratex Group, grup industri tekstil terintegrasi.',
            'keywords' => 'jasa website industri tekstil, jasa seo produsen plastik, altratex group, azolatekno',
            'og_title' => 'Studi Kasus Altratex Group: Website & SEO Aktif Tekstil | AzolaTekno',
            'og_image' => 'img/share-azolatekno.jpg',
            'og_description' => 'Website company profile, SEO aktif, hosting, domain, dan media sosial untuk Altratex Group.',
        ],
        'hero_subtitle' => 'Mengelola kehadiran digital grup industri tekstil terintegrasi Altratex Group secara berkelanjutan, dari website hingga SEO aktif.',
        'challenge' => [
            'Sebagai grup industri tekstil terintegrasi dengan lini produk yang mencakup tekstil dan plastik, Altratex Group membutuhkan website company profile yang mampu merepresentasikan skala bisnisnya secara profesional.',
            'Di sisi lain, persaingan pencarian di industri manufaktur B2B menuntut strategi SEO yang dikelola aktif, bukan sekadar dipasang lalu dibiarkan.',
        ],
        'solution_intro' => 'Azolatekno menangani kebutuhan digital Altratex Group (altratex.com) secara berkelanjutan:',
        'solution_points' => [
            'Pembuatan website company profile yang merepresentasikan skala dan lini bisnis grup secara profesional',
            'Pengaturan hosting dan domain altratex.com untuk performa website yang stabil',
            'Pengelolaan SEO Google & AI secara aktif dan berkelanjutan, bukan optimasi satu kali',
            'Pengelolaan media sosial untuk memperkuat citra profesional grup di ranah B2B',
        ],
        'results' => [
            'Melalui SEO Google & AI yang dikelola aktif, altratex.com berhasil menembus halaman pertama Google secara organik untuk kata kunci bisnisnya, tanpa mengandalkan iklan berbayar',
            'Kehadiran digital Altratex Group kini lebih konsisten antara website company profile dan media sosial',
        ],
        'faqs' => [
            ['q' => 'Apa bedanya SEO aktif dengan SEO yang hanya dipasang sekali?', 'a' => 'SEO aktif berarti dipantau dan disesuaikan secara berkala terhadap perubahan algoritma dan tren pencarian, sehingga hasil ranking cenderung lebih tahan lama dibanding optimasi satu kali yang dibiarkan begitu saja.'],
            ['q' => 'Kenapa perusahaan manufaktur B2B seperti Altratex Group tetap butuh SEO?', 'a' => 'Calon mitra bisnis dan klien korporat tetap melakukan riset online sebelum menghubungi vendor, sehingga kehadiran yang kredibel di hasil pencarian membantu membangun kepercayaan sejak tahap awal.'],
            ['q' => 'Apakah media sosial dikelola terpisah dari website?', 'a' => 'Media sosial dikelola selaras dengan pesan dan branding di website, sehingga calon klien mendapat kesan yang konsisten di setiap kanal digital Altratex Group.'],
        ],
    ],

    [
        'slug' => 'fortuna-grand-sejahtera-website-seo-sosmed',
        'name' => 'PT Fortuna Grand Sejahtera',
        'sector' => 'Tekstil & Produsen Plastik',
        'city' => null,
        'website' => 'https://fortunagrandsejahtera.com',
        'logo' => null,
        'services' => ['Pembuatan Website', 'SEO', 'Hosting & Domain', 'Kelola Media Sosial'],
        'related_products' => [
            ['slug' => 'paket-web-hosting-seo', 'label' => 'Paket Web + Hosting + SEO'],
            ['slug' => 'optimasi-media-sosial', 'label' => 'Social Media Optimization'],
        ],
        'meta' => [
            'title' => 'Studi Kasus PT Fortuna Grand Sejahtera: Website & SEO | AzolaTekno',
            'description' => 'Azolatekno membangun website, SEO, hosting, domain, dan media sosial PT Fortuna Grand Sejahtera untuk niche tekstil dan produsen plastik.',
            'keywords' => 'jasa website produsen plastik, jasa seo tekstil, fortuna grand sejahtera, azolatekno',
            'og_title' => 'Studi Kasus PT Fortuna Grand Sejahtera: Website & SEO | AzolaTekno',
            'og_image' => 'img/share-azolatekno.jpg',
            'og_description' => 'Website, SEO, hosting, domain, dan media sosial untuk PT Fortuna Grand Sejahtera.',
        ],
        'hero_subtitle' => 'Menghadirkan website company profile dan strategi SEO untuk PT Fortuna Grand Sejahtera di niche tekstil dan produsen plastik.',
        'challenge' => [
            'PT Fortuna Grand Sejahtera membutuhkan representasi digital yang profesional untuk menjangkau calon mitra bisnis di industri tekstil dan plastik, sebuah niche yang keputusan pembeliannya biasanya melalui riset dan pertimbangan matang.',
        ],
        'solution_intro' => 'Azolatekno menangani kebutuhan digital PT Fortuna Grand Sejahtera (fortunagrandsejahtera.com):',
        'solution_points' => [
            'Pembuatan website company profile yang menonjolkan kapasitas dan lini produk perusahaan',
            'Pengaturan hosting dan domain fortunagrandsejahtera.com',
            'Optimasi SEO on-page untuk kata kunci terkait produk tekstil dan plastik',
            'Pengelolaan media sosial untuk mendukung kredibilitas perusahaan di mata calon mitra bisnis',
        ],
        'results' => [
            'Website fortunagrandsejahtera.com berhasil menembus halaman pertama Google secara organik untuk kata kunci bisnisnya, tanpa mengandalkan iklan berbayar',
        ],
        'faqs' => [
            ['q' => 'Kenapa perusahaan B2B seperti PT Fortuna Grand Sejahtera perlu website yang dioptimasi SEO?', 'a' => 'Calon mitra bisnis umumnya melakukan riset online terlebih dahulu, sehingga website yang mudah ditemukan dan meyakinkan membantu mempercepat proses membangun kepercayaan.'],
            ['q' => 'Apa saja yang ditampilkan di website company profile ini?', 'a' => 'Website menampilkan profil perusahaan, lini produk tekstil dan plastik, serta informasi kontak untuk mempermudah calon mitra bisnis menghubungi perusahaan.'],
            ['q' => 'Apakah pengelolaan media sosial disesuaikan dengan karakter industri B2B?', 'a' => 'Ya, konten media sosial disusun agar tetap profesional dan relevan dengan audiens B2B di industri tekstil dan plastik.'],
        ],
    ],

    // ================= SEO GOOGLE & AI AKTIF + GOOGLE ADS =================
    [
        'slug' => 'ud-putra-tunggal-seo-ads',
        'name' => 'UD Putra Tunggal',
        'sector' => 'Perdagangan Umum',
        'city' => null,
        'website' => 'https://putratunggal.com',
        'logo' => null,
        'services' => ['SEO Google & AI Aktif', 'Google Ads'],
        'related_products' => [
            ['slug' => 'jasa-seo-google-ai', 'label' => 'Jasa SEO Google dan AI'],
        ],
        'meta' => [
            'title' => 'Studi Kasus UD Putra Tunggal: SEO Google & AI dan Google Ads | AzolaTekno',
            'description' => 'Azolatekno mengelola SEO Google & AI aktif dan Google Ads UD Putra Tunggal hingga masuk halaman satu Google secara organik.',
            'keywords' => 'jasa seo google ai, jasa google ads, ud putra tunggal, azolatekno',
            'og_title' => 'Studi Kasus UD Putra Tunggal: SEO Google & AI dan Google Ads | AzolaTekno',
            'og_image' => 'img/share-azolatekno.jpg',
            'og_description' => 'Pengelolaan SEO Google & AI aktif dan kampanye Google Ads untuk UD Putra Tunggal.',
        ],
        'hero_subtitle' => 'Mengombinasikan SEO Google & AI yang aktif dengan Google Ads untuk memperkuat visibilitas UD Putra Tunggal.',
        'challenge' => [
            'UD Putra Tunggal membutuhkan visibilitas yang lebih kuat di hasil pencarian Google, baik secara organik untuk jangka panjang, maupun lewat iklan untuk akuisisi yang lebih cepat.',
        ],
        'solution_intro' => 'Azolatekno menjalankan dua kanal digital marketing untuk UD Putra Tunggal (putratunggal.com) secara paralel:',
        'solution_points' => [
            'Pengelolaan SEO Google & AI secara aktif dan berkelanjutan sesuai kata kunci bisnis',
            'Pemantauan performa pencarian organik secara berkala untuk penyesuaian strategi',
            'Setting dan pengelolaan kampanye Google Ads sebagai kanal akuisisi tambahan',
            'Sinkronisasi pesan antara hasil organik dan materi iklan agar konsisten',
        ],
        'results' => [
            'Melalui layanan SEO Google & AI aktif, performa organik putratunggal.com berhasil menembus halaman pertama Google untuk kata kunci bisnisnya, tanpa mengandalkan iklan berbayar',
            'Kampanye Google Ads berjalan sebagai kanal tambahan untuk mempercepat akuisisi calon pelanggan',
        ],
        'faqs' => [
            ['q' => 'Kenapa UD Putra Tunggal memakai SEO dan Google Ads bersamaan?', 'a' => 'Kombinasi ini memungkinkan hasil cepat dari iklan sambil tetap membangun fondasi trafik organik jangka panjang lewat SEO.'],
            ['q' => 'Apakah hasil di halaman pertama Google berasal dari Google Ads?', 'a' => 'Tidak, posisi tersebut dicapai secara organik melalui SEO Google & AI yang dikelola aktif, terpisah dari kampanye Google Ads yang berjalan sebagai kanal tambahan.'],
            ['q' => 'Seberapa sering strategi SEO dievaluasi?', 'a' => 'Performa dipantau secara berkala agar strategi bisa disesuaikan dengan perubahan algoritma Google maupun tren pencarian.'],
        ],
    ],

    // ================= GOOGLE MAPS OPTIMIZATION =================
    [
        'slug' => 'autotec-palembang-google-maps',
        'name' => 'Autotec Palembang',
        'sector' => 'Bengkel & Suku Cadang Otomotif',
        'city' => 'Palembang',
        'website' => null,
        'logo' => null,
        'services' => ['Google Maps Optimization'],
        'related_products' => [
            ['slug' => 'optimasi-google-maps', 'label' => 'Optimasi Google Maps'],
        ],
        'meta' => [
            'title' => 'Studi Kasus Autotec Palembang: Optimasi Google Maps | AzolaTekno',
            'description' => 'Azolatekno mengoptimasi profil Google Maps Autotec Palembang agar lebih mudah ditemukan pelanggan di sekitar lokasi bengkel.',
            'keywords' => 'jasa optimasi google maps, jasa google business profile, autotec palembang, azolatekno',
            'og_title' => 'Studi Kasus Autotec Palembang: Optimasi Google Maps | AzolaTekno',
            'og_image' => 'img/share-azolatekno.jpg',
            'og_description' => 'Optimasi Google Maps/Google Business Profile untuk bengkel otomotif Autotec Palembang.',
        ],
        'hero_subtitle' => 'Mengoptimasi profil Google Maps Autotec Palembang agar lebih mudah ditemukan pelanggan yang mencari bengkel di sekitar lokasinya.',
        'challenge' => [
            'Sebagai usaha otomotif berbasis lokasi di Palembang, sebagian besar calon pelanggan Autotec Palembang mencari layanan bengkel terdekat langsung lewat Google Maps, bukan pencarian web biasa.',
            'Tanpa profil Google Business Profile yang lengkap dan teroptimasi, Autotec Palembang berisiko kalah tampil dibanding kompetitor terdekat saat pelanggan mencari "bengkel terdekat".',
        ],
        'solution_intro' => 'Azolatekno melakukan optimasi Google Maps/Google Business Profile Autotec Palembang, meliputi:',
        'solution_points' => [
            'Pelengkapan dan penataan informasi profil bisnis: kategori usaha, jam operasional, dan detail layanan',
            'Optimasi deskripsi bisnis dengan kata kunci yang relevan dengan pencarian lokal',
            'Penataan foto profil usaha agar lebih meyakinkan calon pelanggan',
            'Pemantauan dan pengelolaan ulasan pelanggan untuk menjaga reputasi di Google Maps',
        ],
        'results' => [
            'Profil Google Maps Autotec Palembang kini lebih lengkap dan lebih mudah ditemukan saat calon pelanggan mencari layanan bengkel di sekitar Palembang',
        ],
        'faqs' => [
            ['q' => 'Kenapa Google Maps penting untuk usaha seperti bengkel otomotif?', 'a' => 'Pencarian berbasis lokasi seperti "bengkel terdekat" sangat umum dilakukan calon pelanggan lewat Google Maps, sehingga profil bisnis yang lengkap dan teroptimasi berpengaruh langsung pada peluang ditemukan.'],
            ['q' => 'Apa saja yang termasuk dalam optimasi Google Maps?', 'a' => 'Meliputi kelengkapan profil bisnis, kategori usaha yang tepat, deskripsi dengan kata kunci relevan, foto usaha, hingga pengelolaan ulasan pelanggan.'],
            ['q' => 'Apakah optimasi ini butuh pengelolaan rutin?', 'a' => 'Ya, terutama untuk pemantauan dan respon ulasan pelanggan, agar reputasi bisnis di Google Maps tetap terjaga dari waktu ke waktu.'],
        ],
    ],

    // ================= RENTAL MOBIL (WEBSITE + HOSTING + DOMAIN) =================
    [
        'slug' => 'hafes-rent-car-website',
        'name' => 'PT Hafes Megah Lestari',
        'sector' => 'Rental Mobil & Solusi Transportasi',
        'city' => 'Jakarta',
        'website' => 'https://hafesrentcar.id',
        'logo' => 'img/client/hafes-width.webp',
        'services' => ['Pembuatan Website', 'Hosting & Domain'],
        'related_products' => [
            ['slug' => 'jasa-pembuatan-website', 'label' => 'Jasa Pembuatan Website'],
        ],
        'meta' => [
            'title' => 'Studi Kasus PT Hafes Megah Lestari: Website Rental Mobil | AzolaTekno',
            'description' => 'Azolatekno membangun website, hosting, dan domain PT Hafes Megah Lestari (hafesrentcar.id) hingga tampil di halaman satu Google secara organik.',
            'keywords' => 'jasa website rental mobil, jasa buat website transportasi, hafes rent car, azolatekno',
            'og_title' => 'Studi Kasus PT Hafes Megah Lestari: Website Rental Mobil | AzolaTekno',
            'og_image' => 'img/share-azolatekno.jpg',
            'og_description' => 'Pembuatan website, hosting, dan domain untuk PT Hafes Megah Lestari, penyedia solusi transportasi profesional di Jakarta.',
        ],
        'hero_subtitle' => 'Membangun website profesional untuk PT Hafes Megah Lestari sebagai etalase kepercayaan bagi klien korporat di Jakarta.',
        'challenge' => [
            'Sebagai penyedia solusi transportasi profesional di Jakarta, PT Hafes Megah Lestari membutuhkan website yang bisa membangun kepercayaan klien korporat sejak kontak pertama, bukan sekadar daftar armada tanpa konteks.',
        ],
        'solution_intro' => 'Azolatekno membangun website Hafes Rent Car (hafesrentcar.id) dengan fokus:',
        'solution_points' => [
            'Struktur website company profile yang menonjolkan profesionalisme layanan transportasi',
            'Penyajian informasi armada dan layanan secara jelas untuk kebutuhan klien korporat',
            'Pengaturan hosting dan domain hafesrentcar.id agar website stabil dan cepat diakses',
            'Penyusunan konten dasar yang tetap ramah untuk mesin pencari',
        ],
        'results' => [
            'Website hafesrentcar.id berhasil tampil di halaman pertama Google secara organik untuk kata kunci bisnisnya, tanpa mengandalkan iklan berbayar',
        ],
        'faqs' => [
            ['q' => 'Kenapa website penting untuk layanan transportasi berbasis klien korporat?', 'a' => 'Klien korporat umumnya melakukan pengecekan awal secara online sebelum menghubungi vendor, sehingga website yang profesional membantu membangun kepercayaan di tahap paling awal.'],
            ['q' => 'Apakah website ini dilengkapi sistem booking online?', 'a' => 'Fokus utama website adalah company profile dan informasi layanan; kebutuhan fitur booking online dapat dikembangkan lebih lanjut sesuai kebutuhan bisnis.'],
            ['q' => 'Apakah hasil pencarian organik ini stabil?', 'a' => 'Fondasi SEO dasar yang diterapkan sejak awal pembuatan website membantu menjaga performa pencarian tetap stabil dari waktu ke waktu.'],
        ],
    ],

    [
        'slug' => 'aj-trans-website',
        'name' => 'AJ Trans',
        'sector' => 'Rent Car, Tour & Travel',
        'city' => null,
        'website' => 'https://ajtrans.id',
        'logo' => 'img/client/ajtrans-width.webp',
        'services' => ['Pembuatan Website', 'Hosting & Domain'],
        'related_products' => [
            ['slug' => 'jasa-pembuatan-website', 'label' => 'Jasa Pembuatan Website'],
        ],
        'meta' => [
            'title' => 'Studi Kasus AJ Trans: Website Rental Mobil, Tour & Travel | AzolaTekno',
            'description' => 'Azolatekno membangun website, hosting, dan domain AJ Trans (ajtrans.id) hingga tampil di halaman satu Google secara organik.',
            'keywords' => 'jasa website rental mobil, jasa website tour travel, aj trans, azolatekno',
            'og_title' => 'Studi Kasus AJ Trans: Website Rental Mobil, Tour & Travel | AzolaTekno',
            'og_image' => 'img/share-azolatekno.jpg',
            'og_description' => 'Pembuatan website, hosting, dan domain untuk layanan rental mobil, tour, dan travel AJ Trans.',
        ],
        'hero_subtitle' => 'Menghadirkan website yang merepresentasikan tiga layanan sekaligus: rental mobil, tour, dan travel AJ Trans dalam satu tampilan yang jelas.',
        'challenge' => [
            'AJ Trans menjalankan tiga lini layanan sekaligus (rental mobil, tour, dan travel), sehingga calon pelanggan perlu bisa langsung memahami cakupan layanan begitu membuka website tanpa merasa kebingungan.',
        ],
        'solution_intro' => 'Azolatekno membangun website AJ Trans (ajtrans.id) dengan pendekatan berikut:',
        'solution_points' => [
            'Struktur navigasi yang memisahkan dengan jelas layanan rental mobil, tour, dan travel',
            'Penyajian informasi armada dan paket layanan secara ringkas dan mudah dipahami',
            'Pengaturan hosting dan domain ajtrans.id untuk performa website yang stabil',
            'Penyusunan konten dasar yang tetap memperhatikan kaidah SEO',
        ],
        'results' => [
            'Website ajtrans.id berhasil tampil di halaman pertama Google secara organik untuk kata kunci bisnisnya, tanpa mengandalkan iklan berbayar',
        ],
        'faqs' => [
            ['q' => 'Bagaimana website ini menampilkan tiga layanan berbeda secara jelas?', 'a' => 'Navigasi website disusun agar setiap layanan (rental mobil, tour, dan travel) memiliki bagian informasi sendiri, sehingga pengunjung tidak bingung membedakan cakupan masing-masing.'],
            ['q' => 'Apakah AJ Trans juga menggunakan layanan SEO aktif dari Azolatekno?', 'a' => 'Untuk AJ Trans, fokus layanan yang digunakan adalah pembuatan website, hosting, dan domain, dengan fondasi SEO dasar yang tetap diterapkan sejak awal pembuatan.'],
            ['q' => 'Apakah website ini mobile-friendly?', 'a' => 'Ya, website dibangun dengan tampilan responsif agar tetap nyaman diakses dari perangkat mobile, mengingat mayoritas pencarian jasa rental/travel berasal dari HP.'],
        ],
    ],

    [
        'slug' => 'vens-rent-car-website',
        'name' => 'Vens Rent Car',
        'sector' => 'Rental Mobil Jakarta',
        'city' => 'Jakarta',
        'website' => 'https://vensrentcar.com',
        'logo' => 'img/client/vens-width.webp',
        'services' => ['Pembuatan Website', 'Hosting & Domain'],
        'related_products' => [
            ['slug' => 'jasa-pembuatan-website', 'label' => 'Jasa Pembuatan Website'],
        ],
        'meta' => [
            'title' => 'Studi Kasus Vens Rent Car: Website Rental Mobil Jakarta | AzolaTekno',
            'description' => 'Azolatekno membangun website, hosting, dan domain Vens Rent Car (vensrentcar.com) hingga tampil di halaman satu Google secara organik.',
            'keywords' => 'jasa website rental mobil jakarta, vens rent car, azolatekno',
            'og_title' => 'Studi Kasus Vens Rent Car: Website Rental Mobil Jakarta | AzolaTekno',
            'og_image' => 'img/share-azolatekno.jpg',
            'og_description' => 'Pembuatan website, hosting, dan domain untuk layanan rental mobil Vens Rent Car di Jakarta.',
        ],
        'hero_subtitle' => 'Membangun website rental mobil yang mudah diakses dan meyakinkan bagi calon penyewa di Jakarta.',
        'challenge' => [
            'Persaingan jasa rental mobil di Jakarta sangat tinggi, baik dari sesama penyedia lokal maupun platform rental besar, sehingga Vens Rent Car membutuhkan website yang mampu menonjolkan keunggulan armada dan layanannya sendiri.',
        ],
        'solution_intro' => 'Azolatekno membangun website Vens Rent Car (vensrentcar.com) dengan fokus:',
        'solution_points' => [
            'Penyajian daftar armada dan paket sewa secara jelas dan mudah dibandingkan',
            'Desain website yang responsif dan cepat diakses dari perangkat mobile',
            'Pengaturan hosting dan domain vensrentcar.com',
            'Penyusunan konten dasar dengan kata kunci relevan seputar rental mobil Jakarta',
        ],
        'results' => [
            'Website vensrentcar.com berhasil tampil di halaman pertama Google secara organik untuk kata kunci bisnisnya, tanpa mengandalkan iklan berbayar',
        ],
        'faqs' => [
            ['q' => 'Kenapa desain mobile-friendly penting untuk website rental mobil?', 'a' => 'Sebagian besar calon penyewa mencari layanan rental mobil melalui HP saat dalam perjalanan atau kebutuhan mendadak, sehingga website yang cepat dan nyaman diakses dari mobile sangat berpengaruh pada konversi.'],
            ['q' => 'Apa saja informasi utama yang ditampilkan di website ini?', 'a' => 'Website menampilkan daftar armada, paket sewa, serta informasi kontak agar calon penyewa mudah melakukan reservasi.'],
            ['q' => 'Apakah hasil pencarian organik Vens Rent Car berasal dari iklan?', 'a' => 'Tidak, posisi di halaman pertama Google dicapai secara organik melalui fondasi SEO dasar yang diterapkan sejak pembuatan website.'],
        ],
    ],

    [
        'slug' => 'rezeki-trans-website',
        'name' => 'Rezeki Trans',
        'sector' => 'Rental Mobil Jakarta',
        'city' => 'Jakarta',
        'website' => 'https://rezekitrans.com',
        'logo' => 'img/client/rezeki-width.webp',
        'services' => ['Pembuatan Website', 'Hosting & Domain'],
        'related_products' => [
            ['slug' => 'jasa-pembuatan-website', 'label' => 'Jasa Pembuatan Website'],
        ],
        'meta' => [
            'title' => 'Studi Kasus Rezeki Trans: Website Rental Mobil Jakarta | AzolaTekno',
            'description' => 'Azolatekno membangun website, hosting, dan domain Rezeki Trans (rezekitrans.com) hingga tampil di halaman satu Google secara organik.',
            'keywords' => 'jasa website rental mobil jakarta, rezeki trans, azolatekno',
            'og_title' => 'Studi Kasus Rezeki Trans: Website Rental Mobil Jakarta | AzolaTekno',
            'og_image' => 'img/share-azolatekno.jpg',
            'og_description' => 'Pembuatan website, hosting, dan domain untuk layanan rental mobil Rezeki Trans di Jakarta.',
        ],
        'hero_subtitle' => 'Membangun kehadiran online Rezeki Trans agar lebih mudah ditemukan calon penyewa mobil di Jakarta.',
        'challenge' => [
            'Sebelum memiliki website resmi, Rezeki Trans mengandalkan promosi dari mulut ke mulut dan media sosial saja, sehingga sulit dijangkau calon penyewa baru yang mencari layanan rental mobil lewat Google.',
        ],
        'solution_intro' => 'Azolatekno membangun website Rezeki Trans (rezekitrans.com) dengan fokus:',
        'solution_points' => [
            'Pembuatan website company profile dengan informasi layanan rental yang jelas',
            'Penyajian daftar armada beserta cara reservasi yang mudah dipahami',
            'Pengaturan hosting dan domain rezekitrans.com',
            'Penyusunan konten dasar yang mengikuti kaidah SEO sejak awal',
        ],
        'results' => [
            'Website rezekitrans.com berhasil tampil di halaman pertama Google secara organik untuk kata kunci bisnisnya, tanpa mengandalkan iklan berbayar',
        ],
        'faqs' => [
            ['q' => 'Apakah sebelumnya Rezeki Trans sudah memiliki website?', 'a' => 'Sebelumnya Rezeki Trans lebih mengandalkan promosi dari mulut ke mulut dan media sosial, sehingga pembuatan website ini menjadi kanal pencarian organik pertama bagi bisnisnya.'],
            ['q' => 'Apa manfaat utama memiliki website untuk usaha rental mobil skala menengah?', 'a' => 'Website membuka kanal baru untuk ditemukan calon pelanggan yang mencari layanan rental mobil secara aktif lewat Google, di luar jangkauan promosi dari mulut ke mulut maupun media sosial.'],
            ['q' => 'Apakah hasil pencarian organik ini didapat dari iklan berbayar?', 'a' => 'Tidak, posisi di halaman pertama Google dicapai secara organik melalui fondasi SEO dasar sejak pembuatan website.'],
        ],
    ],

    [
        'slug' => 'merpati-trans-website-seo-ads',
        'name' => 'Merpati Trans',
        'sector' => 'Rental Mobil & Transportasi',
        'city' => null,
        'website' => 'https://merpati-trans.id',
        'logo' => 'img/client/merpati-width.webp',
        'services' => ['Pembuatan Website', 'Hosting & Domain', 'SEO Google & AI Aktif', 'Google Ads'],
        'related_products' => [
            ['slug' => 'jasa-pembuatan-website', 'label' => 'Jasa Pembuatan Website'],
            ['slug' => 'jasa-seo-google-ai', 'label' => 'Jasa SEO Google dan AI'],
        ],
        'meta' => [
            'title' => 'Studi Kasus Merpati Trans: Website, SEO Aktif & Google Ads | AzolaTekno',
            'description' => 'Azolatekno membangun website, mengelola SEO Google & AI aktif, dan Google Ads Merpati Trans hingga masuk halaman satu Google secara organik.',
            'keywords' => 'jasa website rental kendaraan, jasa seo transportasi, jasa google ads, merpati trans, azolatekno',
            'og_title' => 'Studi Kasus Merpati Trans: Website, SEO Aktif & Google Ads | AzolaTekno',
            'og_image' => 'img/share-azolatekno.jpg',
            'og_description' => 'Website, hosting, domain, SEO Google & AI aktif, dan Google Ads untuk Merpati Trans.',
        ],
        'hero_subtitle' => 'Menggabungkan website, SEO aktif, dan Google Ads agar Merpati Trans hadir kuat baik secara organik maupun lewat iklan.',
        'challenge' => [
            'Merpati Trans membutuhkan strategi digital dua arah: fondasi pencarian organik jangka panjang lewat SEO, sekaligus akuisisi calon penyewa yang lebih cepat lewat iklan berbayar.',
        ],
        'solution_intro' => 'Azolatekno menangani kebutuhan digital Merpati Trans (merpati-trans.id) secara menyeluruh:',
        'solution_points' => [
            'Pembuatan website dengan informasi layanan rental kendaraan yang jelas',
            'Pengaturan hosting dan domain merpati-trans.id',
            'Pengelolaan SEO Google & AI secara aktif dan berkelanjutan',
            'Setting dan pengelolaan kampanye Google Ads sebagai kanal akuisisi tambahan',
        ],
        'results' => [
            'Melalui SEO Google & AI yang dikelola aktif, performa organik merpati-trans.id berhasil menembus halaman pertama Google untuk kata kunci bisnisnya, tanpa mengandalkan iklan berbayar',
            'Kampanye Google Ads berjalan sebagai kanal tambahan untuk mempercepat akuisisi calon penyewa',
        ],
        'faqs' => [
            ['q' => 'Kenapa Merpati Trans memakai SEO dan Google Ads sekaligus?', 'a' => 'Kombinasi ini memberikan hasil cepat dari iklan sambil tetap membangun fondasi trafik organik jangka panjang lewat SEO, sehingga bisnis tidak sepenuhnya bergantung pada anggaran iklan.'],
            ['q' => 'Apakah posisi di halaman pertama Google berasal dari iklan?', 'a' => 'Tidak, posisi tersebut dicapai secara organik lewat SEO Google & AI yang dikelola aktif, terpisah dari kampanye Google Ads yang berjalan sebagai kanal tambahan.'],
            ['q' => 'Apakah website ini juga menampilkan informasi armada?', 'a' => 'Ya, website menyajikan informasi layanan dan armada Merpati Trans secara jelas untuk memudahkan calon penyewa.'],
        ],
    ],

    [
        'slug' => 'fajar-rent-car-website-seo-ads',
        'name' => 'Fajar Rent Car',
        'sector' => 'Rental Mobil Jakarta',
        'city' => 'Jakarta',
        'website' => 'https://www.fajarrentcar.id',
        'logo' => 'img/client/fajar-width.webp',
        'services' => ['Pembuatan Website', 'Hosting & Domain', 'SEO Google & AI Aktif', 'Google Ads'],
        'related_products' => [
            ['slug' => 'jasa-pembuatan-website', 'label' => 'Jasa Pembuatan Website'],
            ['slug' => 'jasa-seo-google-ai', 'label' => 'Jasa SEO Google dan AI'],
        ],
        'meta' => [
            'title' => 'Studi Kasus Fajar Rent Car: Website, SEO Aktif & Google Ads | AzolaTekno',
            'description' => 'Azolatekno membangun website, mengelola SEO Google & AI aktif, dan Google Ads Fajar Rent Car hingga masuk halaman satu Google secara organik.',
            'keywords' => 'jasa website rental mobil jakarta, jasa seo rental mobil, fajar rent car, azolatekno',
            'og_title' => 'Studi Kasus Fajar Rent Car: Website, SEO Aktif & Google Ads | AzolaTekno',
            'og_image' => 'img/share-azolatekno.jpg',
            'og_description' => 'Website company profile & booking, SEO Google & AI aktif, dan Google Ads untuk Fajar Rent Car di Jakarta.',
        ],
        'hero_subtitle' => 'Membangun website company profile & booking Fajar Rent Car, dipadukan SEO aktif dan Google Ads untuk visibilitas maksimal di Jakarta.',
        'challenge' => [
            'Fajar Rent Car bersaing di pasar rental mobil Jakarta yang ramai, sehingga membutuhkan lebih dari sekadar website statis, yakni sistem informasi booking yang jelas serta strategi pencarian yang aktif dikelola.',
        ],
        'solution_intro' => 'Azolatekno menangani kebutuhan digital Fajar Rent Car (fajarrentcar.id) secara menyeluruh:',
        'solution_points' => [
            'Pembuatan website company profile & informasi booking rental kendaraan',
            'Pengaturan hosting dan domain fajarrentcar.id',
            'Pengelolaan SEO Google & AI secara aktif dan berkelanjutan',
            'Setting dan pengelolaan kampanye Google Ads sebagai kanal akuisisi tambahan',
        ],
        'results' => [
            'Melalui SEO Google & AI yang dikelola aktif, performa organik fajarrentcar.id berhasil menembus halaman pertama Google untuk kata kunci bisnisnya, tanpa mengandalkan iklan berbayar',
            'Kampanye Google Ads berjalan sebagai kanal tambahan untuk mempercepat akuisisi calon penyewa di Jakarta',
        ],
        'faqs' => [
            ['q' => 'Apa yang membedakan website Fajar Rent Car dengan website rental mobil pada umumnya?', 'a' => 'Website dirancang dengan informasi booking yang jelas dan didukung strategi SEO serta Google Ads yang dikelola aktif, bukan sekadar tampilan statis tanpa strategi pencarian.'],
            ['q' => 'Apakah hasil di halaman pertama Google berasal dari Google Ads?', 'a' => 'Tidak, posisi tersebut dicapai secara organik lewat SEO Google & AI yang dikelola aktif, terpisah dari kampanye Google Ads yang berjalan sebagai kanal tambahan.'],
            ['q' => 'Kenapa memilih kombinasi SEO dan Google Ads untuk bisnis rental mobil?', 'a' => 'Kombinasi ini membantu bisnis tampil baik secara organik jangka panjang maupun mendapat akuisisi calon penyewa lebih cepat lewat iklan, terutama di pasar rental mobil Jakarta yang kompetitif.'],
        ],
    ],

];
