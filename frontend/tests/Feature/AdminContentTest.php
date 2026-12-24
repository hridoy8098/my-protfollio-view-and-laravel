<?php

namespace Tests\Feature;

use App\Models\BlogCategory;
use App\Models\BlogComment;
use App\Models\BlogPost;
use App\Models\BlogRating;
use App\Models\ContactMessage;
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
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminContentTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    public function test_guests_and_non_admins_cannot_reach_admin_content_endpoints(): void
    {
        $this->get('/admin/settings')->assertRedirect('/admin/login');
        $this->post('/admin/services', ['title' => 'x'])->assertRedirect('/admin/login');
        $this->put('/admin/projects/1', ['title' => 'x'])->assertRedirect('/admin/login');

        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)->get('/admin/blog')->assertRedirect('/admin/login');
        $this->actingAs($user)->post('/admin/services', ['title' => 'x'])->assertRedirect('/admin/login');
        $this->assertGuest();
    }

    public function test_every_admin_page_renders_with_its_expected_props(): void
    {
        $admin = $this->admin();

        $pages = [
            '/admin/dashboard' => ['Admin/Dashboard', ['stats', 'recentUsers']],
            '/admin/profile' => ['Admin/Profile', ['profile']],
            '/admin/hero-profile' => ['Admin/HeroProfile', ['profile']],
            '/admin/about' => ['Admin/About', ['profile']],
            '/admin/skills' => ['Admin/Skills', ['categories']],
            '/admin/resume' => ['Admin/Resume', ['summary', 'education', 'experience']],
            '/admin/projects' => ['Admin/Projects', ['categories', 'projects']],
            '/admin/blog' => ['Admin/Blog', ['categories', 'posts']],
            '/admin/blog-comments' => ['Admin/BlogComments', ['comments']],
            '/admin/services' => ['Admin/Services', ['services']],
            '/admin/messages' => ['Admin/Messages', ['messages']],
            '/admin/navigation' => ['Admin/Navigation', ['navItems', 'socialLinks']],
            '/admin/settings' => ['Admin/Settings', ['theme', 'settings', 'fonts']],
        ];

        foreach ($pages as $url => [$component, $props]) {
            $this->actingAs($admin)
                ->get($url)
                ->assertOk()
                ->assertInertia(function ($page) use ($component, $props): void {
                    $page->component($component);
                    foreach ($props as $prop) {
                        $page->has($prop);
                    }
                });
        }
    }

    public function test_admin_can_update_theme_and_site_settings_with_sanitization(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->put('/admin/settings', [
                'theme' => [
                    'accent' => ' #ABCDEF ',
                    'accent_dark' => 'not-a-color',
                    'font_heading' => 'comic-sans',
                    'font_body' => 'Inter',
                    'font_nav' => 'lora',
                    'hero_overlay_opacity' => 250,
                ],
                'settings' => [
                    'meta' => [
                        'site_title' => '  New Site Title  ',
                        'description' => 'Meta description',
                        'keywords' => ['Laravel', ' ', ' Vue ', ''],
                        'og_title' => 'OG title',
                        'og_description' => 'OG description',
                        'og_image' => '/storage/og.png',
                        'canonical_url' => 'https://example.com',
                        'lang' => 'en',
                        'favicon_url' => '/favicon.ico',
                        'apple_icon_url' => '/apple-icon.png',
                    ],
                    'footer' => [
                        'copyright_text' => '  Test Copyright  ',
                        'show_credit' => false,
                        'credit_html' => '<b>Credit</b>',
                    ],
                    'service_details' => [
                        'heading' => '  Service Heading  ',
                        'checklist' => [' Audit ', '', 'Deploy'],
                    ],
                    'contact' => [
                        'name_label' => 'Full Name',
                        'fieldErrorRequired' => [
                            'name_required' => '  Name is needed.  ',
                            'name_min' => '   ',
                            'email_required' => 'Email needed.',
                            'not_allowed_key' => 'Injected value',
                        ],
                    ],
                ],
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Site settings and theme saved.');

        $theme = Theme::current()->refresh();
        $this->assertSame('#abcdef', $theme->accent);
        $this->assertSame('#0f7fae', $theme->accent_dark);
        $this->assertSame('raleway', $theme->font_heading);
        $this->assertSame('inter', $theme->font_body);
        $this->assertSame('lora', $theme->font_nav);
        $this->assertSame(100, $theme->hero_overlay_opacity);

        $settings = SiteSetting::current()->refresh()->toSiteArray();
        $this->assertSame('New Site Title', $settings['meta']['site_title']);
        $this->assertSame('Meta description', $settings['meta']['description']);
        $this->assertSame(['Laravel', 'Vue'], $settings['meta']['keywords']);
        $this->assertSame('/storage/og.png', $settings['meta']['og_image']);
        $this->assertSame('Test Copyright', $settings['footer']['copyright_text']);
        $this->assertFalse($settings['footer']['show_credit']);
        $this->assertSame('Service Heading', $settings['service_details']['heading']);
        $this->assertSame('Service Details', $settings['service_details']['page_title']);
        $this->assertSame(['Audit', 'Deploy'], $settings['service_details']['checklist']);
        $this->assertSame('Full Name', $settings['contact']['name_label']);
        $this->assertSame('Send Message', $settings['contact']['submit_label']);
        $this->assertSame([
            'name_required' => 'Name is needed.',
            'email_required' => 'Email needed.',
        ], $settings['contact']['fieldErrorRequired']);

        // A follow-up save with "1" toggles the credit flag as a real boolean and can disable it again.
        $secondPayload = [
            'theme' => array_merge(
                array_diff_key($theme->toSiteArray(), ['updated_at' => true]),
                ['hero_overlay_opacity' => -10],
            ),
            'settings' => $settings,
        ];
        $secondPayload['settings']['footer']['show_credit'] = '1';

        $this->actingAs($admin)
            ->put('/admin/settings', $secondPayload)
            ->assertRedirect()
            ->assertSessionHas('success');

        $theme->refresh();
        $settings = SiteSetting::current()->refresh()->toSiteArray();

        $this->assertSame(0, $theme->hero_overlay_opacity);
        $this->assertTrue($settings['footer']['show_credit']);
    }

    public function test_settings_update_requires_theme_and_settings_arrays(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->put('/admin/settings', [])
            ->assertSessionHasErrors(['theme', 'settings']);

        // Invalid theme colours/fonts fall back to the existing values instead of failing.
        $this->actingAs($admin)
            ->put('/admin/settings', [
                'theme' => ['accent' => 'invalid', 'font_body' => 'papyrus'],
                'settings' => ['footer' => ['show_credit' => false]],
            ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        $theme = Theme::current()->refresh();
        $this->assertSame('#149ddd', $theme->accent);
        $this->assertSame('roboto', $theme->font_body);
    }

    public function test_admin_can_update_hero_profile_and_about_content(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->put('/admin/hero-profile', [
                'name' => '  Hridoy Updated  ',
                'role' => '  Full-Stack Developer  ',
                'typed_items' => ['Full-Stack Developer', '', ' AI Engineer '],
                'subtitle' => 'Subtitle text',
                'email' => 'hello@example.com',
                'github_handle' => '@hridoy',
                'github_url' => 'https://github.com/hridoy',
                'linkedin_url' => 'https://linkedin.com/in/hridoy',
                'hero_bg_url' => '/storage/uploads/hero/hero.jpg',
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Hero & profile content updated.');

        $profile = Profile::current()->refresh();
        $this->assertSame('Hridoy Updated', $profile->name);
        $this->assertSame('Full-Stack Developer', $profile->role);
        $this->assertSame(['Full-Stack Developer', 'AI Engineer'], $profile->typed_items);
        $this->assertSame('/storage/uploads/hero/hero.jpg', $profile->hero_bg_url);

        $this->actingAs($admin)
            ->put('/admin/about', [
                'about_headline' => '  About headline  ',
                'about_intro' => 'About intro text',
                'about_body' => ['First paragraph.', '', ' Second paragraph. '],
                'facts' => [
                    ['label' => 'Location', 'value' => 'Dhaka, Bangladesh'],
                    ['label' => '', 'value' => ''],
                    ['label' => 'Only Label', 'value' => ''],
                ],
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'About section content updated.');

        $profile = Profile::current()->refresh();
        $this->assertSame('About headline', $profile->about_headline);
        $this->assertSame('About intro text', $profile->about_intro);
        $this->assertSame(['First paragraph.', 'Second paragraph.'], $profile->about_body);
        $this->assertSame([
            ['label' => 'Location', 'value' => 'Dhaka, Bangladesh'],
            ['label' => 'Only Label', 'value' => ''],
        ], $profile->facts);

        $this->actingAs($admin)
            ->put('/admin/hero-profile', [
                'name' => 'Valid Name',
                'role' => 'Valid Role',
                'email' => 'not-an-email',
            ])
            ->assertSessionHasErrors('email');
    }

    public function test_admin_can_manage_skills_categories_and_skills(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post('/admin/skills/categories', [
                'label' => '  Backend  ',
                'icon' => 'bi-server',
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Skill category created.');

        $category = SkillCategory::query()->firstOrFail();
        $this->assertSame('Backend', $category->label);
        $this->assertSame('bi-server', $category->icon);
        $this->assertSame(1, $category->position);

        $this->actingAs($admin)
            ->put("/admin/skills/categories/{$category->id}", [
                'label' => 'Backend Engineering',
                'is_published' => false,
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Skill category updated.');

        $category->refresh();
        $this->assertSame('Backend Engineering', $category->label);
        $this->assertFalse($category->is_published);

        $this->actingAs($admin)
            ->post('/admin/skills', [
                'skill_category_id' => $category->id,
                'name' => '  Laravel  ',
                'icon' => 'bi-code-slash',
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Skill added.');

        $skill = Skill::query()->firstOrFail();
        $this->assertSame('Laravel', $skill->name);
        $this->assertSame($category->id, $skill->skill_category_id);

        $this->actingAs($admin)
            ->put("/admin/skills/{$skill->id}", [
                'name' => 'Laravel & PHP',
                'is_published' => false,
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Skill updated.');

        $skill->refresh();
        $this->assertSame('Laravel & PHP', $skill->name);
        $this->assertFalse($skill->is_published);

        $this->actingAs($admin)
            ->delete("/admin/skills/{$skill->id}")
            ->assertRedirect()
            ->assertSessionHas('success', 'Skill removed.');

        $this->assertDatabaseMissing('skills', ['id' => $skill->id]);

        $this->actingAs($admin)
            ->post('/admin/skills', [
                'skill_category_id' => $category->id,
                'name' => 'Vue',
            ])
            ->assertRedirect();
        $this->assertSame(1, $category->skills()->count());

        $this->actingAs($admin)
            ->delete("/admin/skills/categories/{$category->id}")
            ->assertRedirect()
            ->assertSessionHas('success', 'Skill category and its skills removed.');

        $this->assertDatabaseMissing('skill_categories', ['id' => $category->id]);
        $this->assertDatabaseCount('skills', 0);
    }

    public function test_admin_can_manage_resume_summary_education_and_experience(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->put('/admin/resume/summary', [
                'resume_summary' => '  Experienced engineer.  ',
                'resume_bullets' => ['Built APIs', '', ' Led teams '],
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Resume summary updated.');

        $profile = Profile::current()->refresh();
        $this->assertSame('Experienced engineer.', $profile->resume_summary);
        $this->assertSame(['Built APIs', 'Led teams'], $profile->resume_bullets);

        $this->actingAs($admin)
            ->post('/admin/resume/education', [
                'degree' => '  B.Sc. in CSE  ',
                'institution' => '  University of Dhaka  ',
                'description' => 'Graduated with honors.',
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Education entry added.');

        $education = Education::query()->firstOrFail();
        $this->assertSame('B.Sc. in CSE', $education->degree);
        $this->assertSame('University of Dhaka', $education->institution);
        $this->assertTrue($education->is_published);

        $this->actingAs($admin)
            ->put("/admin/resume/education/{$education->id}", [
                'degree' => 'B.Sc. in Computer Science',
                'is_published' => false,
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Education entry updated.');

        $education->refresh();
        $this->assertSame('B.Sc. in Computer Science', $education->degree);
        $this->assertSame('University of Dhaka', $education->institution);
        $this->assertFalse($education->is_published);

        $this->actingAs($admin)
            ->delete("/admin/resume/education/{$education->id}")
            ->assertRedirect()
            ->assertSessionHas('success', 'Education entry removed.');
        $this->assertDatabaseMissing('education', ['id' => $education->id]);

        $this->actingAs($admin)
            ->post('/admin/resume/experience', [
                'role' => '  Full-Stack Developer  ',
                'organization' => '  Acme Ltd.  ',
                'period' => '2023 — Present',
                'responsibilities' => ['Developed features', '', ' Reviewed PRs '],
                'description' => 'Role description.',
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Experience entry added.');

        $experience = Experience::query()->firstOrFail();
        $this->assertSame('Full-Stack Developer', $experience->role);
        $this->assertSame('Acme Ltd.', $experience->organization);
        $this->assertSame(['Developed features', 'Reviewed PRs'], $experience->responsibilities);

        $this->actingAs($admin)
            ->put("/admin/resume/experience/{$experience->id}", [
                'organization' => 'Acme Corporation',
                'is_published' => false,
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Experience entry updated.');

        $experience->refresh();
        $this->assertSame('Full-Stack Developer', $experience->role);
        $this->assertSame('Acme Corporation', $experience->organization);
        $this->assertFalse($experience->is_published);

        $this->actingAs($admin)
            ->delete("/admin/resume/experience/{$experience->id}")
            ->assertRedirect()
            ->assertSessionHas('success', 'Experience entry removed.');
        $this->assertDatabaseMissing('experience', ['id' => $experience->id]);
    }

    public function test_admin_can_manage_project_categories_and_projects(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post('/admin/projects/categories', [
                'value' => 'web-app',
                'label' => 'Web App',
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Project category created.');

        $category = PortfolioCategory::query()->firstOrFail();
        $this->assertSame('web-app', $category->value);
        $this->assertSame(1, $category->position);

        $this->actingAs($admin)
            ->put("/admin/projects/categories/{$category->id}", [
                'label' => 'Web Applications',
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Project category updated.');
        $this->assertSame('Web Applications', $category->refresh()->label);

        $this->actingAs($admin)
            ->post('/admin/projects/categories', [
                'value' => 'web-app',
                'label' => 'Duplicate',
            ])
            ->assertSessionHasErrors('value');

        $this->actingAs($admin)
            ->post('/admin/projects', [
                'title' => 'My Great Project',
                'description' => 'A project description.',
                'technologies' => ['Laravel', '', ' Vue '],
                'screenshots' => ['/storage/a.png', ''],
                'categories' => ['web-app'],
                'is_featured' => true,
                'sections' => [
                    ['id' => '', 'title' => 'Overview', 'items' => ['One', '', 'Two']],
                    ['title' => 'Overview', 'items' => []],
                    ['title' => 'Tech Stack', 'items' => ['Laravel']],
                ],
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Project created.');

        $project = PortfolioItem::query()->where('slug', 'my-great-project')->firstOrFail();
        $this->assertSame('My Great Project', $project->title);
        $this->assertSame(['Laravel', 'Vue'], $project->technologies);
        $this->assertSame(['/storage/a.png'], $project->screenshots);
        $this->assertTrue($project->is_featured);
        $this->assertTrue($project->is_published);
        $this->assertSame(['web-app'], $project->categories()->pluck('value')->all());

        $sections = $project->sections()->get();
        $this->assertCount(3, $sections);
        $this->assertSame(['overview', 'overview-2', 'tech-stack'], $sections->pluck('section_key')->all());
        $this->assertSame(['Overview', 'Overview', 'Tech Stack'], $sections->pluck('title')->all());
        $this->assertSame(['One', 'Two'], $sections->first()->items);
        $this->assertSame([1, 2, 3], $sections->pluck('position')->all());

        $this->get('/projects/my-great-project')->assertOk();

        // Publishing toggle (partial update) keeps the existing slug.
        $this->actingAs($admin)
            ->put("/admin/projects/{$project->id}", ['is_published' => false])
            ->assertRedirect()
            ->assertSessionHas('success', 'Project updated.');

        $project->refresh();
        $this->assertFalse($project->is_published);
        $this->assertSame('my-great-project', $project->slug);
        $this->get('/projects/my-great-project')->assertNotFound();

        // Updating the same title without a slug keeps the slug and replaces sections.
        $this->actingAs($admin)
            ->put("/admin/projects/{$project->id}", [
                'title' => 'My Great Project',
                'is_published' => true,
                'categories' => [],
                'sections' => [
                    ['title' => 'Fresh Section', 'items' => ['Item A']],
                ],
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Project updated.');

        $project->refresh();
        $this->assertSame('my-great-project', $project->slug);
        $this->assertTrue($project->is_published);
        $this->assertSame([], $project->categories()->pluck('value')->all());
        $this->assertSame(['fresh-section'], $project->sections()->pluck('section_key')->all());
        $this->get('/projects/my-great-project')->assertOk();

        $this->actingAs($admin)
            ->delete("/admin/projects/{$project->id}")
            ->assertRedirect()
            ->assertSessionHas('success', 'Project removed.');
        $this->assertDatabaseMissing('portfolio_items', ['id' => $project->id]);
        $this->assertDatabaseCount('portfolio_sections', 0);

        $this->actingAs($admin)
            ->delete("/admin/projects/categories/{$category->id}")
            ->assertRedirect()
            ->assertSessionHas('success', 'Project category removed.');
        $this->assertDatabaseMissing('portfolio_categories', ['id' => $category->id]);
    }

    public function test_admin_can_manage_blog_categories_posts_and_comments(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post('/admin/blog/categories', [
                'value' => 'laravel',
                'label' => 'Laravel',
                'icon' => '',
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Blog category created.');

        $category = BlogCategory::query()->firstOrFail();
        $this->assertSame('laravel', $category->value);
        $this->assertSame('bi-journal-text', $category->icon);

        $this->actingAs($admin)
            ->post('/admin/blog', [
                'title' => 'Getting Started with Laravel',
                'excerpt' => 'An intro article.',
                'blog_category_id' => $category->id,
                'tags' => ['Laravel', ' ', 'PHP'],
                'published_at' => '2026-12-19',
                'read_time' => 7,
                'is_featured' => true,
                'sections' => [
                    ['type' => 'paragraph', 'text' => 'Intro paragraph.'],
                    ['type' => 'heading', 'text' => 'Section Heading'],
                    ['type' => 'list', 'items' => ['One', ' ', 'Two'], 'ordered' => true],
                    ['type' => 'quote', 'text' => 'A quote.', 'cite' => ''],
                    ['type' => 'code', 'code' => 'echo "hi";', 'language' => 'php'],
                    ['type' => 'callout', 'title' => '', 'text' => 'Note this.'],
                    ['type' => 'unknown', 'text' => 'Fallback'],
                ],
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Blog post created.');

        $post = BlogPost::query()->where('slug', 'getting-started-with-laravel')->firstOrFail();
        $this->assertSame('Getting Started with Laravel', $post->title);
        $this->assertSame('Hridoy Hussain', $post->author);
        $this->assertSame(['Laravel', 'PHP'], $post->tags);
        $this->assertSame(0, $post->views);
        $this->assertSame([0, 0, 0, 0, 0], $post->rating_distribution);
        $this->assertTrue($post->is_featured);
        $this->assertTrue($post->is_published);
        $this->assertSame('2026-12-19', $post->published_at->format('Y-m-d'));
        $this->assertSame([
            ['type' => 'paragraph', 'text' => 'Intro paragraph.'],
            ['type' => 'heading', 'text' => 'Section Heading'],
            ['type' => 'list', 'items' => ['One', 'Two'], 'ordered' => true],
            ['type' => 'quote', 'text' => 'A quote.'],
            ['type' => 'code', 'code' => 'echo "hi";', 'language' => 'php'],
            ['type' => 'callout', 'text' => 'Note this.'],
            ['type' => 'paragraph', 'text' => 'Fallback'],
        ], $post->sections);

        $comment = BlogComment::query()->create([
            'blog_post_id' => $post->id,
            'name' => 'Visitor',
            'text' => 'Nice article!',
            'visitor_token' => 'visitor-token-1234',
            'is_seed' => false,
            'is_approved' => true,
        ]);
        BlogRating::query()->create([
            'blog_post_id' => $post->id,
            'visitor_token' => 'visitor-token-1234',
            'rating' => 4,
        ]);

        // Admin list payload is a lightweight summary (no article body).
        $this->actingAs($admin)
            ->get('/admin/blog')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Admin/Blog')
                ->where('posts.0.rating_count', 1)
                ->where('posts.0.comments_count', 1)
                ->has('posts.0.rating_average')
                ->missing('posts.0.sections')
            );

        // Admin show payload returns the full article body for editing.
        $this->actingAs($admin)
            ->get("/admin/blog/{$post->id}")
            ->assertOk()
            ->assertJsonStructure(['post' => [
                'id', 'slug', 'title', 'excerpt', 'blog_category_id', 'category',
                'cover', 'author', 'published_at', 'read_time', 'views',
                'rating_distribution', 'sections', 'is_featured', 'is_published',
                'position', 'comments_count', 'rating_average', 'rating_count',
            ]]);
        $postBody = $this->get("/admin/blog/{$post->id}")->decodeResponseJson()['post'];
        $this->assertArrayHasKey('sections', $postBody);
    
        // Partial update of the same title keeps the slug.
        $this->actingAs($admin)
            ->put("/admin/blog/{$post->id}", ['title' => 'Getting Started with Laravel'])
            ->assertRedirect()
            ->assertSessionHas('success', 'Blog post updated.');
        $this->assertSame('getting-started-with-laravel', $post->refresh()->slug);

        $this->actingAs($admin)
            ->put("/admin/blog/{$post->id}", [
                'title' => 'Getting Started with Laravel 12',
                'blog_category_id' => $category->id,
                'published_at' => '2026-12-20',
                'is_published' => false,
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Blog post updated.');

        $post->refresh();
        $this->assertSame('getting-started-with-laravel-12', $post->slug);
        $this->assertFalse($post->is_published);

        $this->actingAs($admin)
            ->put("/admin/blog/{$post->id}", [
                'title' => 'Getting Started with Laravel 12',
                'blog_category_id' => '99999',
                'published_at' => 'not-a-date',
            ])
            ->assertSessionHasErrors(['blog_category_id', 'published_at']);

        // Categories that still own posts cannot be removed.
        $this->actingAs($admin)
            ->delete("/admin/blog/categories/{$category->id}")
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertDatabaseHas('blog_categories', ['id' => $category->id]);

        // Admin comment moderation.
        $this->actingAs($admin)
            ->put("/admin/blog-comments/{$comment->id}", ['is_approved' => false])
            ->assertRedirect()
            ->assertSessionHas('success', 'Comment hidden from the public thread.');
        $this->assertFalse($comment->refresh()->is_approved);

        $this->actingAs($admin)
            ->put("/admin/blog-comments/{$comment->id}", ['is_approved' => true])
            ->assertRedirect()
            ->assertSessionHas('success', 'Comment approved.');
        $this->assertTrue($comment->refresh()->is_approved);

        $this->actingAs($admin)
            ->get('/admin/blog-comments')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Admin/BlogComments')
                ->where('comments.0.post_title', 'Getting Started with Laravel 12')
                ->where('comments.0.post_slug', 'getting-started-with-laravel-12')
            );

        $this->actingAs($admin)
            ->delete("/admin/blog-comments/{$comment->id}")
            ->assertRedirect()
            ->assertSessionHas('success', 'Comment deleted.');
        $this->assertDatabaseMissing('blog_comments', ['id' => $comment->id]);

        $this->actingAs($admin)
            ->delete("/admin/blog/{$post->id}")
            ->assertRedirect()
            ->assertSessionHas('success', 'Blog post removed.');
        $this->assertDatabaseMissing('blog_posts', ['id' => $post->id]);

        $this->actingAs($admin)
            ->delete("/admin/blog/categories/{$category->id}")
            ->assertRedirect()
            ->assertSessionHas('success', 'Blog category removed.');
        $this->assertDatabaseMissing('blog_categories', ['id' => $category->id]);
    }

    public function test_admin_can_manage_services(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post('/admin/services', [
                'icon' => '',
                'title' => '  Web Development  ',
                'description' => '  Building fast websites.  ',
                'points' => ['Responsive', '', ' SEO ready '],
                'is_published' => true,
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Service created.');

        $service = Service::query()->firstOrFail();
        $this->assertSame('Web Development', $service->title);
        $this->assertSame('Building fast websites.', $service->description);
        $this->assertSame(['Responsive', 'SEO ready'], $service->points);
        $this->assertSame('bi-briefcase', $service->icon);

        $this->actingAs($admin)
            ->put("/admin/services/{$service->id}", [
                'title' => 'Full-Stack Development',
                'is_published' => false,
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Service updated.');

        $service->refresh();
        $this->assertSame('Full-Stack Development', $service->title);
        $this->assertSame('Building fast websites.', $service->description);
        $this->assertFalse($service->is_published);

        $this->actingAs($admin)
            ->post('/admin/services', ['title' => '', 'description' => ''])
            ->assertSessionHasErrors(['title', 'description']);

        $this->actingAs($admin)
            ->delete("/admin/services/{$service->id}")
            ->assertRedirect()
            ->assertSessionHas('success', 'Service removed.');
        $this->assertDatabaseMissing('services', ['id' => $service->id]);
    }

    public function test_admin_can_read_update_and_delete_contact_messages(): void
    {
        $admin = $this->admin();
        $message = ContactMessage::query()->create([
            'name' => 'Visitor Name',
            'email' => 'visitor@example.com',
            'subject' => 'Inquiry',
            'message' => 'Hello, I have a question about your services.',
            'is_read' => false,
        ]);

        $this->actingAs($admin)
            ->get('/admin/messages')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Admin/Messages')
                ->where('messages.0.id', $message->id)
                ->where('messages.0.is_read', false)
                ->has('messages.0.excerpt')
            );

        $this->actingAs($admin)
            ->put("/admin/messages/{$message->id}", ['is_read' => true])
            ->assertRedirect()
            ->assertSessionHas('success', 'Message marked as read.');
        $this->assertTrue($message->refresh()->is_read);

        $this->actAsAdminBadges($admin, 0);

        $this->actingAs($admin)
            ->put("/admin/messages/{$message->id}", ['is_read' => false])
            ->assertRedirect()
            ->assertSessionHas('success', 'Message marked as unread.');
        $this->assertFalse($message->refresh()->is_read);
        $this->actAsAdminBadges($admin, 1);

        $this->actingAs($admin)
            ->delete("/admin/messages/{$message->id}")
            ->assertRedirect()
            ->assertSessionHas('success', 'Message deleted.');
        $this->assertDatabaseMissing('contact_messages', ['id' => $message->id]);
    }

    private function actAsAdminBadges(User $admin, int $unread): void
    {
        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertInertia(fn ($page) => $page->where('adminBadges.unreadMessages', $unread));
    }

    public function test_admin_can_manage_navigation_items_and_social_links(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post('/admin/navigation/items', [
                'section_id' => 'portfolio',
                'label' => '  Portfolio  ',
                'icon' => 'bi-briefcase',
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Navigation item created.');

        $item = NavItem::query()->firstOrFail();
        $this->assertSame('portfolio', $item->section_id);
        $this->assertSame('Portfolio', $item->label);
        $this->assertSame(1, $item->position);
        $this->assertTrue($item->is_published);

        $this->actingAs($admin)
            ->post('/admin/navigation/items', [
                'section_id' => 'portfolio',
                'label' => 'Duplicate',
            ])
            ->assertSessionHasErrors('section_id');

        $this->actingAs($admin)
            ->put("/admin/navigation/items/{$item->id}", [
                'label' => 'Work',
                'is_published' => false,
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Navigation item updated.');
        $item->refresh();
        $this->assertSame('Work', $item->label);
        $this->assertSame('portfolio', $item->section_id);
        $this->assertFalse($item->is_published);

        $this->actingAs($admin)
            ->delete("/admin/navigation/items/{$item->id}")
            ->assertRedirect()
            ->assertSessionHas('success', 'Navigation item removed.');
        $this->assertDatabaseMissing('nav_items', ['id' => $item->id]);

        $this->actingAs($admin)
            ->post('/admin/navigation/socials', [
                'label' => 'GitHub',
                'url' => 'https://github.com/hridoy',
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Social link created.');

        $social = SocialLink::query()->firstOrFail();
        $this->assertSame('GitHub', $social->label);
        $this->assertSame('bi-link-45deg', $social->icon);
        $this->assertSame('https://github.com/hridoy', $social->url);

        $this->actingAs($admin)
            ->put("/admin/navigation/socials/{$social->id}", [
                'url' => 'https://github.com/hridoy-hussain',
                'position' => 5,
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Social link updated.');
        $social->refresh();
        $this->assertSame('https://github.com/hridoy-hussain', $social->url);
        $this->assertSame(5, $social->position);

        $this->actingAs($admin)
            ->post('/admin/navigation/socials', ['label' => 'No URL'])
            ->assertSessionHasErrors('url');

        $this->actingAs($admin)
            ->delete("/admin/navigation/socials/{$social->id}")
            ->assertRedirect()
            ->assertSessionHas('success', 'Social link removed.');
        $this->assertDatabaseMissing('social_links', ['id' => $social->id]);
    }

    public function test_admin_can_upload_images_and_documents_with_validation(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $image = UploadedFile::fake()->image('cover.jpg', 1200, 800)->size(300);
        $response = $this->actingAs($admin)
            ->post('/admin/media', ['file' => $image, 'folder' => 'projects']);

        $response->assertOk()
            ->assertJsonPath('name', 'cover.jpg');

        $url = (string) $response->json('url');
        $this->assertStringStartsWith('/storage/uploads/projects/', $url);
        $this->assertStringEndsWith('.jpg', $url);
        Storage::disk('public')->assertExists(str_replace('/storage/', '', $url));

        $document = UploadedFile::fake()->create('resume.pdf', 120, 'application/pdf');
        $documentResponse = $this->actingAs($admin)
            ->post('/admin/media', ['file' => $document, 'folder' => 'documents']);

        $documentResponse->assertOk();
        $this->assertStringStartsWith('/storage/uploads/documents/', (string) $documentResponse->json('url'));

        // Images are rejected for the documents folder, PDFs are rejected for image folders.
        $this->actingAs($admin)
            ->post(
                '/admin/media',
                ['file' => UploadedFile::fake()->image('photo.png'), 'folder' => 'documents'],
                ['Accept' => 'application/json'],
            )
            ->assertUnprocessable()
            ->assertJsonValidationErrors('file');

        $this->actingAs($admin)
            ->post(
                '/admin/media',
                ['file' => UploadedFile::fake()->create('notes.pdf', 10, 'application/pdf'), 'folder' => 'settings'],
                ['Accept' => 'application/json'],
            )
            ->assertUnprocessable()
            ->assertJsonValidationErrors('file');

        $this->actingAs($admin)
            ->post(
                '/admin/media',
                ['file' => UploadedFile::fake()->image('a.jpg'), 'folder' => 'unknown'],
                ['Accept' => 'application/json'],
            )
            ->assertUnprocessable()
            ->assertJsonValidationErrors('folder');

        $this->actingAs($admin)
            ->post(
                '/admin/media',
                ['file' => UploadedFile::fake()->image('huge.jpg')->size(7000), 'folder' => 'projects'],
                ['Accept' => 'application/json'],
            )
            ->assertUnprocessable()
            ->assertJsonValidationErrors('file');
    }
}
