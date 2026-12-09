# Panduan Deploy dan Membuat Sitemap Baru Azolatekno

Dokumen ini merangkum semua yang harus dilakukan agar perbaikan SEO tanggal 6 Oktober 2026 benar-benar aktif di
situs live, termasuk cara membuat sitemap dan llms.txt yang baru. Semua perubahan sudah selesai dan diuji di
komputer lokal, tetapi **belum satu pun aktif di production** sebelum langkah di bawah dijalankan.

Perkiraan waktu: 30 sampai 45 menit. Kerjakan berurutan, jangan melompat.

## Ringkasan urutan

1. Backup database dan file.
2. Upload file.
3. Atur `.env` production.
4. Jalankan 6 file SQL berurutan.
5. Bersihkan cache.
6. Bersihkan cache Cloudflare.
7. Buat sitemap dan llms.txt baru.
8. Kirim ulang sitemap di Search Console.
9. Verifikasi.

---

## 1. Backup dulu (wajib)

- [ ] Backup database lewat cPanel (Backup, atau phpMyAdmin, Export, format SQL).
- [ ] Unduh salinan file aplikasi yang akan ditimpa (cukup folder `app`, `config`, `resources/views`, `routes`, `bootstrap`).
- [ ] Simpan keduanya di komputer. Kalau ada yang salah, inilah jalan kembali.

Beberapa file SQL di bawah **menimpa isi halaman**. Kalau Anda pernah mengedit halaman jasa langsung di production
dan belum menyalinnya ke versi lokal, perubahan itu akan tertimpa. Cek dulu atau bandingkan sebelum menjalankannya.

---

## 2. Upload file

Aplikasi Anda memakai pola cPanel dengan folder aplikasi di samping `public_html`. Isi folder `public/` dari proyek
(misalnya `build/` dan `robots.txt`) harus berada di web root (`public_html`), sesuai cara yang selama ini Anda pakai.

### A. File wajib untuk perbaikan SEO

**Kode dan konfigurasi**
- `app/Http/Middleware/CacheResponse.php` (ditulis ulang)
- `app/Http/Middleware/ForceCanonicalHost.php` (baru)
- `app/Http/Middleware/PublicCacheHeaders.php` (baru)
- `app/Http/Controllers/SitemapController.php`
- `app/Http/Controllers/HomeController.php`
- `app/helpers.php`
- `bootstrap/app.php`
- `routes/web.php`
- `routes/redirects.php` (baru)
- `config/app.php`
- `config/services.php`
- `config/site.php` (baru)
- `config/redirects.php` (baru)

**Tampilan**
- `resources/views/layouts/app.blade.php`
- `resources/views/layouts/app2.blade.php`
- `resources/views/custom-content.blade.php`
- `resources/views/model-detail.blade.php`
- `resources/views/pricelist.blade.php`
- `resources/views/index.blade.php`
- `resources/views/about-us.blade.php`
- `resources/views/contact-us.blade.php`
- `resources/views/privacy-policy.blade.php`
- `resources/views/terms-conditions.blade.php`
- `resources/views/license-info.blade.php`
- `resources/views/invoice-generator.blade.php`
- `resources/views/kalkulator-hpp.blade.php`
- `resources/views/case-study.blade.php`
- `resources/views/partials/site-footer.blade.php`
- `resources/views/partials/schema-site.blade.php` (baru)
- `resources/views/partials/social-links.blade.php` (baru)
- `resources/views/partials/hero-story.blade.php` (baru, hero beranda)
- `resources/views/partials/home-insights.blade.php`, `home-service-links`, `home-areas`, `home-tools`, `home-articles`, `home-faq` (baru, bagian beranda)
- `resources/css/hero-story.css` dan `resources/js/hero-story.js` (hasilnya ada di folder `build/`)
- `resources/views/components/social-icon.blade.php` (baru)
- `resources/views/tools/partials/` (seluruh folder), `tools/quotation-form.blade.php`, `tools/struk-generator.blade.php`

**Hapus dari server** (layout lama yang sudah tidak dipakai):
`layouts/app-custom`, `app-detail`, `app-new-tools`, `app-privacy`, `app-struk`, `app-tools` (semua `.blade.php`).
Menghapusnya tidak wajib, tetapi disarankan agar tidak membingungkan.

**Ke web root (`public_html`)**
- `robots.txt` (memuat dua baris `Sitemap:`: situs dan blog `/artikel/sitemap_index.xml`)
- Folder `img/hero/` (8 file `.webp` untuk hero beranda baru).
- Folder `build/` **seluruhnya** (`manifest.json` dan folder `assets/`). Nama file CSS berganti menjadi
  `app-CmNVPn6x.css`. Tanpa folder ini, footer dan tampilan baru muncul tanpa gaya.

### B. File fitur lain dari sesi sebelumnya (kalau belum pernah di-upload)

Tools baru (sekitar 50 halaman di `resources/views/tools/`), `ToolController.php`, `ToolApiController.php`,
`CaseStudyController.php`, `app/Services/SafeUrlFetcher.php`, `app/Providers/AppServiceProvider.php`,
`config/tools.php`, `config/case-studies.php`, `config/clients.php`, `resources/js/*`, `vite.config.js`,
`partials/mobile-bottom-nav`, `partials/site-header`, `components/content-image`, `galeri`, `informasi-penting`,
`klien-kami`, `testimoni`, `tools.blade.php`, `model.blade.php`. Cara paling aman: bandingkan dengan `git status`
di komputer Anda lalu upload semua yang berstatus baru atau berubah.

### C. JANGAN di-upload

- `.env-old.env`, `azolatekno 2-9-26.sql`, `sakura_pos.sql` (berisi data, simpan di komputer saja).
- `public/build.zip`.
- Folder `database/patches/` (dijalankan lewat phpMyAdmin, bukan diletakkan di server).
- Jangan menimpa `.env` production dengan `.env` lokal. Itu penyebab asli canonical mengarah ke localhost.

---

## 3. Atur `.env` di production

Buka `.env` di folder aplikasi (bukan di web root) dan pastikan nilai berikut:

```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://azolatekno.com
SITEMAP_REGEN_KEY=ISI_DENGAN_KUNCI_ACAK_PANJANG
```

- `APP_DEBUG=false` penting: bila `true`, halaman error bisa membocorkan isi konfigurasi.
- Buat kunci acak dengan perintah ini (di komputer atau terminal cPanel), lalu salin hasilnya ke
  `SITEMAP_REGEN_KEY`:
  ```bash
  php -r "echo bin2hex(random_bytes(24));"
  ```
- Simpan kunci itu di tempat aman. Anda akan memakainya di langkah 7.
- Login /admin lewat Google (wajib, tanpa ini /admin tidak bisa dimasuki):
  ```
  GOOGLE_CLIENT_ID=isi_dari_google_cloud
  GOOGLE_CLIENT_SECRET=isi_dari_google_cloud
  GOOGLE_REDIRECT_URI=https://azolatekno.com/admin/oauth/google/callback
  ```
  Cara membuatnya ada di bagian "Login /admin lewat Google" di bawah.
- Opsional untuk tools tertentu: `GOOGLE_PAGESPEED_API_KEY`, `UNSPLASH_ACCESS_KEY`, `URLHAUS_AUTH_KEY`.
  Tanpa itu tool terkait menampilkan pesan "belum tersedia", dan sisanya tetap jalan.

---

## 4. Jalankan SQL di database production

**Langkah 0 (baru, wajib, sekali saja):** import `database/patches/2026-10-14-kolom-custom-content.sql` lebih dulu. File kecil ini menambah kolom keyword utama, keyword sampingan, daftar isi, dan FAQ pada tabel `custom_content`. Bila muncul error "Duplicate column name", berarti kolom sudah ada dan aman dilanjutkan.

Sekarang hanya **satu file**: `database/patches/2026-10-14-semua-perubahan.sql`. File ini merangkum seluruh perubahan
judul, deskripsi, isi halaman jasa, status layanan, dan meta beranda. Enam file lama sudah dipindahkan ke
`database/patches/arsip/`. **Jangan menjalankan file arsip.**

1. Buka phpMyAdmin, pilih database production, tab **Import**.
2. Pilih `2026-10-14-semua-perubahan.sql` (sekitar 0,5 MB), character set **utf-8**, klik **Import**.
3. Pastikan muncul pesan sukses. File dibungkus transaksi, jadi bila ada error tidak ada yang tersimpan setengah jalan.

Catatan:
- File ini **menimpa** kolom judul, deskripsi, dan isi halaman dengan versi lokal. Lakukan backup dan pengecekan
  `MAX(updated_at)` seperti di bagian 1 sebelum menjalankannya.
- Aman dijalankan ulang bila perlu: hasilnya sama.
- Layanan **Integrasi AI** kini aktif lagi (`is_available = Y`), dan `Kursus AI` tetap nonaktif tetapi ditandai `noindex`.

---

## 5. Bersihkan cache aplikasi

Cache lama masih menyimpan HTML dengan canonical localhost, jadi langkah ini wajib. Di terminal cPanel (atau
SSH), masuk ke folder aplikasi lalu jalankan:

```bash
cd /home/NAMA_USER/NAMA_FOLDER_APLIKASI
php artisan config:clear
php artisan view:clear
php artisan cache:clear
```

**Kalau tidak ada akses terminal**, lakukan manual:
1. Hapus semua file di dalam `storage/framework/views/` (bukan foldernya).
2. Hapus file `bootstrap/cache/config.php` bila ada.
3. Di phpMyAdmin, jalankan `TRUNCATE TABLE cache;` (hanya bila driver cache Anda database, sesuai `CACHE_STORE=database`).

---

## 6. Bersihkan cache Cloudflare

- [ ] Dashboard Cloudflare, domain azolatekno.com, **Caching**, **Configuration**, **Purge Everything**.

Ini mencegah pengunjung dan Googlebot menerima salinan HTML lama dari Cloudflare.

### Opsional: Cache Rule untuk HTML

Header cache publik sudah disiapkan oleh aplikasi, tetapi Cloudflare tidak menyimpan HTML kecuali diminta. Untuk
mengaktifkannya: **Caching**, **Cache Rules**, buat aturan:
- Kondisi: Hostname sama dengan `azolatekno.com`.
- Tindakan: **Eligible for cache**, Edge TTL **Use cache-control header if present**.

Setelah itu tes beberapa halaman dengan `curl -sI https://azolatekno.com/layanan` dan cari `cf-cache-status: HIT`.
Halaman admin, formulir, dan tools berbasis API mengirim `no-cache` sendiri, sehingga tidak ikut tersimpan. Bila
setelah aturan ini ada halaman form yang bermasalah, nonaktifkan aturannya terlebih dahulu.

---

## 7. Cara membuat sitemap dan llms.txt yang baru

Sitemap tidak dibuat otomatis oleh server. Ia dibuat dengan membuka alamat khusus di browser, dan hasilnya
ditulis sebagai file `sitemap.xml` di web root (`public_html`). File `llms.txt` dibuat dengan cara yang sama.

### Langkah demi langkah

1. Pastikan langkah 3 sudah selesai (`SITEMAP_REGEN_KEY` terisi) dan cache sudah dibersihkan (langkah 5).
2. Buka di browser (ganti `KUNCI_ANDA` dengan nilai `SITEMAP_REGEN_KEY`):
   ```
   https://azolatekno.com/sitemap?key=KUNCI_ANDA
   ```
3. Hasil yang benar berupa teks JSON seperti ini:
   ```json
   {"message":"Sitemap generated and saved successfully","total_urls":122}
   ```
   Jumlah URL di production bisa sedikit berbeda dari 122, tergantung isi database.
4. Lakukan hal yang sama untuk llms.txt:
   ```
   https://azolatekno.com/llms?key=KUNCI_ANDA
   ```
5. Buka `https://azolatekno.com/sitemap.xml` dan `https://azolatekno.com/llms.txt` untuk memastikan file barunya tampil.

Kalau muncul halaman 404, artinya kunci salah atau belum diisi, atau `config:clear` belum dijalankan. Alamat ini juga
dibatasi 3 kali per menit per IP, dan bisa dibuka tanpa kunci bila Anda sedang login sebagai admin.

### Yang berbeda dari sitemap lama

- Semua URL memakai `https://azolatekno.com`, apa pun alamat tempat generator dijalankan.
- `lastmod` memakai tanggal perubahan asli tiap halaman, tidak lagi waktu pembuatan sitemap untuk semua URL.
- Halaman yang sudah di-301 (misalnya `/jasa-seo-specialist`, `/harga-jasa-pembuatan-website`,
  `/jasa-pembuatan-google-maps`) tidak ikut dimasukkan.
- Layanan yang tidak aktif tidak dimasukkan.
- Daftar redirect dibaca dari `config/redirects.php`, jadi menambah redirect baru otomatis mengeluarkan URL lamanya.

### Cara memeriksa isi sitemap

Buka `sitemap.xml` dan pastikan:
- [ ] Tidak ada tulisan `localhost`.
- [ ] Tidak ada URL halaman yang sudah di-redirect.
- [ ] Tanggal `lastmod` bervariasi, bukan satu tanggal yang sama untuk semua.
- [ ] Setiap URL bisa dibuka dan membalas 200.

### Kapan sitemap harus dibuat ulang

Setiap kali Anda menambah atau mengubah halaman jasa, layanan, tool, atau studi kasus. Tanpa regenerasi, halaman baru
tidak masuk sitemap.

### Opsional: dibuat ulang otomatis tiap minggu

Di cPanel, **Cron Jobs**, tambahkan tugas mingguan (misalnya Senin jam 03.00):

```
0 3 * * 1 curl -s "https://azolatekno.com/sitemap?key=KUNCI_ANDA" > /dev/null
5 3 * * 1 curl -s "https://azolatekno.com/llms?key=KUNCI_ANDA" > /dev/null
```

Rahasiakan kunci ini. Siapa pun yang memilikinya bisa memicu pembuatan ulang file.

---

## 8. Kirim ulang ke Google

Google Search Console, properti `azolatekno.com`:

1. **Sitemaps**, tambahkan `https://azolatekno.com/sitemap.xml`. Bila sitemap lama sudah terdaftar, hapus atau biarkan
   lalu kirim ulang agar status "Berhasil" muncul dengan jumlah URL yang baru.
2. **Inspeksi URL**, lalu **Minta pengindeksan** untuk halaman terpenting:
   - `https://azolatekno.com/`
   - `/layanan`, `/pricelist`, `/jasa-pembuatan-web-solo`, `/jasa-seo-google-solo`
   - `/layanan/jasa-pembuatan-website`, `/layanan/jasa-seo-google-ai`
3. Pada beberapa minggu pertama, pantau laporan **Halaman**. Lonjakan sementara di kategori "Dialihkan" atau
   "Duplikat" itu normal selama Google memproses redirect dan canonical baru. Waspada bila ada lonjakan **404**.

---

## 9. Verifikasi setelah deploy

Jalankan perintah ini dari komputer (bash atau PowerShell):

```bash
# 1. Canonical harus domain asli, hasilnya 0
curl -s https://azolatekno.com/layanan | grep -c localhost

# 2. Redirect harus tetap 301 pada percobaan kedua (sebelumnya berubah jadi 200)
curl -sI https://azolatekno.com/jasa-seo-specialist | head -1
curl -sI https://azolatekno.com/jasa-seo-specialist | head -1

# 3. URL ngawur harus tetap 404 pada percobaan kedua
curl -s -o /dev/null -w "%{http_code}\n" https://azolatekno.com/halaman-tidak-ada-xyz
curl -s -o /dev/null -w "%{http_code}\n" https://azolatekno.com/halaman-tidak-ada-xyz

# 4. Sitemap dan robots
curl -s https://azolatekno.com/robots.txt
curl -s https://azolatekno.com/sitemap.xml | grep -c "<url>"
```

Hasil yang benar:
- Nomor 1: `0`.
- Nomor 2: dua kali `HTTP/1.1 301`.
- Nomor 3: dua kali `404`.
- Nomor 4: `robots.txt` memuat baris `Sitemap: https://azolatekno.com/sitemap.xml`, dan jumlah URL sesuai pesan saat sitemap dibuat.

Lalu:
- [ ] Jalankan ulang **Dead Link Checker**. Seharusnya tidak ada lagi URL `localhost`.
- [ ] Buka beranda dan cek footer: ikon Instagram, Facebook, X, YouTube, dan TikTok tampil dengan gaya.
- [ ] Buka satu halaman jasa dan pastikan tautan di dalam teks mengarah ke `azolatekno.com`.
- [ ] Uji dengan Rich Results Test (search.google.com/test/rich-results) pada beranda dan satu halaman jasa.
- [ ] Jalankan PageSpeed Insights di beranda (mobile) dan catat skornya sebagai baseline.

---

## Login /admin lewat Google

Login /admin sekarang hanya lewat Google, dan hanya azzula4@gmail.com dan azzularivin4@gmail.com yang diizinkan.
Daftar emailnya ada di `config/admin.php`.

**Membuat OAuth Client (sekali saja)**
1. Buka https://console.cloud.google.com/apis/credentials dan pilih atau buat project.
2. Bila diminta, atur **OAuth consent screen**: tipe External, isi nama aplikasi dan email dukungan. Scope cukup
   bawaan (email, profile, openid). Bila status masih Testing, tambahkan kedua email di atas sebagai Test users,
   atau klik Publish app agar tidak kedaluwarsa.
3. Klik **Create credentials**, pilih **OAuth client ID**, tipe **Web application**.
4. Di **Authorized redirect URIs** isi persis:
   `https://azolatekno.com/admin/oauth/google/callback`
   Untuk uji lokal, tambah juga `http://localhost:8000/admin/oauth/google/callback`
   (dan isi `GOOGLE_REDIRECT_URI` lokal dengan alamat yang sama).
5. Salin Client ID dan Client Secret ke `.env` (langkah 3). Jangan kirim atau commit nilainya.

**File tambahan yang harus di-upload**
- `config/admin.php`, `config/services.php`
- `app/Http/Controllers/Auth/AdminGoogleController.php`
- `app/Filament/Pages/Auth/GoogleLogin.php` dan `resources/views/filament/pages/auth/google-login.blade.php`
- `app/Models/User.php`, `app/Providers/Filament/AdminPanelProvider.php`, `routes/web.php`
- Folder `vendor/` bila di hosting tidak ada akses composer (paket baru `laravel/socialite` dan dependensinya),
  atau jalankan `composer install --no-dev --optimize-autoloader` di folder aplikasi. Sertakan juga
  `composer.json` dan `composer.lock`.

**Setelah upload**
```bash
php artisan config:clear
php artisan route:clear
php artisan view:clear
```
Lalu buka `https://azolatekno.com/admin`, klik "Masuk dengan Google", dan pilih salah satu email yang diizinkan.
Email lain akan ditolak dengan pesan "Akun Google ini tidak diizinkan masuk".

**Catatan**
- Akun lama (sakurasandang@gmail.com) tidak bisa lagi masuk. Datanya di tabel `users` boleh dibiarkan atau dihapus.
- Bila Google sedang bermasalah dan Anda terkunci, kembalikan sementara `->login()` di
  `AdminPanelProvider.php` (login password bawaan Filament), masuk, lalu pasang kembali.

---

## Form Halaman Custom di admin (keyword, daftar isi, FAQ)

File tambahan yang di-upload: `app/Filament/Resources/CustomContentResource.php`, `app/Models/CustomContent.php`, `app/helpers.php`, `app/Http/Controllers/HomeController.php`, `app/Http/Middleware/CacheResponse.php`, `resources/views/custom-content.blade.php`, `resources/views/partials/content-toc-list.blade.php`, serta migration dan SQL kolom di atas. Setelah upload jalankan `php artisan view:clear` dan `php artisan cache:clear`.

Cara pakai: buka **Halaman Kota / Custom**, pilih halaman. Isi **Keyword utama** (satu per halaman) dan **Keyword sampingan** (tekan Enter per kata), lalu lihat daftar Cek SEO otomatis. Daftar isi tampil otomatis dari heading H2 dan H3 pada isi. FAQ ditambahkan lewat tombol **Tambah pertanyaan** dan langsung masuk JSON-LD FAQPage.

---

## 10. Pengaturan di luar kode

**Google Business Profile**
- [ ] Jam: Senin sampai Sabtu 08.00 sampai 21.00. Minggu **Tutup**.
- [ ] Deskripsi: tambahkan "Minggu dan hari libur nasional tetap dilayani via WhatsApp di +62 851 2937 0703."
- [ ] Tambahkan tautan WhatsApp `https://wa.me/6285129370703`.
- [ ] Nama, alamat, dan nomor telepon sama persis dengan yang ada di situs.

**Akun media sosial** (Instagram, Facebook, X, YouTube, TikTok)
- [ ] Pasang bio yang sudah disiapkan, dengan link `https://azolatekno.com` (tanpa www).
- [ ] Pakai logo dan nama yang sama di kelima akun.
- [ ] Facebook: buat username agar URL tidak berbentuk `profile.php?id=...`. Bila berubah, perbarui juga
  `config/site.php`.

**Search Console dan OpenRush**
- [ ] Hubungkan Search Console ke OpenRush supaya klik, impresi, dan posisi asli bisa dibaca.

**Cloudflare**
- [ ] Setelah semuanya stabil, pertimbangkan Cache Rule di langkah 6.

**Server**
- [ ] Cek batas resource di cPanel (CPU dan entry process) bila homepage masih kadang lambat.

---

## 11. Keputusan yang masih menunggu

1. **Alur pembayaran.** Halaman layanan menulis alur "pembayaran setelah approval", sedangkan Syarat dan
   Ketentuan menyebut proyek dimulai setelah DP diterima. Salah satunya perlu disesuaikan.
2. **Klaim yang belum bisa diverifikasi** di halaman `jasa-seo-google-solo` (studi kasus restoran Pasar Gede)
   dan halaman `jasa-pembuatan-web-solo` (testimoni Hanifan dan Bu Rini). Pastikan nyata dan punya bukti, atau hapus.
3. **Harga layanan Integrasi AI tidak konsisten.** Deskripsi layanan menulis "mulai Rp 20 juta", sedangkan tabel harga (dan `/pricelist`) Rp25.000.000. Tentukan angka yang benar. Halaman ini sekarang aktif lagi.
4. **Kalimat teknologi** "Laravel untuk fitur khusus, WordPress untuk konten yang sering diperbarui" adalah
   tafsiran dari jawaban "combine". Betulkan di halaman bila pembagiannya berbeda.
5. **Definisi revisi** di halaman aplikasi ("minor" dan "mayor") adalah gambaran umum. Konfirmasi atau ubah.
6. **Beranda** masih menyebut "kursus AI" dan "integrasi AI" yang kini nonaktif.

---

## 12. Bila ada masalah

| Gejala | Kemungkinan penyebab | Tindakan |
|---|---|---|
| Halaman tampil tanpa gaya | Folder `build/` belum di-upload utuh | Upload ulang seluruh `build/`, lalu `cache:clear` |
| Canonical masih localhost | Cache atau `config:clear` belum dijalankan | Ulangi langkah 5 dan 6 |
| `/sitemap?key=...` mengembalikan 404 | Kunci salah atau `.env` belum terbaca | Cek `SITEMAP_REGEN_KEY`, jalankan `config:clear` |
| Halaman 500 setelah upload | File baru belum ikut ter-upload | Cek log di `storage/logs/laravel.log`, periksa file di daftar langkah 2 |
| Isi halaman ganda atau berantakan | SQL dijalankan dua kali | Pulihkan backup database, jalankan ulang berurutan |
| Tombol di tool bermasalah (419) | Cache Cloudflare menyimpan halaman form | Nonaktifkan Cache Rule HTML, lalu purge |
| Redirect tidak jalan | `routes/redirects.php` atau `config/redirects.php` belum ter-upload | Upload keduanya, lalu `cache:clear` |

Catatan lengkap perubahan ada di `CHANGELOG-INTERNAL.md`.
