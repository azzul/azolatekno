<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('custom_content', function (Blueprint $table) {
            if (! Schema::hasColumn('custom_content', 'keyword_utama')) {
                $table->string('keyword_utama', 190)->nullable()->after('keyword');
            }
            if (! Schema::hasColumn('custom_content', 'keyword_sampingan')) {
                $table->text('keyword_sampingan')->nullable()->after('keyword_utama');
            }
            if (! Schema::hasColumn('custom_content', 'tampilkan_daftar_isi')) {
                $table->boolean('tampilkan_daftar_isi')->default(true)->after('keyword_sampingan');
            }
            if (! Schema::hasColumn('custom_content', 'faq')) {
                $table->longText('faq')->nullable()->after('tampilkan_daftar_isi');
            }
        });

        // Isi awal dari kolom keyword lama: kata pertama jadi keyword utama, sisanya keyword sampingan.
        DB::statement("UPDATE custom_content SET
            keyword_utama = TRIM(SUBSTRING_INDEX(keyword, ',', 1)),
            keyword_sampingan = NULLIF(TRIM(SUBSTRING(keyword, LENGTH(SUBSTRING_INDEX(keyword, ',', 1)) + 2)), '')
            WHERE keyword_utama IS NULL AND keyword IS NOT NULL AND keyword <> ''");
    }

    public function down(): void
    {
        Schema::table('custom_content', function (Blueprint $table) {
            $table->dropColumn(['keyword_utama', 'keyword_sampingan', 'tampilkan_daftar_isi', 'faq']);
        });
    }
};
