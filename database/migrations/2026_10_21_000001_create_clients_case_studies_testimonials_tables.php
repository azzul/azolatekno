<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('sector');
            $table->string('logo')->nullable();
            $table->text('description');
            $table->string('website')->nullable();
            $table->string('slug')->nullable()->index();
            $table->integer('order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('case_studies', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('sector')->nullable();
            $table->string('city')->nullable();
            $table->string('website')->nullable();
            $table->string('logo')->nullable();
            $table->text('hero_subtitle')->nullable();
            $table->json('services')->nullable();
            $table->json('related_products')->nullable();
            $table->json('meta')->nullable();
            $table->json('challenge')->nullable();
            $table->text('solution_intro')->nullable();
            $table->json('solution_points')->nullable();
            $table->json('results')->nullable();
            $table->json('faqs')->nullable();
            $table->integer('order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('context')->nullable();
            $table->text('quote');
            $table->unsignedTinyInteger('rating')->default(5);
            $table->string('avatar')->nullable();
            $table->integer('order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('case_studies');
        Schema::dropIfExists('clients');
    }
};
