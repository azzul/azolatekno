<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class CustomContent extends Model
{
    use HasFactory;

    protected $table = 'custom_content';
    protected $primaryKey = 'id_content';
    public $timestamps = true;
    
    protected $fillable = [
        'judul',
        'page_name',
        'slug_content',
        'short_desc',
        'isi',
        'keyword',
        'keyword_utama',
        'keyword_sampingan',
        'tampilkan_daftar_isi',
        'faq',
        'gallery',
        'kategori_konten',
        'img_content',
        'img_medium',
        'img_small',
        'is_product',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'faq' => 'array',
        'gallery' => 'array',
        'tampilkan_daftar_isi' => 'boolean',
    ];

    protected static function booted(): void
    {
        // Setelah diedit di admin, buang cache meta dan cache halaman penuh agar perubahan langsung tampil.
        $flush = function (self $content) {
            Cache::forget("meta_{$content->slug_content}");
            Cache::forget("konten2_{$content->slug_content}");
            \App\Http\Middleware\CacheResponse::forgetPath('/' . $content->slug_content);
        };
        static::saved($flush);
        static::deleted($flush);
    }

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
}
