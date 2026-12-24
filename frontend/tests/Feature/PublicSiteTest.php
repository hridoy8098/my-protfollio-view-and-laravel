<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\PortfolioItem;
use App\Models\Profile;
use App\Models\SiteSetting;
use App\Models\Theme;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_receives_database_driven_content(): void
    {
        Profile::current()->update([
            'name' => 'Database Person',
            'role' => 'Laravel Architect',
            'typed_items' => ['Laravel Architect'],
        ]);
        Theme::current()->update([
            'accent' => '#123456',
            'font_heading' => 'lora',
        ]);
        $settings = SiteSetting::current();
        $settings->meta = [...$settings->meta, 'site_title' => 'DB Driven Title'];
        $settings->footer = [...$settings->footer, 'copyright_text' => 'Custom Footer'];
        $settings->save();

        $this->get('/')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Home')
                ->where('content.profile.name', 'Database Person')
                ->where('content.profile.role', 'Laravel Architect')
                ->where('content.theme.accent', '#123456')
                ->where('content.theme.font_heading', 'lora')
                ->where('content.siteSettings.meta.site_title', 'DB Driven Title')
                ->where('content.siteSettings.footer.copyright_text', 'Custom Footer')
                ->where('content.siteSettings.footer.show_credit', false)
                ->has('content.navItems')
                ->has('content.socialLinks')
                ->has('content.skillCategories')
                ->has('content.services')
                ->has('content.portfolioCategories')
                ->has('content.portfolioItems')
                ->has('content.education')
                ->has('content.experience')
                ->has('content.blogCategories')
                ->has('content.blogPosts')
            );
    }

    public function test_project_detail_only_resolves_published_projects(): void
    {
        PortfolioItem::query()->create([
            'slug' => 'live-project',
            'title' => 'Live Project',
            'description' => 'Visible on the public site.',
            'is_published' => true,
        ]);
        PortfolioItem::query()->create([
            'slug' => 'draft-project',
            'title' => 'Draft Project',
            'description' => 'Hidden from visitors.',
            'is_published' => false,
        ]);

        $this->get('/projects/live-project')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('ProjectDetails')
                ->where('slug', 'live-project')
            );

        $this->get('/projects/draft-project')->assertNotFound();
        $this->get('/projects/missing-project')->assertNotFound();
        $this->get('/portfolio/live-project')->assertRedirect('/projects/live-project');
    }

    public function test_service_details_and_share_page_render(): void
    {
        $this->get('/service-details')
            ->assertOk()
            ->assertInertia(fn ($page) => $page->component('ServiceDetails'));

        $this->get('/starter-page')
            ->assertOk()
            ->assertInertia(fn ($page) => $page->component('StarterPage'));
    }

    public function test_contact_form_submission_is_validated_and_stored(): void
    {
        $settings = SiteSetting::current();
        $settings->contact = [...$settings->contact, 'success_message' => 'Message received, thank you!'];
        $settings->save();

        $response = $this->postJson('/contact', [
            'name' => '  Jane Visitor  ',
            'email' => 'jane@example.com',
            'subject' => '  New project inquiry  ',
            'message' => '  I would love to work with you on a new dashboard.  ',
        ]);

        $response->assertCreated()
            ->assertJsonPath('message', 'Message received, thank you!');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Jane Visitor',
            'email' => 'jane@example.com',
            'subject' => 'New project inquiry',
            'message' => 'I would love to work with you on a new dashboard.',
            'is_read' => false,
        ]);
    }

    public function test_contact_form_rejects_invalid_payloads(): void
    {
        $this->postJson('/contact', [
            'name' => 'A',
            'email' => 'not-an-email',
            'subject' => 'Hi',
            'message' => 'short',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'subject', 'message']);

        $this->assertSame(0, ContactMessage::query()->count());
    }

    public function test_sitemap_xml_is_generated_and_valid(): void
    {
        $response = $this->get('/sitemap.xml');
        $response->assertOk()
            ->assertHeader('content-type', 'application/xml');

        $xml = $response->getContent();
        $this->assertStringContainsString('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', $xml);
        $this->assertStringContainsString('<loc>' . rtrim(url('/'), '/') . '/</loc>', $xml);
        $this->assertStringContainsString('<loc>' . url('/about') . '</loc>', $xml);
        $this->assertStringContainsString('<loc>' . url('/blog') . '</loc>', $xml);
    }

    public function test_sitemap_includes_published_blog_posts_and_projects(): void
    {
        $category = \App\Models\BlogCategory::query()->firstOrCreate(
            ['value' => 'test'],
            ['label' => 'Test', 'position' => 1],
        );

        $post = \App\Models\BlogPost::query()->create([
            'slug' => 'published-post',
            'title' => 'Published Post',
            'excerpt' => 'Excerpt',
            'blog_category_id' => $category->id,
            'published_at' => '2026-12-19',
            'read_time' => 5,
            'views' => 0,
            'rating_distribution' => [0, 0, 0, 0, 0],
            'sections' => [['type' => 'paragraph', 'text' => 'Content']],
            'is_published' => true,
        ]);

        \App\Models\BlogPost::query()->create([
            'slug' => 'draft-post',
            'title' => 'Draft Post',
            'excerpt' => 'Excerpt',
            'blog_category_id' => $category->id,
            'published_at' => '2026-12-19',
            'read_time' => 5,
            'views' => 0,
            'rating_distribution' => [0, 0, 0, 0, 0],
            'sections' => [['type' => 'paragraph', 'text' => 'Content']],
            'is_published' => false,
        ]);

        $project = \App\Models\PortfolioItem::query()->create([
            'slug' => 'published-project',
            'title' => 'Published Project',
            'description' => 'Description',
            'is_published' => true,
        ]);

        \App\Models\PortfolioItem::query()->create([
            'slug' => 'draft-project',
            'title' => 'Draft Project',
            'description' => 'Description',
            'is_published' => false,
        ]);

        $response = $this->get('/sitemap.xml');
        $xml = $response->getContent();

        $this->assertStringContainsString('<loc>' . url('/blog/' . $post->slug) . '</loc>', $xml);
        $this->assertStringNotContainsString('<loc>' . url('/blog/draft-post') . '</loc>', $xml);
        $this->assertStringContainsString('<loc>' . url('/projects/' . $project->slug) . '</loc>', $xml);
        $this->assertStringNotContainsString('<loc>' . url('/projects/draft-project') . '</loc>', $xml);
    }

    public function test_robots_txt_is_served_and_blocks_admin(): void
    {
        $response = $this->get('/robots.txt');
        $response->assertOk()
            ->assertHeader('content-type', 'text/plain; charset=utf-8');

        $content = $response->getContent();
        $this->assertStringContainsString('User-agent: *', $content);
        $this->assertStringContainsString('Allow: /', $content);
        $this->assertStringContainsString('Disallow: /admin/', $content);
        $this->assertStringContainsString('Sitemap: ' . url('/sitemap.xml'), $content);
    }
}
