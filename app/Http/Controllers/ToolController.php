<?php

namespace App\Http\Controllers;

use App\Models\CustomContent;
use App\Models\MetaTag;
use App\Models\Produk;
use Illuminate\Support\Facades\Cache;

class ToolController extends Controller
{
    /**
     * Render halaman tool baru berdasarkan registry config/tools.php.
     * Menambah tool baru cukup: tambah entri di config/tools.php + buat view
     * resources/views/tools/{slug}.blade.php — route & controller ini otomatis melayaninya.
     */
    public function show(string $slug)
    {
        $tool = collect(config('tools.items'))->firstWhere('slug', $slug);

        if (! $tool || empty($tool['meta']) || ! view()->exists('tools.' . $slug)) {
            abort(404);
        }

        $meta = new MetaTag($tool['meta']);

        $footerCategory = Cache::remember('footerCategory', 30 * 60, function () {
            return Produk::select('nama_produk', 'slug_produk')
                ->where('is_available', 'Y')
                ->get();
        });

        $customHead = Cache::remember('customHead', 30 * 60, function () {
            return CustomContent::select('page_name', 'slug_content')->get();
        });

        return view('tools.' . $slug, compact('meta', 'footerCategory', 'customHead'));
    }
}
