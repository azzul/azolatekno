<?php

namespace App\Http\Controllers;

use App\Models\CaseStudy;
use App\Models\CustomContent;
use App\Models\MetaTag;
use App\Models\Produk;
use Illuminate\Support\Facades\Cache;

class CaseStudyController extends Controller
{
    /**
     * Render halaman studi kasus klien berdasarkan database case_studies
     * (dengan fallback ke config/case-studies.php).
     */
    public function show(string $slug)
    {
        $caseModel = CaseStudy::where('slug', $slug)->where('is_active', true)->first();

        if ($caseModel) {
            $case = $caseModel->toArray();
        } else {
            $case = collect(config('case-studies'))->firstWhere('slug', $slug);
        }

        if (! $case) {
            abort(404);
        }

        $meta = new MetaTag($case['meta'] ?? []);

        $footerCategory = Cache::remember('footerCategory', 30 * 60, function () {
            return Produk::select('nama_produk', 'slug_produk')
                ->where('is_available', 'Y')
                ->get();
        });

        $customHead = Cache::remember('customHead', 30 * 60, function () {
            return CustomContent::select('page_name', 'slug_content')->get();
        });

        return view('case-study', compact('case', 'meta', 'footerCategory', 'customHead'));
    }
}
