<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('role');
            $table->json('typed_items')->nullable();
            $table->text('subtitle')->nullable();
            $table->string('cv_url', 500)->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('city')->nullable();
            $table->string('degree')->nullable();
            $table->string('availability')->nullable();
            $table->string('github_handle')->nullable();
            $table->string('github_url', 500)->nullable();
            $table->string('linkedin_handle')->nullable();
            $table->string('linkedin_url', 500)->nullable();
            $table->string('photo_url', 500)->nullable();
            $table->string('avatar_url', 500)->nullable();
            $table->string('hero_bg_url', 500)->nullable();
            $table->string('about_headline')->nullable();
            $table->text('about_intro')->nullable();
            $table->json('about_body')->nullable();
            $table->text('resume_summary')->nullable();
            $table->json('resume_bullets')->nullable();
            $table->json('facts')->nullable();
            $table->timestamps();
        });

        Schema::create('nav_items', function (Blueprint $table) {
            $table->id();
            $table->string('section_id', 60)->unique();
            $table->string('label', 80);
            $table->string('icon', 80)->default('bi-circle');
            $table->unsignedInteger('position')->default(0)->index();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('social_links', function (Blueprint $table) {
            $table->id();
            $table->string('label', 80);
            $table->string('icon', 80)->default('bi-link-45deg');
            $table->string('url', 500);
            $table->unsignedInteger('position')->default(0)->index();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('skill_categories', function (Blueprint $table) {
            $table->id();
            $table->string('label', 100);
            $table->string('icon', 80)->default('bi-stars');
            $table->unsignedInteger('position')->default(0)->index();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('skills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('skill_category_id')->constrained('skill_categories')->cascadeOnDelete();
            $table->string('name', 120);
            $table->string('icon', 80)->default('bi-circle');
            $table->unsignedInteger('position')->default(0)->index();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('icon', 80)->default('bi-briefcase');
            $table->string('title', 160);
            $table->text('description');
            $table->json('points')->nullable();
            $table->unsignedInteger('position')->default(0)->index();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('portfolio_categories', function (Blueprint $table) {
            $table->id();
            $table->string('value', 80)->unique();
            $table->string('label', 100);
            $table->unsignedInteger('position')->default(0)->index();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('portfolio_items', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 160)->unique();
            $table->string('title', 200);
            $table->text('description');
            $table->string('image', 500)->nullable();
            $table->json('screenshots')->nullable();
            $table->json('technologies')->nullable();
            $table->string('live_url', 500)->nullable();
            $table->string('github_url', 500)->nullable();
            $table->string('detail_category')->nullable();
            $table->string('detail_client')->nullable();
            $table->string('detail_date')->nullable();
            $table->string('detail_status')->nullable();
            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_published')->default(true)->index();
            $table->unsignedInteger('position')->default(0)->index();
            $table->timestamps();
        });

        Schema::create('portfolio_item_category', function (Blueprint $table) {
            $table->foreignId('portfolio_item_id')->constrained('portfolio_items')->cascadeOnDelete();
            $table->foreignId('portfolio_category_id')->constrained('portfolio_categories')->cascadeOnDelete();
            $table->primary(['portfolio_item_id', 'portfolio_category_id']);
        });

        Schema::create('portfolio_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('portfolio_item_id')->constrained('portfolio_items')->cascadeOnDelete();
            $table->string('section_key', 100);
            $table->string('title', 160);
            $table->string('icon', 80)->default('bi-collection');
            $table->json('items')->nullable();
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();
        });

        Schema::create('education', function (Blueprint $table) {
            $table->id();
            $table->string('degree', 200);
            $table->string('institution', 200);
            $table->text('description')->nullable();
            $table->unsignedInteger('position')->default(0)->index();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('experience', function (Blueprint $table) {
            $table->id();
            $table->string('role', 200);
            $table->string('organization', 200);
            $table->string('period', 80)->nullable();
            $table->json('responsibilities')->nullable();
            $table->text('description')->nullable();
            $table->unsignedInteger('position')->default(0)->index();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('experience');
        Schema::dropIfExists('education');
        Schema::dropIfExists('portfolio_sections');
        Schema::dropIfExists('portfolio_item_category');
        Schema::dropIfExists('portfolio_items');
        Schema::dropIfExists('portfolio_categories');
        Schema::dropIfExists('services');
        Schema::dropIfExists('skills');
        Schema::dropIfExists('skill_categories');
        Schema::dropIfExists('social_links');
        Schema::dropIfExists('nav_items');
        Schema::dropIfExists('profiles');
    }
};
