<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminCustomContentController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->get('q', ''));
        $kategori = $request->get('kategori');

        $query = CustomContent::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('slug_content', 'like', "%{$search}%")
                  ->orWhere('keyword_utama', 'like', "%{$search}%")
                  ->orWhere('short_desc', 'like', "%{$search}%");
            });
        }

        if ($kategori) {
            $query->where('kategori_konten', $kategori);
        }

        $contents = $query->orderByDesc('updated_at')
                          ->paginate(15)
                          ->withQueryString();

        $kategoris = CustomContent::select('kategori_konten')
            ->whereNotNull('kategori_konten')
            ->where('kategori_konten', '!=', '')
            ->distinct()
            ->pluck('kategori_konten');

        return view('admin.custom-content.index', compact('contents', 'kategoris', 'search', 'kategori'));
    }

    public function create(): View
    {
        $content = new CustomContent([
            'tampilkan_daftar_isi' => true,
            'kategori_konten' => 'Jasa Digital',
        ]);
        $faqs = [];
        $gallery = [];

        return view('admin.custom-content.create', compact('content', 'faqs', 'gallery'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'judul' => ['required', 'max:230'],
            'slug_content' => ['required', 'max:210', 'unique:custom_content,slug_content'],
            'short_desc' => ['required', 'max:500'],
            'isi' => ['required'],
        ]);

        $faqs = $this->parseFaqInput($request);
        $gallery = $this->parseGalleryInput($request);

        $customContent = CustomContent::create([
            'judul' => $request->input('judul'),
            'page_name' => $request->input('page_name') ?: $request->input('judul'),
            'slug_content' => Str::slug($request->input('slug_content')),
            'short_desc' => $request->input('short_desc'),
            'isi' => $request->input('isi'),
            'keyword_utama' => $request->input('keyword_utama'),
            'keyword_sampingan' => $request->input('keyword_sampingan'),
            'keyword' => $request->input('keyword_utama') ?: $request->input('judul'),
            'tampilkan_daftar_isi' => $request->boolean('tampilkan_daftar_isi', true),
            'faq' => $faqs,
            'gallery' => $gallery,
            'kategori_konten' => $request->input('kategori_konten', 'Jasa Digital'),
            'is_product' => $request->input('is_product', 'Y'),
        ]);

        $this->flushContentCache($customContent->slug_content);

        return redirect()->route('admin.custom-content.index')->with('success', "Halaman SEO '{$customContent->judul}' berhasil dibuat.");
    }

    public function edit(int $id): View
    {
        $content = CustomContent::findOrFail($id);
        $faqs = is_array($content->faq) ? $content->faq : (json_decode($content->faq, true) ?? []);
        $gallery = is_array($content->gallery) ? $content->gallery : (json_decode($content->gallery, true) ?? []);

        return view('admin.custom-content.edit', compact('content', 'faqs', 'gallery'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $content = CustomContent::findOrFail($id);

        $request->validate([
            'judul' => ['required', 'max:230'],
            'slug_content' => ['required', 'max:210', 'unique:custom_content,slug_content,' . $id . ',id_content'],
            'short_desc' => ['required', 'max:500'],
            'isi' => ['required'],
        ]);

        $faqs = $this->parseFaqInput($request);
        $gallery = $this->parseGalleryInput($request);

        $oldSlug = $content->slug_content;

        $content->update([
            'judul' => $request->input('judul'),
            'page_name' => $request->input('page_name') ?: $request->input('judul'),
            'slug_content' => Str::slug($request->input('slug_content')),
            'short_desc' => $request->input('short_desc'),
            'isi' => $request->input('isi'),
            'keyword_utama' => $request->input('keyword_utama'),
            'keyword_sampingan' => $request->input('keyword_sampingan'),
            'keyword' => $request->input('keyword_utama') ?: $request->input('judul'),
            'tampilkan_daftar_isi' => $request->boolean('tampilkan_daftar_isi', true),
            'faq' => $faqs,
            'gallery' => $gallery,
            'kategori_konten' => $request->input('kategori_konten', 'Jasa Digital'),
            'is_product' => $request->input('is_product', 'Y'),
        ]);

        $this->flushContentCache($oldSlug);
        $this->flushContentCache($content->slug_content);

        return redirect()->route('admin.custom-content.index')->with('success', "Halaman SEO '{$content->judul}' berhasil diperbarui.");
    }

    public function destroy(int $id): RedirectResponse
    {
        $content = CustomContent::findOrFail($id);
        $judul = $content->judul;
        $slug = $content->slug_content;

        $content->delete();
        $this->flushContentCache($slug);

        return redirect()->route('admin.custom-content.index')->with('success', "Halaman SEO '{$judul}' berhasil dihapus.");
    }

    protected function parseFaqInput(Request $request): array
    {
        $rawFaqs = $request->input('faq', []);
        if (!is_array($rawFaqs)) {
            return [];
        }

        $result = [];
        foreach ($rawFaqs as $f) {
            $pertanyaan = trim((string) ($f['pertanyaan'] ?? ''));
            $jawaban = trim((string) ($f['jawaban'] ?? ''));
            if ($pertanyaan !== '' && $jawaban !== '') {
                $result[] = [
                    'pertanyaan' => $pertanyaan,
                    'jawaban' => $jawaban,
                ];
            }
        }

        return $result;
    }

    protected function parseGalleryInput(Request $request): array
    {
        $galleryItems = $request->input('gallery', []);
        if (!is_array($galleryItems)) {
            return [];
        }

        $result = [];
        $files = $request->file('gallery_files', []);

        foreach ($galleryItems as $index => $item) {
            $imagePath = trim((string) ($item['image'] ?? ''));
            $caption = trim((string) ($item['caption'] ?? ''));
            $alt = trim((string) ($item['alt'] ?? ''));

            // Cek jika upload file baru di baris ini
            if (isset($files[$index]['image']) && $files[$index]['image']->isValid()) {
                $file = $files[$index]['image'];
                $ext = strtolower($file->getClientOriginalExtension()) ?: 'jpg';
                $cleanName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'galeri-' . time();
                $filename = $cleanName . '-' . time() . '.' . $ext;

                $destination = public_web_path('img/gallery');
                if (!File::isDirectory($destination)) {
                    File::makeDirectory($destination, 0755, true);
                }
                $file->move($destination, $filename);
                $imagePath = 'img/gallery/' . $filename;
            }

            if ($imagePath !== '') {
                $result[] = [
                    'image' => $imagePath,
                    'caption' => $caption,
                    'alt' => $alt,
                ];
            }
        }

        return $result;
    }

    protected function flushContentCache(string $slug): void
    {
        Cache::forget("meta_{$slug}");
        Cache::forget("konten2_{$slug}");
        Cache::forget('customHead');
        Cache::forget('informasiPentingList');
        \App\Http\Middleware\CacheResponse::forgetPath('/' . $slug);
    }
}
