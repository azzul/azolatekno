<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\SitemapController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminGeneratorController extends Controller
{
    public function index(): View
    {
        $sitemapFile = public_web_path('sitemap.xml');
        $llmsFile = public_web_path('llms.txt');
        $llmsFullFile = public_web_path('llms-full.txt');

        $sitemapInfo = [
            'exists' => File::exists($sitemapFile),
            'modified' => File::exists($sitemapFile) ? date('d M Y, H:i:s', File::lastModified($sitemapFile)) : 'Belum dibuat',
            'size' => File::exists($sitemapFile) ? round(File::size($sitemapFile) / 1024, 1) . ' KB' : '0 KB',
            'url' => url('/sitemap.xml'),
            'preview' => File::exists($sitemapFile) ? Str::limit(File::get($sitemapFile), 1000) : '',
        ];

        $llmsInfo = [
            'exists' => File::exists($llmsFile),
            'modified' => File::exists($llmsFile) ? date('d M Y, H:i:s', File::lastModified($llmsFile)) : 'Belum dibuat',
            'size' => File::exists($llmsFile) ? round(File::size($llmsFile) / 1024, 1) . ' KB' : '0 KB',
            'url' => url('/llms.txt'),
            'preview' => File::exists($llmsFile) ? Str::limit(File::get($llmsFile), 1000) : '',
        ];

        $llmsFullInfo = [
            'exists' => File::exists($llmsFullFile),
            'modified' => File::exists($llmsFullFile) ? date('d M Y, H:i:s', File::lastModified($llmsFullFile)) : 'Belum dibuat',
            'size' => File::exists($llmsFullFile) ? round(File::size($llmsFullFile) / 1024, 1) . ' KB' : '0 KB',
            'url' => url('/llms-full.txt'),
            'preview' => File::exists($llmsFullFile) ? Str::limit(File::get($llmsFullFile), 1000) : '',
        ];

        return view('admin.generator.index', compact('sitemapInfo', 'llmsInfo', 'llmsFullInfo'));
    }

    public function generateSitemap(Request $request): RedirectResponse
    {
        try {
            $controller = app(SitemapController::class);
            $response = $controller->generate();

            return redirect()->route('admin.generator.index')->with('success', 'Sitemap XML berhasil diperbarui dan disimpan ke sitemap.xml.');
        } catch (\Throwable $e) {
            return redirect()->route('admin.generator.index')->with('error', 'Gagal memperbarui sitemap: ' . $e->getMessage());
        }
    }

    public function generateLlms(Request $request): RedirectResponse
    {
        try {
            $controller = app(SitemapController::class);
            $response = $controller->generateLlmsTxt();

            return redirect()->route('admin.generator.index')->with('success', 'File llms.txt dan llms-full.txt berhasil diperbarui untuk AI crawler.');
        } catch (\Throwable $e) {
            return redirect()->route('admin.generator.index')->with('error', 'Gagal memperbarui llms.txt: ' . $e->getMessage());
        }
    }

    public function generateAll(Request $request): RedirectResponse
    {
        try {
            $controller = app(SitemapController::class);
            $controller->generate();
            $controller->generateLlmsTxt();

            $this->clearAllCache();

            return redirect()->route('admin.generator.index')->with('success', 'Semua aset (sitemap.xml, llms.txt, llms-full.txt) & cache website berhasil diperbarui.');
        } catch (\Throwable $e) {
            return redirect()->route('admin.generator.index')->with('error', 'Gagal memperbarui: ' . $e->getMessage());
        }
    }

    public function clearCache(Request $request): RedirectResponse
    {
        try {
            $this->clearAllCache();

            return redirect()->route('admin.generator.index')->with('success', 'Seluruh cache website (CacheResponse, Views, Routes, Application) berhasil dibersihkan.');
        } catch (\Throwable $e) {
            return redirect()->route('admin.generator.index')->with('error', 'Gagal membersihkan cache: ' . $e->getMessage());
        }
    }

    protected function clearAllCache(): void
    {
        Cache::flush();
        try {
            Artisan::call('view:clear');
            Artisan::call('route:clear');
        } catch (\Throwable $e) {
            // Abaikan jika tidak diizinkan di beberapa environment
        }
    }
}
