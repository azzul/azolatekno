<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('custom_content', function (Blueprint $table) {
            $table->json('gallery')->nullable()->after('faq');
        });
    }

    public function down(): void
    {
        Schema::table('custom_content', function (Blueprint $table) {
            $table->dropColumn('gallery');
        });
    }
};
