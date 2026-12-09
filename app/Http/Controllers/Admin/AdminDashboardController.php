<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomContent;
use App\Models\Konten;
use App\Models\Produk;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $totalLayanan = Produk::count();
        $totalCustomContent = CustomContent::count();
        $totalKonten = Konten::count();

        // Hitung total file foto di public_html/img/gallery (atau public/img/gallery)
        $galleryPath = public_web_path('img/gallery');
        $galleryCount = 0;
        if (File::isDirectory($galleryPath)) {
            $galleryCount = count(File::files($galleryPath));
        }

        // Generator status
        $sitemapFile = public_web_path('sitemap.xml');
        $llmsFile = public_web_path('llms.txt');
        $llmsFullFile = public_web_path('llms-full.txt');

        $sitemapStatus = [
            'exists' => File::exists($sitemapFile),
            'modified' => File::exists($sitemapFile) ? date('d M Y, H:i', File::lastModified($sitemapFile)) : '-',
            'size' => File::exists($sitemapFile) ? round(File::size($sitemapFile) / 1024, 1) . ' KB' : '-',
        ];

        $llmsStatus = [
            'exists' => File::exists($llmsFile),
            'modified' => File::exists($llmsFile) ? date('d M Y, H:i', File::lastModified($llmsFile)) : '-',
            'size' => File::exists($llmsFile) ? round(File::size($llmsFile) / 1024, 1) . ' KB' : '-',
        ];

        $llmsFullStatus = [
            'exists' => File::exists($llmsFullFile),
            'modified' => File::exists($llmsFullFile) ? date('d M Y, H:i', File::lastModified($llmsFullFile)) : '-',
            'size' => File::exists($llmsFullFile) ? round(File::size($llmsFullFile) / 1024, 1) . ' KB' : '-',
        ];

        // Recent Custom Contents
        $recentCustomContents = CustomContent::select('id_content', 'judul', 'slug_content', 'keyword_utama', 'updated_at', 'gallery')
            ->orderByDesc('updated_at')
            ->take(6)
            ->get();

        // Recent Layanan
        $recentLayanan = Produk::select('id_produk', 'kode_produk', 'nama_produk', 'slug_produk', 'image_produk', 'is_available', 'updated_at', 'gallery')
            ->orderByDesc('updated_at')
            ->take(6)
            ->get();

        return view('admin.dashboard', compact(
            'totalLayanan',
            'totalCustomContent',
            'totalKonten',
            'galleryCount',
            'sitemapStatus',
            'llmsStatus',
            'llmsFullStatus',
            'recentCustomContents',
            'recentLayanan'
        ));
    }
}
