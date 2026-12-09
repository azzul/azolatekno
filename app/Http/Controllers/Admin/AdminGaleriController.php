<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminGaleriController extends Controller
{
    protected string $galleryDir;

    public function __construct()
    {
        $this->galleryDir = public_web_path('img/gallery');
        if (!File::isDirectory($this->galleryDir)) {
            File::makeDirectory($this->galleryDir, 0755, true);
        }
    }

    public function index(Request $request): View
    {
        $search = strtolower(trim((string) $request->get('q', '')));
        $files = $this->getAllGalleryFiles();

        if ($search !== '') {
            $files = array_filter($files, fn ($f) => str_contains(strtolower($f['name']), $search));
        }

        return view('admin.galeri.index', [
            'files' => $files,
            'search' => $search,
            'totalCount' => count($files),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'images' => ['required'],
            'images.*' => ['file', 'max:10240'], // maks 10MB
        ]);

        $uploaded = 0;
        $files = $request->file('images');
        if (!is_array($files)) {
            $files = [$files];
        }

        foreach ($files as $file) {
            if (!$file->isValid()) {
                continue;
            }

            $origName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $origExt = strtolower($file->getClientOriginalExtension());
            if (!in_array($origExt, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'])) {
                $origExt = 'jpg';
            }

            $slug = Str::slug($origName);
            if ($slug === '') {
                $slug = 'galeri-' . time();
            }

            $filename = $slug . '.' . $origExt;
            $counter = 1;
            while (File::exists($this->galleryDir . '/' . $filename)) {
                $filename = $slug . '-' . $counter . '.' . $origExt;
                $counter++;
            }

            $file->move($this->galleryDir, $filename);
            $uploaded++;
        }

        Cache::forget('galleryImages');

        return redirect()->route('admin.galeri.index')->with('success', "Berhasil mengunggah {$uploaded} foto ke Galeri Azolatekno.");
    }

    public function destroy(Request $request): RedirectResponse
    {
        $filename = basename((string) $request->input('filename'));
        $filePath = $this->galleryDir . '/' . $filename;

        if (File::exists($filePath)) {
            File::delete($filePath);
            Cache::forget('galleryImages');

            return redirect()->route('admin.galeri.index')->with('success', "Foto '{$filename}' berhasil dihapus dari galeri.");
        }

        return redirect()->route('admin.galeri.index')->with('error', "Foto tidak ditemukan.");
    }

    /**
     * Endpoint API JSON untuk Modal "Pilih dari Galeri" di Layanan & Custom Content.
     */
    public function apiList(): JsonResponse
    {
        $files = $this->getAllGalleryFiles();

        return response()->json([
            'status' => 'success',
            'data' => array_values($files),
        ]);
    }

    protected function getAllGalleryFiles(): array
    {
        if (!File::isDirectory($this->galleryDir)) {
            return [];
        }

        $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];
        $rawFiles = File::files($this->galleryDir);
        $result = [];

        foreach ($rawFiles as $file) {
            $ext = strtolower($file->getExtension());
            if (!in_array($ext, $allowedExts)) {
                continue;
            }

            $filename = $file->getFilename();
            $result[] = [
                'name' => $filename,
                'path' => 'img/gallery/' . $filename,
                'url' => asset('img/gallery/' . $filename),
                'size' => round($file->getSize() / 1024, 1) . ' KB',
                'modified' => $file->getMTime(),
                'modified_formatted' => date('d M Y, H:i', $file->getMTime()),
            ];
        }

        // Urutkan terbaru dulu
        usort($result, fn ($a, $b) => $b['modified'] <=> $a['modified']);

        return $result;
    }
}
