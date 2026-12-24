<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

/**
 * Import the 100 curated blog articles compiled by blog_content/build_blogs.py
 * into frontend/database/seed-data/blog-import.json.
 *
 * Safe to run repeatedly: categories are matched on `value` and posts on `slug`.
 *
 * @see \App\Models\BlogPost
 * @see \App\Models\BlogCategory
 */
class BlogImportSeeder extends Seeder
{
    public function run(): void
    {
        $data = $this->readJson('blog-import.json');

        // Upsert every category defined in the import payload (11 total).
        $categoryIds = [];
        foreach ($data['categories'] as $category) {
            $model = BlogCategory::query()->updateOrCreate(
                ['value' => $category['value']],
                Arr::only($category, ['label', 'icon', 'position', 'is_published']),
            );
            $categoryIds[$category['value']] = $model->id;
        }

        foreach ($data['posts'] as $post) {
            $categoryId = $categoryIds[$post['category']] ?? null;

            BlogPost::query()->updateOrCreate(
                ['slug' => $post['slug']],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'] ?? $post['meta_description'] ?? '',
                    'blog_category_id' => $categoryId,
                    'tags' => $post['tags'] ?? [],
                    'cover' => $post['cover'] ?? '',
                    'author' => $post['author'] ?? 'Hridoy Hussain',
                    'published_at' => $post['published_at'] ?? null,
                    'read_time' => $post['read_time'] ?? 5,
                    'views' => $post['views'] ?? 0,
                    'rating_distribution' => $post['rating_distribution'] ?? [0, 0, 0, 0, 0],
                    'sections' => $post['sections'] ?? [],
                    'is_featured' => (bool) ($post['is_featured'] ?? false),
                    'is_published' => (bool) ($post['is_published'] ?? true),
                    'position' => $post['position'] ?? 0,
                ],
            );
        }

        $this->command?->info("Imported {$data['meta']['total']} blog posts across "
            . count($data['categories']) . " categories.");
    }

    /**
     * @return array<string, mixed>
     */
    private function readJson(string $file): array
    {
        $path = database_path('seed-data/' . $file);
        $raw = preg_replace('/^\xEF\xBB\xBF/', '', (string) file_get_contents($path));

        return json_decode((string) $raw, true, 512, JSON_THROW_ON_ERROR);
    }
}
