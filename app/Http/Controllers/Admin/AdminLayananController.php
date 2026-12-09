<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Harga;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminLayananController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->get('q', ''));
        $kategori = $request->get('kategori');

        $query = Produk::with(['kategori', 'harga']);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%")
                  ->orWhere('kode_produk', 'like', "%{$search}%")
                  ->orWhere('slug_produk', 'like', "%{$search}%")
                  ->orWhere('keyword', 'like', "%{$search}%");
            });
        }

        if ($kategori) {
            $query->where('id_kategori', $kategori);
        }

        $layananList = $query->orderBy('is_available', 'desc')
                             ->orderByDesc('updated_at')
                             ->paginate(15)
                             ->withQueryString();

        $kategoris = Kategori::all();

        return view('admin.layanan.index', compact('layananList', 'kategoris', 'search', 'kategori'));
    }

    public function create(): View
    {
        $kategoris = Kategori::all();
        $layanan = new Produk();
        $hargaMin = 0;

        return view('admin.layanan.create', compact('kategoris', 'layanan', 'hargaMin'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama_produk' => ['required', 'max:255'],
            'slug_produk' => ['required', 'max:255', 'unique:produk,slug_produk'],
            'id_kategori' => ['nullable', 'integer'],
            'image_file' => ['nullable', 'file', 'max:5120'],
            'image_produk' => ['nullable', 'string'],
            'harga' => ['nullable', 'numeric', 'min:0'],
        ]);

        $imageProduk = $request->input('image_produk', '');

        // Jika upload file gambar baru untuk image utama
        if ($request->hasFile('image_file') && $request->file('image_file')->isValid()) {
            $file = $request->file('image_file');
            $ext = strtolower($file->getClientOriginalExtension()) ?: 'jpg';
            $filename = Str::slug($request->nama_produk) . '-' . time() . '.' . $ext;
            $destination = public_web_path('img/product');
            if (!File::isDirectory($destination)) {
                File::makeDirectory($destination, 0755, true);
            }
            $file->move($destination, $filename);
            $imageProduk = $filename;
        }

        // Generate kode produk jika kosong
        $kodeProduk = trim((string) $request->input('kode_produk', ''));
        if ($kodeProduk === '') {
            $kodeProduk = 'SRV-' . strtoupper(Str::random(6));
        }

        // Proses gallery terkait
        $gallery = $this->parseGalleryInput($request);

        $spesifikasi = (string) ($request->input('spesifikasi') ?? '');
        $shortDesc = (string) ($request->input('short_desc') ?? Str::limit(trim(strip_tags($spesifikasi)), 115, ''));

        $produk = Produk::create([
            'nama_produk' => Str::limit((string) $request->input('nama_produk'), 120, ''),
            'kode_produk' => Str::limit((string) $kodeProduk, 30, ''),
            'slug_produk' => Str::slug($request->input('slug_produk')),
            'id_kategori' => $request->input('id_kategori') ?: 1,
            'id_brand' => $request->input('id_brand') ?: 1,
            'image_produk' => Str::limit((string) ($imageProduk ?: 'default.jpg'), 50, ''),
            'spesifikasi' => $spesifikasi,
            'short_desc' => Str::limit($shortDesc, 120, ''),
            'long_desc' => (string) ($request->input('long_desc') ?? ''),
            'is_available' => $request->input('is_available', 'Y'),
            'gallery' => $gallery,
            'judul_meta' => Str::limit((string) ($request->input('judul_meta') ?: $request->input('nama_produk') . ' - Azolatekno'), 150, ''),
            'desc_meta' => Str::limit((string) ($request->input('desc_meta') ?: trim(strip_tags($spesifikasi))), 250, ''),
            'keyword' => (string) ($request->input('keyword') ?? ''),
        ]);

        // Simpan harga jika diisi
        if ($request->filled('harga')) {
            $existingHarga = Harga::where('kode_produk', $kodeProduk)->first();
            if ($existingHarga) {
                $existingHarga->update([
                    'harga' => (float) $request->input('harga'),
                    'diskon' => (float) ($request->input('diskon') ?? $existingHarga->diskon ?? 0),
                ]);
            } else {
                Harga::create([
                    'kode_produk' => $kodeProduk,
                    'kode_jharga' => 'UMUM',
                    'harga' => (float) $request->input('harga'),
                    'diskon' => (float) ($request->input('diskon') ?? 0),
                ]);
            }
        }

        $this->flushLayananCache($produk->slug_produk);

        return redirect()->route('admin.layanan.index')->with('success', "Layanan '{$produk->nama_produk}' berhasil ditambahkan.");
    }

    public function edit(int $id): View
    {
        $layanan = Produk::with(['harga'])->findOrFail($id);
        $kategoris = Kategori::all();
        $hargaMin = optional($layanan->harga->first())->harga ?? 0;
        $diskon = optional($layanan->harga->first())->diskon ?? 0;

        return view('admin.layanan.edit', compact('layanan', 'kategoris', 'hargaMin', 'diskon'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $produk = Produk::findOrFail($id);

        $request->validate([
            'nama_produk' => ['required', 'max:255'],
            'slug_produk' => ['required', 'max:255', 'unique:produk,slug_produk,' . $id . ',id_produk'],
            'id_kategori' => ['nullable', 'integer'],
            'image_file' => ['nullable', 'file', 'max:5120'],
            'harga' => ['nullable', 'numeric', 'min:0'],
        ]);

        $imageProduk = $produk->image_produk;

        // Jika upload file gambar baru
        if ($request->hasFile('image_file') && $request->file('image_file')->isValid()) {
            $file = $request->file('image_file');
            $ext = strtolower($file->getClientOriginalExtension()) ?: 'jpg';
            $filename = Str::slug($request->nama_produk) . '-' . time() . '.' . $ext;
            $destination = public_web_path('img/product');
            if (!File::isDirectory($destination)) {
                File::makeDirectory($destination, 0755, true);
            }
            $file->move($destination, $filename);
            $imageProduk = $filename;
        } elseif ($request->filled('image_produk')) {
            $imageProduk = $request->input('image_produk');
        }

        // Proses gallery terkait
        $gallery = $this->parseGalleryInput($request);

        $oldSlug = $produk->slug_produk;

        $spesifikasi = (string) ($request->input('spesifikasi') ?? $produk->spesifikasi ?? '');
        $shortDesc = (string) ($request->input('short_desc') ?? $produk->short_desc ?? Str::limit(trim(strip_tags($spesifikasi)), 115, ''));

        $produk->update([
            'nama_produk' => Str::limit((string) $request->input('nama_produk'), 120, ''),
            'kode_produk' => Str::limit((string) ($request->input('kode_produk') ?: $produk->kode_produk), 30, ''),
            'slug_produk' => Str::slug($request->input('slug_produk')),
            'id_kategori' => $request->input('id_kategori') ?: ($produk->id_kategori ?? 1),
            'image_produk' => Str::limit((string) ($imageProduk ?: $produk->image_produk ?: 'default.jpg'), 50, ''),
            'spesifikasi' => $spesifikasi,
            'short_desc' => Str::limit($shortDesc, 120, ''),
            'long_desc' => (string) ($request->input('long_desc') ?? ''),
            'is_available' => $request->input('is_available', 'Y'),
            'gallery' => $gallery,
            'judul_meta' => Str::limit((string) ($request->input('judul_meta') ?: $request->input('nama_produk') . ' - Azolatekno'), 150, ''),
            'desc_meta' => Str::limit((string) ($request->input('desc_meta') ?: trim(strip_tags($spesifikasi))), 250, ''),
            'keyword' => (string) ($request->input('keyword') ?? $produk->keyword ?? ''),
        ]);

        // Simpan harga
        if ($request->filled('harga')) {
            $existingHarga = Harga::where('kode_produk', $produk->kode_produk)->first();
            if ($existingHarga) {
                $existingHarga->update([
                    'harga' => (float) $request->input('harga'),
                    'diskon' => (float) ($request->input('diskon') ?? $existingHarga->diskon ?? 0),
                ]);
            } else {
                Harga::create([
                    'kode_produk' => $produk->kode_produk,
                    'kode_jharga' => 'UMUM',
                    'harga' => (float) $request->input('harga'),
                    'diskon' => (float) ($request->input('diskon') ?? 0),
                ]);
            }
        }

        $this->flushLayananCache($oldSlug);
        $this->flushLayananCache($produk->slug_produk);

        return redirect()->route('admin.layanan.index')->with('success', "Layanan '{$produk->nama_produk}' berhasil diperbarui.");
    }

    public function destroy(int $id): RedirectResponse
    {
        $produk = Produk::findOrFail($id);
        $nama = $produk->nama_produk;
        $slug = $produk->slug_produk;

        $produk->delete();
        $this->flushLayananCache($slug);

        return redirect()->route('admin.layanan.index')->with('success', "Layanan '{$nama}' berhasil dihapus.");
    }

    public function toggleStatus(int $id): RedirectResponse
    {
        $produk = Produk::findOrFail($id);
        $produk->is_available = ($produk->is_available === 'Y') ? 'N' : 'Y';
        $produk->save();

        $this->flushLayananCache($produk->slug_produk);

        $status = ($produk->is_available === 'Y') ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Status layanan '{$produk->nama_produk}' berhasil {$status}.");
    }

    /**
     * Parsing array gallery dari request POST (termasuk upload gambar langsung ke public/img/gallery jika ada)
     */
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

            // Cek jika ada file yang diunggah untuk baris ini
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

    protected function flushLayananCache(string $slug): void
    {
        Cache::forget("produk-detail_{$slug}");
        Cache::forget("meta2_{$slug}");
        Cache::forget("recomendations_{$slug}");
        Cache::forget('footerCategory');
        Cache::forget('produk_list');
        Cache::forget('produk_index');
        \App\Http\Middleware\CacheResponse::forgetPath('/layanan');
        \App\Http\Middleware\CacheResponse::forgetPath('/layanan/' . $slug);
    }
}
