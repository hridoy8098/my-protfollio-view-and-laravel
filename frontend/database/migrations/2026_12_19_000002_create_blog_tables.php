<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blog_categories', function (Blueprint $table) {
            $table->id();
            $table->string('value', 80)->unique();
            $table->string('label', 100);
            $table->string('icon', 80)->default('bi-journal-text');
            $table->unsignedInteger('position')->default(0)->index();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('blog_posts', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 200)->unique();
            $table->string('title', 240);
            $table->text('excerpt')->nullable();
            $table->foreignId('blog_category_id')->constrained('blog_categories')->restrictOnDelete();
            $table->json('tags')->nullable();
            $table->string('cover', 500)->nullable();
            $table->string('author', 120)->default('Hridoy Hussain');
            $table->date('published_at')->nullable();
            $table->unsignedSmallInteger('read_time')->default(5);
            $table->unsignedInteger('views')->default(0)->index();
            $table->json('rating_distribution')->nullable();
            $table->json('sections')->nullable();
            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_published')->default(true)->index();
            $table->unsignedInteger('position')->default(0)->index();
            $table->timestamps();
        });

        Schema::create('blog_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blog_post_id')->constrained('blog_posts')->cascadeOnDelete();
            $table->string('name', 80);
            $table->text('text');
            $table->unsignedTinyInteger('rating')->nullable();
            $table->string('visitor_token', 100)->nullable()->index();
            $table->boolean('is_seed')->default(false);
            $table->boolean('is_approved')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('blog_ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blog_post_id')->constrained('blog_posts')->cascadeOnDelete();
            $table->string('visitor_token', 100);
            $table->unsignedTinyInteger('rating');
            $table->timestamps();

            $table->unique(['blog_post_id', 'visitor_token']);
        });

        Schema::create('blog_post_views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blog_post_id')->constrained('blog_posts')->cascadeOnDelete();
            $table->string('visitor_token', 100);
            $table->timestamps();

            $table->unique(['blog_post_id', 'visitor_token']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_post_views');
        Schema::dropIfExists('blog_ratings');
        Schema::dropIfExists('blog_comments');
        Schema::dropIfExists('blog_posts');
        Schema::dropIfExists('blog_categories');
    }
};
