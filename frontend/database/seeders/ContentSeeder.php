<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\BlogComment;
use App\Models\BlogPost;
use App\Models\Education;
use App\Models\Experience;
use App\Models\NavItem;
use App\Models\PortfolioCategory;
use App\Models\PortfolioItem;
use App\Models\Profile;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Skill;
use App\Models\SkillCategory;
use App\Models\SocialLink;
use App\Models\Theme;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class ContentSeeder extends Seeder
{
    /**
     * Seed every public portfolio section from the JSON snapshot in database/seed-data.
     * Safe to run repeatedly: records are matched on natural keys before updating.
     */
    public function run(): void
    {
        $this->seedProfileAndNavigation();
        $this->seedSkills();
        $this->seedServices();
        $this->seedPortfolio();
        $this->seedResume();
        $this->seedBlog();
        $this->seedSettings();
    }

    /**
     * @return array<string, mixed>
     */
    private function readJson(string $file): array
    {
        $path = database_path('seed-data/'.$file);
        $raw = preg_replace('/^\xEF\xBB\xBF/', '', (string) file_get_contents($path));

        return json_decode((string) $raw, true, 512, JSON_THROW_ON_ERROR);
    }

    private function seedProfileAndNavigation(): void
    {
        $data = $this->readJson('profile.json');

        $profile = Arr::only($data['profile'], [
            'name', 'role', 'typed_items', 'subtitle', 'cv_url', 'email', 'phone', 'city', 'degree',
            'availability', 'github_handle', 'github_url', 'linkedin_handle', 'linkedin_url',
            'photo_url', 'avatar_url', 'hero_bg_url', 'about_headline', 'about_intro', 'about_body',
            'resume_summary', 'resume_bullets', 'facts',
        ]);

        Profile::query()->updateOrCreate(['id' => 1], $profile);

        foreach ($data['navItems'] as $item) {
            NavItem::query()->updateOrCreate(
                ['section_id' => $item['section_id']],
                Arr::only($item, ['label', 'icon', 'position', 'is_published']),
            );
        }

        foreach ($data['socialLinks'] as $link) {
            SocialLink::query()->updateOrCreate(
                ['label' => $link['label']],
                Arr::only($link, ['icon', 'url', 'position', 'is_published']),
            );
        }
    }

    private function seedSkills(): void
    {
        $data = $this->readJson('skills.json');

        foreach ($data['skillCategories'] as $category) {
            $model = SkillCategory::query()->updateOrCreate(
                ['label' => $category['label']],
                Arr::only($category, ['icon', 'position', 'is_published']),
            );

            foreach ($category['skills'] as $skill) {
                Skill::query()->updateOrCreate(
                    ['skill_category_id' => $model->id, 'name' => $skill['name']],
                    Arr::only($skill, ['icon', 'position', 'is_published']),
                );
            }
        }
    }

    private function seedServices(): void
    {
        $data = $this->readJson('services.json');

        foreach ($data['services'] as $service) {
            Service::query()->updateOrCreate(
                ['title' => $service['title']],
                Arr::only($service, ['icon', 'description', 'points', 'position', 'is_published']),
            );
        }
    }

    private function seedPortfolio(): void
    {
        $data = $this->readJson('portfolio.json');

        $categoryIds = [];
        foreach ($data['portfolioCategories'] as $category) {
            $model = PortfolioCategory::query()->updateOrCreate(
                ['value' => $category['value']],
                Arr::only($category, ['label', 'position', 'is_published']),
            );
            $categoryIds[$category['value']] = $model->id;
        }

        foreach ($data['portfolioItems'] as $item) {
            $model = PortfolioItem::query()->updateOrCreate(
                ['slug' => $item['slug']],
                Arr::only($item, [
                    'title', 'description', 'image', 'screenshots', 'technologies', 'live_url',
                    'github_url', 'detail_category', 'detail_client', 'detail_date', 'detail_status',
                    'is_featured', 'is_published', 'position',
                ]),
            );

            $sync = [];
            foreach ($item['categories'] as $value) {
                if (isset($categoryIds[$value])) {
                    $sync[] = $categoryIds[$value];
                }
            }
            $model->categories()->sync($sync);

            $model->sections()->delete();
            foreach ($item['sections'] as $index => $section) {
                $model->sections()->create([
                    'section_key' => $section['id'],
                    'title' => $section['title'],
                    'icon' => $section['icon'] ?? 'bi-collection',
                    'items' => $section['items'] ?? [],
                    'position' => $index + 1,
                ]);
            }
        }
    }

    private function seedResume(): void
    {
        $data = $this->readJson('resume.json');

        foreach ($data['education'] as $education) {
            Education::query()->updateOrCreate(
                ['degree' => $education['degree'], 'institution' => $education['institution']],
                Arr::only($education, ['description', 'position', 'is_published']),
            );
        }

        foreach ($data['experience'] as $experience) {
            Experience::query()->updateOrCreate(
                ['role' => $experience['role'], 'organization' => $experience['organization']],
                Arr::only($experience, ['period', 'responsibilities', 'description', 'position', 'is_published']),
            );
        }
    }

    private function seedBlog(): void
    {
        $data = $this->readJson('blog.json');

        $categoryIds = [];
        foreach ($data['blogCategories'] as $category) {
            $model = BlogCategory::query()->updateOrCreate(
                ['value' => $category['value']],
                Arr::only($category, ['label', 'icon', 'position', 'is_published']),
            );
            $categoryIds[$category['value']] = $model->id;
        }

        foreach ($data['blogPosts'] as $post) {
            $model = BlogPost::query()->updateOrCreate(
                ['slug' => $post['slug']],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'blog_category_id' => $categoryIds[$post['category']] ?? reset($categoryIds),
                    'tags' => $post['tags'] ?? [],
                    'cover' => $post['cover'] ?? '',
                    'author' => $post['author'] ?? 'Hridoy Hussain',
                    'published_at' => $post['date'],
                    'read_time' => $post['read_time'],
                    'views' => $post['views'],
                    'rating_distribution' => $post['rating_distribution'],
                    'sections' => $post['sections'] ?? [],
                    'is_featured' => $post['is_featured'],
                    'is_published' => $post['is_published'],
                    'position' => $post['position'],
                ],
            );

            foreach ($post['comments'] ?? [] as $index => $comment) {
                $seeded = BlogComment::query()->firstOrNew([
                    'blog_post_id' => $model->id,
                    'is_seed' => true,
                    'name' => $comment['name'],
                    'text' => $comment['text'],
                ]);

                if (! $seeded->exists) {
                    $date = Carbon::parse($comment['date'])->setTime(10 + $index, 15);
                    $seeded->rating = $comment['rating'];
                    $seeded->is_approved = true;
                    $seeded->created_at = $date;
                    $seeded->updated_at = $date;
                    $seeded->save();
                }
            }
        }
    }

    private function seedSettings(): void
    {
        $data = $this->readJson('settings.json');

        SiteSetting::query()->updateOrCreate(['id' => 1], $data['siteSettings']);
        Theme::query()->updateOrCreate(['id' => 1], Arr::except($data['theme'], ['updated_at']));
    }
}
