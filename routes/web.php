<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminLayananController;
use App\Http\Controllers\Admin\AdminCustomContentController;
use App\Http\Controllers\Admin\AdminKontenController;
use App\Http\Controllers\Admin\AdminGaleriController;
use App\Http\Controllers\Admin\AdminGeneratorController;
use App\Http\Controllers\Admin\AdminAffiliateController;
use App\Http\Controllers\Affiliate\AffiliateAuthController;
use App\Http\Controllers\Affiliate\AffiliateDashboardController;
use App\Http\Controllers\Auth\AdminGoogleController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\ToolController;
use App\Http\Controllers\ToolApiController;
use App\Http\Controllers\CaseStudyController;
use Spatie\ResponseCache\Middlewares\CacheResponse;
use Spatie\ResponseCache\Middlewares\DoNotCacheResponse;

// Redirect 301 (config/redirects.php) dimuat paling awal supaya menang atas route generik di bawah.
require __DIR__ . '/redirects.php';

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/layanan', [HomeController::class, 'model'])->name('layanan');
Route::get('/layanan/{slug_produk}', [HomeController::class, 'modelDetail'])->name('layanan.detail');
Route::get('/about-us', [HomeController::class, 'aboutUs'])->name('about');
Route::get('/klien-kami', [HomeController::class, 'clients'])->name('clients');
// Studi kasus per klien didaftarkan lewat config/case-studies.php, dilayani route generik ini.
// Harus tetap di bawah /klien-kami eksplisit di atas supaya tidak menimpanya.
Route::get('/klien-kami/{slug}', [CaseStudyController::class, 'show'])->name('clients.case-study');
Route::get('/informasi-penting', [HomeController::class, 'informasiPenting'])->name('informasi-penting');
Route::get('/galeri', [HomeController::class, 'gallery'])->name('galeri');
Route::get('/contact-us', [HomeController::class, 'contactUs'])->name('contact');
Route::get('/pricelist', [HomeController::class, 'pricelist'])->name('pricelist');
Route::get('/pricelist-pdf', [HomeController::class, 'pricelistPdf'])
    ->name('pricelist.pdf')
    ->middleware(DoNotCacheResponse::class); // <- ini
Route::get('/testimonial', [HomeController::class, 'testimonial'])->name('testimonial');
Route::get('/terms-conditions', [HomeController::class, 'terms'])->name('terms');
Route::get('/privacy-policy', [HomeController::class, 'privacy'])->name('privacy');
Route::get('/license-info', [HomeController::class, 'license'])->name('license-info');
Route::get('/tools', [HomeController::class, 'tools'])->name('tools');
//SITEMAP
// Menulis file ke root domain, jadi hanya bisa dipicu saat login atau dengan ?key=SITEMAP_REGEN_KEY
// (lihat SitemapController::authorizeRegeneration) dan dibatasi 3 kali per menit per IP.
Route::get('/sitemap', [SitemapController::class, 'generate'])->name('sitemap')
    ->middleware(['throttle:3,1', DoNotCacheResponse::class]);
// Regenerate llms.txt (llmstxt.org) — hasil disimpan ke root domain, sama pola dengan /sitemap.
Route::get('/llms', [SitemapController::class, 'generateLlmsTxt'])->name('llms')
    ->middleware(['throttle:3,1', DoNotCacheResponse::class]);

// Login /admin lewat Google (hanya email di config/admin.php). Lihat App\Http\Controllers\Auth\AdminGoogleController.
Route::prefix('admin/oauth/google')->middleware(['throttle:20,1', DoNotCacheResponse::class])->group(function () {
    Route::get('redirect', [AdminGoogleController::class, 'redirect'])->name('admin.oauth.google');
    Route::get('callback', [AdminGoogleController::class, 'callback'])->name('admin.oauth.google.callback');
});

// Admin Custom Panel Azolatekno (Non-Filament)
Route::prefix('admin')->middleware(['web', DoNotCacheResponse::class])->group(function () {
    Route::get('/login', [AdminAuthController::class, 'login'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'authenticate'])->name('admin.login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    Route::middleware(['admin'])->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

        // Layanan (Produk)
        Route::get('/layanan', [AdminLayananController::class, 'index'])->name('admin.layanan.index');
        Route::get('/layanan/create', [AdminLayananController::class, 'create'])->name('admin.layanan.create');
        Route::post('/layanan', [AdminLayananController::class, 'store'])->name('admin.layanan.store');
        Route::get('/layanan/{id}/edit', [AdminLayananController::class, 'edit'])->name('admin.layanan.edit');
        Route::put('/layanan/{id}', [AdminLayananController::class, 'update'])->name('admin.layanan.update');
        Route::delete('/layanan/{id}', [AdminLayananController::class, 'destroy'])->name('admin.layanan.destroy');
        Route::post('/layanan/{id}/toggle-status', [AdminLayananController::class, 'toggleStatus'])->name('admin.layanan.toggle-status');

        // Custom Content (Halaman Layanan / SEO)
        Route::get('/custom-content', [AdminCustomContentController::class, 'index'])->name('admin.custom-content.index');
        Route::get('/custom-content/create', [AdminCustomContentController::class, 'create'])->name('admin.custom-content.create');
        Route::post('/custom-content', [AdminCustomContentController::class, 'store'])->name('admin.custom-content.store');
        Route::get('/custom-content/{id}/edit', [AdminCustomContentController::class, 'edit'])->name('admin.custom-content.edit');
        Route::put('/custom-content/{id}', [AdminCustomContentController::class, 'update'])->name('admin.custom-content.update');
        Route::delete('/custom-content/{id}', [AdminCustomContentController::class, 'destroy'])->name('admin.custom-content.destroy');

        // Konten Statis
        Route::get('/konten', [AdminKontenController::class, 'index'])->name('admin.konten.index');
        Route::get('/konten/create', [AdminKontenController::class, 'create'])->name('admin.konten.create');
        Route::post('/konten', [AdminKontenController::class, 'store'])->name('admin.konten.store');
        Route::get('/konten/{id}/edit', [AdminKontenController::class, 'edit'])->name('admin.konten.edit');
        Route::put('/konten/{id}', [AdminKontenController::class, 'update'])->name('admin.konten.update');
        Route::delete('/konten/{id}', [AdminKontenController::class, 'destroy'])->name('admin.konten.destroy');

        // Galeri
        Route::get('/galeri-admin', [AdminGaleriController::class, 'index'])->name('admin.galeri.index');
        Route::post('/galeri-admin', [AdminGaleriController::class, 'store'])->name('admin.galeri.store');
        Route::post('/galeri-admin/delete', [AdminGaleriController::class, 'destroy'])->name('admin.galeri.destroy');
        Route::get('/galeri-admin/api-list', [AdminGaleriController::class, 'apiList'])->name('admin.galeri.api-list');

        // Generator (Sitemap, LLMs, LLMs-full, Cache)
        Route::get('/generator', [AdminGeneratorController::class, 'index'])->name('admin.generator.index');
        Route::post('/generator/sitemap', [AdminGeneratorController::class, 'generateSitemap'])->name('admin.generator.sitemap');
        Route::post('/generator/llms', [AdminGeneratorController::class, 'generateLlms'])->name('admin.generator.llms');
        Route::post('/generator/all', [AdminGeneratorController::class, 'generateAll'])->name('admin.generator.all');
        Route::post('/generator/clear-cache', [AdminGeneratorController::class, 'clearCache'])->name('admin.generator.clear-cache');

        // Manajemen Afiliasi (Admin)
        Route::get('/affiliate', [AdminAffiliateController::class, 'index'])->name('admin.affiliate.index');
        Route::get('/affiliate/{id}', [AdminAffiliateController::class, 'show'])->name('admin.affiliate.show');
        Route::post('/affiliate/commissions', [AdminAffiliateController::class, 'storeCommission'])->name('admin.affiliate.commission.store');
        Route::get('/affiliate-withdrawals', [AdminAffiliateController::class, 'withdrawals'])->name('admin.affiliate.withdrawals');
        Route::post('/affiliate-withdrawals/{id}/approve', [AdminAffiliateController::class, 'approveWithdrawal'])->name('admin.affiliate.withdrawals.approve');
        Route::post('/affiliate-withdrawals/{id}/reject', [AdminAffiliateController::class, 'rejectWithdrawal'])->name('admin.affiliate.withdrawals.reject');
    });
});

// Program Afiliasi Azolatekno (Public & Dashboard Mitra)
Route::get('/affiliate', [AffiliateDashboardController::class, 'landing'])->name('affiliate.landing');
Route::get('/affiliate/auth/google', [AffiliateAuthController::class, 'redirectGoogle'])->name('affiliate.auth.google');
Route::get('/affiliate/auth/google/callback', [AffiliateAuthController::class, 'callbackGoogle'])->name('affiliate.auth.google.callback');
Route::post('/affiliate/logout', [AffiliateAuthController::class, 'logout'])->name('affiliate.logout');

Route::middleware(['affiliate.auth', DoNotCacheResponse::class])->prefix('affiliate')->group(function () {
    Route::get('/dashboard', [AffiliateDashboardController::class, 'dashboard'])->name('affiliate.dashboard');
    Route::post('/profile', [AffiliateDashboardController::class, 'updateProfile'])->name('affiliate.profile.update');
    Route::post('/withdraw', [AffiliateDashboardController::class, 'requestWithdrawal'])->name('affiliate.withdraw');
});

Route::get('/tools/invoice-generator-online-gratis-pdf', [HomeController::class, 'indexInvoice'])
    ->name('invoice.index')
    ->middleware(DoNotCacheResponse::class); // form CSRF token — jangan di-cache, lihat catatan struk.index

Route::post('/tools/invoice-generator-online-gratis-pdf', [HomeController::class, 'generateInvoice'])->name('invoice.generate');
Route::get('/tools/hpp-calculator-online', [HomeController::class, 'indexHpp'])
    ->name('hpp.index')
    ->middleware(DoNotCacheResponse::class); // form CSRF token — jangan di-cache, lihat catatan struk.index
Route::post('/tools/hpp-calculator-online', [HomeController::class, 'calculateHpp'])->name('hpp.calculate');


// Route::get('/tools/quotation-penawaran-harga-online-gratis', function () {
//     return 'sukses';
// })->name('quotation.index');
Route::get('/tools/quotation-penawaran-harga-online-gratis', [HomeController::class, 'indexPenawaran'])
    ->name('quotation.index')
    ->middleware(DoNotCacheResponse::class); // form CSRF token — jangan di-cache, lihat catatan struk.index
Route::post('/tools/quotation-penawaran-harga-online-gratis', [HomeController::class, 'generatePenawaran'])->name('quotation.generate');

Route::get('/tools/struk-online-generator', [HomeController::class, 'indexStruk'])
    ->name('struk.index')
    ->middleware(DoNotCacheResponse::class); // Halaman ini punya form + token CSRF di meta tag.
    // Kalau di-cache, semua pengunjung dapat HTML yang sama persis termasuk token CSRF
    // milik sesi pengunjung PERTAMA yang me-request halaman ini — pengunjung lain akan
    // gagal submit form (419 Page Expired) karena token di halaman tidak cocok dengan
    // token sesi mereka sendiri. Sudah diverifikasi reproducible sebelum fix ini.
// Generate PDF
Route::post('/tools/struk-online-generator/pdf', [HomeController::class, 'generatePdfStruk'])->name('struk.pdf');
// Print via RawBT (Bluetooth)
Route::post('/tools/struk-online-generator/print', [HomeController::class, 'printRawbt'])->name('struk.print');

// 4 tool baru ini memanggil endpoint /tools/api/* lewat fetch() + token CSRF yang
// dibaca dari meta tag halaman ini sendiri. Kalau HTML halamannya di-cache penuh,
// pengunjung setelah yang pertama akan dapat token CSRF milik sesi pengunjung
// pertama dan panggilan API-nya gagal 419 — sama persis dengan alasan struk/invoice
// di atas tidak di-cache. Jadi keempatnya perlu route eksplisit + DoNotCacheResponse
// sebelum catch-all /tools/{slug} (yang tetap dipakai untuk tools client-side lain).
foreach ([
    'cek-kecepatan-core-web-vitals',
    'cek-teknologi-website',
    'comparator-meta-tag-kompetitor',
    'visualisasi-internal-link-sitemap',
    'cek-keamanan-link',
    'cek-sertifikat-ssl-website',
    'cek-lokasi-info-ip',
    'cari-foto-gratis-unsplash',
    'cek-akses-crawler-ai',
    'ai-readiness-audit',
    'llms-txt-generator-validator',
] as $toolApiSlug) {
    Route::get('/tools/' . $toolApiSlug, function () use ($toolApiSlug) {
        return app(ToolController::class)->show($toolApiSlug);
    })->middleware(DoNotCacheResponse::class)->name('tools.show.' . $toolApiSlug);
}

// Endpoint JSON untuk tools yang butuh proses di server (fetch URL pihak ketiga,
// panggil API pihak ketiga). Semua POST (otomatis tidak ikut full-page cache,
// lihat CacheResponse middleware) dan dibatasi throttle per-IP supaya tidak
// disalahgunakan sebagai open proxy / membengkakkan kuota API pihak ketiga.
Route::post('/tools/api/pagespeed', [ToolApiController::class, 'pagespeed'])
    ->middleware('throttle:tools-api')->name('tools.api.pagespeed');
Route::post('/tools/api/tech-detect', [ToolApiController::class, 'techDetect'])
    ->middleware('throttle:tools-api')->name('tools.api.tech-detect');
Route::post('/tools/api/compare-meta', [ToolApiController::class, 'compareMeta'])
    ->middleware('throttle:tools-api')->name('tools.api.compare-meta');
Route::post('/tools/api/sitemap-graph', [ToolApiController::class, 'sitemapGraph'])
    ->middleware('throttle:tools-api')->name('tools.api.sitemap-graph');
Route::post('/tools/api/urlhaus-check', [ToolApiController::class, 'urlhausCheck'])
    ->middleware('throttle:tools-api')->name('tools.api.urlhaus-check');
Route::post('/tools/api/ssl-check', [ToolApiController::class, 'sslCheck'])
    ->middleware('throttle:tools-api')->name('tools.api.ssl-check');
Route::post('/tools/api/ip-lookup', [ToolApiController::class, 'ipLookup'])
    ->middleware('throttle:tools-api')->name('tools.api.ip-lookup');
Route::post('/tools/api/unsplash-search', [ToolApiController::class, 'unsplashSearch'])
    ->middleware('throttle:tools-api')->name('tools.api.unsplash-search');
Route::post('/tools/api/ai-crawler-check', [ToolApiController::class, 'aiCrawlerCheck'])
    ->middleware('throttle:tools-api')->name('tools.api.ai-crawler-check');
Route::post('/tools/api/ai-readiness', [ToolApiController::class, 'aiReadinessAudit'])
    ->middleware('throttle:tools-api')->name('tools.api.ai-readiness');
Route::post('/tools/api/llms-fetch', [ToolApiController::class, 'llmsFetch'])
    ->middleware('throttle:tools-api')->name('tools.api.llms-fetch');

// Tools baru (SEO/AIO/Social Media/Branding/Bisnis) didaftarkan lewat config/tools.php,
// dilayani satu route generik ini — tanpa form submit/CSRF sehingga aman di-cache penuh.
// Harus tetap di bawah route /tools/... eksplisit di atas supaya tidak menimpanya.
Route::get('/tools/{slug}', [ToolController::class, 'show'])->name('tools.show');


Route::get('/{slug_content}', [HomeController::class, 'customPage'])
    ->where('slug_content', '^(?!admin|filament|layanan|artikel|affiliate|about-us|contact-us|testimonial|terms-conditions|privacy-policy|return-policy|license-info|sitemap|llms|tools|klien-kami|informasi-penting|galeri|sitemap).*$')
    ->name('custom');