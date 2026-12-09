# Changelog internal Azolatekno

Catatan perubahan besar supaya mudah ditelusuri kalau ada penurunan traffic.

## 2026-10-06: Perbaikan teknis SEO

Penyebab: audit menemukan canonical mengarah ke localhost, redirect dan 404 berubah jadi 200 dari cache,
dan structured data tidak sesuai standar.

- **Canonical**: `config/app.php` punya `canonical_url` (default `https://azolatekno.com`, bisa diubah lewat
  `CANONICAL_URL`). Semua `canonical`, `og:url`, `twitter:url`, dan `hreflang` memakainya, tidak lagi `APP_URL`.
- **ForceCanonicalHost**: tidak lagi bergantung `APP_ENV`/`APP_URL`. Host di bawah azolatekno.com selain
  azolatekno.com (mail., www.) dialihkan 301 ke domain utama.
- **CacheResponse (ditulis ulang)**: hanya menyimpan respons 200 HTML. Redirect dan 404 tidak lagi di-cache
  (sebelumnya jadi 200 kosong / soft 404). Key = hash path; query pelacakan (utm_*, fbclid, gclid, dst)
  diabaikan; query lain melewati cache. Token CSRF dikosongkan di HTML tersimpan. Admin dan pengguna login
  tidak di-cache. Prefix key baru `page-cache:v2|`.
- **PublicCacheHeaders (baru)**: halaman yang lolos cache dikirim tanpa Set-Cookie dan dengan
  `Cache-Control: public, max-age=0, s-maxage=3600, stale-while-revalidate=86400`. Agar Cloudflare ikut
  menyimpan HTML, perlu aturan Cache Rule di Cloudflare (opsional).
- **Sitemap**: `lastmod` memakai tanggal perubahan nyata (updated_at / tanggal file), bukan waktu generate.
  Produk tidak aktif tidak dimasukkan. URL selalu memakai domain asli. `/sitemap` dan `/llms` hanya bisa
  dipicu saat login atau dengan `?key=SITEMAP_REGEN_KEY`, dan dibatasi 3 kali per menit.
- **robots.txt**: ditambah baris `Sitemap:`.
- **Structured data**: `LocalBusiness` + `AggregateRating` yang tertanam di semua halaman dihapus. Diganti
  `partials/schema-site` (Organization + LocalBusiness + WebSite, tanpa rating) di beranda, kontak, dan tentang
  kami. Halaman jasa (`custom-content`) mendapat schema `Service`. Data bisnis dipusatkan di `config/site.php`.
- **Layout**: `layouts/app` aman terhadap `$meta` null. Halaman Terms, Privacy, dan Lisensi dipindah ke
  layout utama (tampilan baru). Layout tidak terpakai dihapus: app-custom, app-detail, app-new-tools,
  app-struk, app-tools, app-privacy. `app2` masih dipakai view lama yang tidak punya route.
- **Konten**: karakter rusak (mojibake) di `HomeController` diperbaiki, email di halaman lisensi diseragamkan
  ke info@azolatekno.com.

Langkah deploy: upload file, jalankan `php artisan config:clear && php artisan view:clear && php artisan cache:clear`,
tambahkan `SITEMAP_REGEN_KEY` (string acak) di `.env`, buka `/sitemap?key=...` dan `/llms?key=...`, lalu kirim
ulang sitemap di Search Console.

## 2026-10-06: Konsolidasi halaman yang bersaing (keyword cannibalization)

Lima halaman digabung ke halaman tujuan dengan 301 permanen. Semua redirect sekarang ada di satu tempat:
`config/redirects.php` (dimuat `routes/redirects.php`, paling awal di `routes/web.php`).

| URL lama | Tujuan |
|---|---|
| /jasa-kelola-media-sosial-umkm | /layanan/optimasi-media-sosial |
| /jasa-pembuatan-google-maps | /layanan/optimasi-google-maps |
| /jasa-tingkatkan-penjualan-tiktok-shop | /layanan/optimasi-social-commerce |
| /jasa-seo-specialist | /layanan/jasa-seo-google-ai |
| /harga-jasa-pembuatan-website | /pricelist |
| /layanan/layanan-integrasi-ai (nonaktif) | /jasa-pembuatan-chatbot-ai |

- Isi unik halaman lama (section dan FAQ) dipindah ke halaman tujuan. Empat halaman layanan di tabel `produk`
  (kolom `long_desc`) diperbarui lewat `database/patches/2026-10-06-merge-pages.sql`; `/pricelist` diperbarui
  di view (bagian biaya dan FAQ, plus schema FAQPage).
- Tautan internal di isi halaman jasa diarahkan langsung ke tujuan baru (tidak lewat redirect).
- Slug yang di-301 otomatis keluar dari sitemap, llms.txt, dan daftar Informasi Penting (`redirected_slugs()`).
- Jangan menghapus entri redirect setelah deploy. Jika ada penurunan traffic di halaman tujuan, cek apakah
  URL lama sudah ter-recrawl di Search Console.
- `/layanan/course-online-ai` (nonaktif) belum ditangani, menunggu keputusan.

Deploy: upload file, jalankan `database/patches/2026-10-06-merge-pages.sql` di database production setelah backup,
lalu `php artisan config:clear && php artisan view:clear && php artisan cache:clear` dan regenerate sitemap.

## 2026-10-06: Akun sosial media resmi

Instagram, Facebook, X, YouTube, dan TikTok ditambahkan. Satu sumber data: `config/site.php` (`social`).

- **Footer** (`partials/site-footer`) dan halaman **Kontak** menampilkan ikon lewat `partials/social-links`
  (ikon: `components/social-icon`, Font Awesome Free 6.7.1, CC BY 4.0). Tautan memakai `rel="me noopener noreferrer"`.
- **JSON-LD**: `sameAs` di `partials/schema-site` (beranda, kontak, tentang kami) kini berisi 5 akun + Google Maps.
  Node Organization inline di halaman jasa, layanan, studi kasus, dan seluruh tools juga mendapat `sameAs`.
- **Meta**: `twitter:site` dan `twitter:creator` (@Azolateknoofc) di `layouts/app`.
- **llms.txt**: bagian "Akun Resmi" ditambahkan di generator.
- Aset di-build ulang (class Tailwind baru): upload seluruh folder `public/build`.

## 2026-10-06: Judul dan deskripsi diperpendek

- 44 baris diperbarui: 32 halaman jasa (`custom_content`), 6 layanan (`produk`), 8 halaman statis (`meta_tags`).
  Batas: judul maksimal 62 karakter, deskripsi 100 sampai 160 karakter, tanpa tanda pisah panjang.
  Ejaan merek diseragamkan jadi "Azolatekno" (sebelumnya campur "AzolaTekno").
- Halaman kota (Boyolali, Karanganyar, Klaten, Sragen, Sukoharjo, Wonogiri): judul bergaya klik
  ("Rahasia Sukses Bisnis ...", "Taklukkan Pasar ...") diganti pola lugas "Jasa Pembuatan Website {Kota}".
- Judul yang sudah ranking dijaga: inti kata kunci tetap. Beranda tidak diubah selain ejaan merek.
  `/pricelist` kini menarget "harga jasa pembuatan website" (keyword halaman yang digabung).
  `/layanan/optimasi-google-maps` kini "Pembuatan & Optimasi" (keyword halaman yang digabung).
- H1 halaman jasa tidak lagi memuat akhiran " – Azolatekno"; H1 `/pricelist` memakai teks tetap.
- Klaim "#1" dan "Terbaik" dihapus dari judul halaman jasa. Beranda masih memuat "#1 Solo" (sengaja tidak diubah).
- SQL production: `database/patches/2026-10-06-titles-meta.sql`.

## 2026-10-06: Perluasan 5 halaman jasa dan perbaikan tautan localhost

Halaman: jasa-pembuatan-web-solo (735 → 1271 kata), jasa-seo-google-solo (584 → 1257), company-profile (335 → 1202),
toko-online (434 → 1227), umkm (313 → 1206). Fakta dari pemilik: pengerjaan landing page dan company profile 3 hari,
toko online 14 hari; teknologi Laravel + WordPress, hosting cPanel shared, MySQL, aplikasi desktop WPF, Android Flutter;
revisi sampai sesuai, garansi 3 bulan, dukungan error sampai 1 tahun; alur: konsultasi, kesepakatan poin keunggulan,
informasi timeline, pengerjaan, approval, revisi, pembayaran, upload ke server.

- Setiap halaman mendapat bagian durasi dan biaya, teknologi, alur kerja, revisi dan garansi, bukti kerja yang
  bisa diverifikasi (tautan ke studi kasus), serta FAQ baru yang masuk ke blok FAQPage yang ada.
- Fakta lama yang bertentangan dikoreksi: "7 sampai 14 hari" dan "Laravel / React" di halaman Solo.
- `aggregateRating` (5.0 dari 6 ulasan) dihapus dari schema Product halaman SEO Solo (swa-ulasan).
- Schema Service di `custom-content` kini memuat provider lengkap dan tidak ditambahkan bila isi halaman sudah punya Service.
- `clean_dashes()` (app/helpers.php): em dash pada isi halaman jasa dan layanan diganti tanda baca biasa saat tampil.
- **Temuan penting:** isi 14 halaman jasa dan 2 halaman layanan memuat tautan internal
  `http://localhost/azolatekno/public/...`. Di production tautan itu mati. Diperbaiki lewat REPLACE di SQL.
- SQL production (urutan wajib): `2026-10-06-merge-pages.sql`, `2026-10-06-titles-meta.sql`,
  `2026-10-06-expand-pages.sql`, `2026-10-06-fix-localhost-links.sql`.

## 2026-10-06: Perluasan gelombang 2

Halaman: rental-mobil (365 → 1104 kata), restoran (362 → 1063), sekolah (341 → 1007), klinik-dokter (342 → 986),
properti (357 → 1015), landing-page (396 → 1093), /layanan/jasa-pembuatan-website (970 → 1309),
/layanan/paket-web-hosting-seo (825 → 1224).

- Pola sama dengan gelombang 1: biaya dan durasi (3 hari landing page dan company profile, 14 hari toko online;
  vertikal lain "disampaikan di tahap informasi timeline"), teknologi, alur 8 langkah, revisi sampai sesuai,
  garansi 3 bulan dan dukungan error 1 tahun, bukti kerja yang bisa diverifikasi, kesalahan umum, persiapan, FAQ baru.
- Halaman induk jasa-pembuatan-website: proses kerja lama (mockup UI/UX, 5 tahap) diganti alur nyata, plus tautan ke
  semua halaman vertikal (internal linking).
- Paket Web + Hosting + SEO: harga "mulai Rp2.000.000" diseragamkan menjadi Rp2.100.000 sesuai tabel harga dan /pricelist.
- Halaman vertikal berada di kisaran 1.000 sampai 1.100 kata (di bawah target 1.200) karena tidak ada fakta tambahan
  yang bisa ditambahkan tanpa mengarang.
- SQL production: `database/patches/2026-10-06-expand-pages-2.sql` (jalankan sebelum `fix-localhost-links`).

## 2026-10-06: Perluasan gelombang 3 (aplikasi, iklan, marketplace, branding)

18 halaman: aplikasi Android, kasir POS, sistem informasi, chatbot AI, Google Ads, logo dan branding, UI/UX, Shopee,
Tokopedia, buat toko TikTok Shop, affiliate TikTok Shop, live selling TikTok, Instagram Shopping, maintenance website,
konsultan digital marketing, dan tiga halaman layanan induk (optimasi toko online, media sosial, social commerce).

Fakta dari pemilik yang dipakai:
- Aplikasi dan sistem: lama pengerjaan tergantung kompleksitas, revisi minor bebas, revisi mayor 5 kali, garansi 1 tahun.
  Teknologi: Flutter (Android), WPF (desktop Windows), Laravel dan MySQL (web).
- Marketplace, TikTok Shop, Shopee, Tokopedia: pembuatan akun, setting dan optimasi sesuai durasi kesepakatan,
  pencarian affiliator, sampai penjualan terbentuk. Media sosial: 2 posting per minggu.
- Google Ads: setting sampai konversi berhasil, lalu monitoring bulanan.
- Logo: konsep, approval konsep, pembuatan logo dan branding, approval, publikasi. Branding: daftar pekerjaan diajukan,
  dieksekusi, laporan setiap awal bulan.
- Harga dari tabel `harga`: optimasi e-commerce mulai Rp750.000, social media optimization Rp750.000, social commerce
  Rp850.000. Maintenance opsional mulai Rp150.000 per bulan (dari FAQ Solo).

Catatan: UI/UX tidak mendapat fakta proses dari pemilik, jadi isinya edukasi umum tanpa klaim proses khusus.
Definisi "revisi minor" dan "revisi mayor" di halaman aplikasi adalah gambaran umum dan perlu dikonfirmasi pemilik.
SQL production: `database/patches/2026-10-06-expand-pages-3.sql` (jalankan sebelum `fix-localhost-links`).

## 2026-10-14: Hero beranda scroll-story (animasi realistis)

Hero beranda diganti dengan scroll-story: laptop membuka, tampilan website terbangun di layar, kartu
"Cepat dimuat" dan "Halaman 1", lampu kota menyala, ponsel menyala dengan gelembung chat, lalu ajakan konsultasi.
Teknik mengikuti Sarana Rent Car: panggung sticky, JS hanya menulis variabel CSS dari progres scroll, semua gerak
memakai transform dan opacity (tanpa library).

- File baru: `partials/hero-story.blade.php`, `resources/css/hero-story.css`, `resources/js/hero-story.js`
  (didaftarkan di `vite.config.js`), `public/img/hero/*.webp` (8 gambar, total sekitar 245 KB).
- `index.blade.php`: hero lama diganti `@include('partials.hero-story')`; strip statistik dipindah ke bawah hero.
- Gambar dibuat dengan Gemini (latar hijau), dipotong dengan `resources/hero-src/process.py` (README di folder itu).
  Gambar asli ada di `resources/hero-src/` dan tidak ikut deploy.
- SEO dan kecepatan: H1 tagline tetap teks HTML di luar "dunia" animasi; seluruh adegan `aria-hidden`; gambar utama
  (`scene-dusk.webp`) di-preload, gambar tahap berikutnya dimuat setelah halaman selesai; CLS 0 pada uji lokal.
- `prefers-reduced-motion`: tampil statis dalam keadaan akhir. Layar sempit: teks memudar agar adegan terlihat,
  ajakan akhir muncul di bagian atas.
- Catatan: pose laptop tertutup (img-3A) belum dipakai karena sudut kamera berbeda dari pose lain.

## 2026-10-14: Perbaikan cache halaman lintas host

- `CacheResponse`: key cache kini memuat host (scheme, host, port) selain path, prefix `page-cache:v3|`. Sebelumnya HTML yang
  dibuat untuk satu host (misalnya `localhost/azolatekno/public`) disajikan ke host lain (`localhost:8000`) dengan URL aset
  absolut milik host pertama. Akibatnya CSS tetap terpasang tetapi skrip modul gagal dimuat (CORS lintas port), sehingga
  animasi hero mati dan blok `.reveal` tetap tidak terlihat.
- Di production dengan satu domain, perilaku tidak berubah. Setelah upload, jalankan `php artisan cache:clear`.

## 2026-10-14: Beranda untuk SEO nasional, dan koreksi dua redirect berdasarkan Search Console

Dasar keputusan: ekspor Search Console 28 hari (44 klik, 1.808 tayangan; 35 klik dari Struk Generator; kueri jasa 833 tayangan
dan 0 klik; tidak ada kueri bermerek; hanya 17% tayangan menyebut kota; beranda posisi 4,5 dengan CTR 0,42%).

**Beranda**
- Judul: "Jasa Website, SEO & AI untuk Bisnis Indonesia | Azolatekno" (58 karakter, "#1 Solo" dihapus). Deskripsi menyebut
  Karanganyar, Solo Raya, 3 hari, dan seluruh Indonesia. Data di `meta_tags` (page = index).
- Bagian baru: Insight Unggulan (angka dihitung dari `config/case-studies` dan `config/tools`: 13 dari 17 studi kasus di
  halaman 1 organik), tautan jasa per bidang (anchor deskriptif ke 30 halaman), Area Layanan (Solo Raya dan seluruh
  Indonesia), Tools Gratis, Artikel Terbaru (dimuat di browser lewat REST blog, tanpa beban server), FAQ dengan schema FAQPage.
- Partial baru: `home-insights`, `home-service-links`, `home-areas`, `home-tools`, `home-articles`, `home-faq`.
- Tanda pisah panjang di beranda dan footer diganti tanda baca biasa.

**Koreksi redirect (dari data Search Console)**
- `/jasa-seo-specialist` TIDAK lagi di-301: kueri "jasa seo specialist" (posisi 5,8) dan "seo specialist" (5,5). Bagian
  yang sempat digabung ke pilar `jasa-seo-google-ai` dicabut; halaman specialist diperluas (547 ke 902 kata) dengan sudut
  konsultan SEO dan saling menaut dengan pilar serta halaman SEO Solo.
- `/layanan/layanan-integrasi-ai` TIDAK lagi di-301 ke chatbot: diaktifkan lagi karena ada permintaan nyata ("jasa integrasi ai",
  "jasa ai agent", "jasa implementasi ai"). Tautan internal yang sempat dialihkan dikembalikan.
- `/layanan/course-online-ai` (nonaktif) kini `noindex,follow`; layout menerima variabel `$robots`.
- `robots.txt`: ditambah `Sitemap: https://azolatekno.com/artikel/sitemap_index.xml` (sitemap blog WordPress/Yoast).

**Database**
- Seluruh perubahan database dikonsolidasi menjadi satu file `database/patches/2026-10-14-semua-perubahan.sql`
  (40 halaman jasa, 9 layanan, 8 meta). Enam file lama dipindah ke `database/patches/arsip/`.

## 2026-10-14: Login /admin lewat Google (tanpa username dan password)

Penyebab: login password Filament rawan ditebak (brute force) dan satu akun lama (sakurasandang@gmail.com) masih aktif.

- **Login**: `/admin/login` kini hanya berisi tombol "Masuk dengan Google" (`App\Filament\Pages\Auth\GoogleLogin`).
  Tidak ada form email dan password, jadi tidak ada yang bisa ditebak.
- **Alur OAuth**: `App\Http\Controllers\Auth\AdminGoogleController` (Laravel Socialite, driver Google).
  Route `/admin/oauth/google/redirect` dan `/admin/oauth/google/callback`, dibatasi 20 permintaan per menit dan tidak di-cache.
- **Daftar izin**: `config/admin.php` berisi azzula4@gmail.com dan azzularivin4@gmail.com (huruf besar/kecil diabaikan).
  Ditulis di kode, bukan `.env`. Email Google harus berstatus terverifikasi.
- **Lapis kedua**: `User` mengimplementasikan `FilamentUser`; `canAccessPanel()` memeriksa daftar yang sama.
  Akun lama di luar daftar tidak bisa lagi membuka panel walau sesinya masih ada.
- **Pengguna**: dibuat otomatis saat login pertama dengan password acak 64 karakter yang tidak diketahui siapa pun.
- **Konfigurasi**: `config/services.php` bagian `google`; `.env` butuh `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`,
  `GOOGLE_REDIRECT_URI`. Paket baru: `laravel/socialite` (composer.json dan composer.lock).
- **Rollback**: ganti `->login(GoogleLogin::class)` di `AdminPanelProvider` menjadi `->login()`.

## 2026-10-14: Form Halaman Custom di admin: keyword, daftar isi, FAQ

Penyebab: form admin hanya punya satu kolom keyword, daftar isi dibuat lewat JavaScript (tidak terbaca crawler), dan FAQ
hanya bisa ditulis sebagai HTML microdata di dalam isi.

- **Kolom baru** `custom_content`: `keyword_utama`, `keyword_sampingan`, `tampilkan_daftar_isi`, `faq` (JSON).
  Migration `2026_10_14_000001_add_seo_columns_to_custom_content.php` (lokal) dan
  `database/patches/2026-10-14-kolom-custom-content.sql` (production, jalankan SEBELUM `semua-perubahan.sql`).
  Isi awal keyword diambil dari kolom `keyword` lama: kata pertama jadi keyword utama, sisanya sampingan.
  Kolom `keyword` lama tetap ada sebagai cadangan.
- **Meta keywords** halaman custom = keyword utama + sampingan (fallback ke `keyword` lama). Kolom itu juga masuk
  `WebPage.keywords` di JSON-LD. Google tidak memakai meta keywords untuk ranking; fungsinya internal dan untuk
  daftar periksa SEO.
- **Cek SEO otomatis** di form (judul, deskripsi, 100 kata pertama, H2, kepadatan, panjang isi).
- **Daftar isi** dibuat di server (`content_toc()` di `app/helpers.php`) dari heading H2 dan H3, lengkap dengan
  `id` jangkar, tampil di sidebar (desktop) dan kotak lipat di atas isi (mobile). Bisa dimatikan per halaman. Juga
  dikirim sebagai `hasPart` (WebPageElement) di JSON-LD WebPage. Skrip JavaScript lama dihapus.
- **FAQ**: repeater pertanyaan dan jawaban. Tampil sebagai akordeon di bawah artikel dan masuk JSON-LD `FAQPage`.
  FAQ microdata yang sudah ada di dalam isi tetap terbaca; keduanya digabung tanpa pertanyaan ganda
  (`content_faq_items()`).
- **Editor isi** diganti dari editor visual (Trix) ke kotak HTML, karena editor visual menghapus atribut dan
  struktur HTML yang dipakai halaman (microdata FAQ, tabel, kelas). Kembalikan dengan `RichEditor` di
  `CustomContentResource` bila diinginkan, tetapi isi yang pernah dibuka dan disimpan lewat editor itu bisa berubah.
- **Cache**: menyimpan halaman di admin kini otomatis menghapus cache meta, cache konten, dan cache halaman penuh
  (`CacheResponse::forgetPath`). Cache Cloudflare tetap perlu di-purge manual.
- `HomeController::customPage` kini ikut memilih kolom baru (sebelumnya daftar kolom ditulis eksplisit).
