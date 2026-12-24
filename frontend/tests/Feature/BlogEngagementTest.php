<?php

namespace Tests\Feature;

use App\Models\BlogCategory;
use App\Models\BlogComment;
use App\Models\BlogPost;
use App\Models\BlogPostView;
use App\Models\BlogRating;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogEngagementTest extends TestCase
{
    use RefreshDatabase;

    private function makePost(array $overrides = []): BlogPost
    {
        $category = BlogCategory::query()->firstOrCreate(
            ['value' => 'engineering'],
            ['label' => 'Engineering', 'position' => 1],
        );

        return BlogPost::query()->create(array_merge([
            'slug' => 'test-article',
            'title' => 'Test Article',
            'excerpt' => 'An article used for engagement tests.',
            'blog_category_id' => $category->id,
            'published_at' => '2026-12-19',
            'read_time' => 4,
            'views' => 10,
            'rating_distribution' => [0, 0, 0, 0, 0],
            'sections' => [['type' => 'paragraph', 'text' => 'Hello world.']],
            'is_published' => true,
        ], $overrides));
    }

    public function test_a_visitor_view_is_counted_only_once_per_token(): void
    {
        $post = $this->makePost(['views' => 10]);
        $headers = ['X-Visitor-Token' => 'visitor-alpha-1'];

        $this->withHeaders($headers)->postJson('/blog/test-article/view')
            ->assertOk()
            ->assertJsonPath('views', 11);

        $this->withHeaders($headers)->postJson('/blog/test-article/view')
            ->assertOk()
            ->assertJsonPath('views', 11);

        $this->assertSame(1, BlogPostView::query()->where('blog_post_id', $post->id)->count());

        $this->withHeaders(['X-Visitor-Token' => 'visitor-beta-22'])
            ->postJson('/blog/test-article/view')
            ->assertOk()
            ->assertJsonPath('views', 12);
    }

    public function test_a_visitor_can_rate_and_change_their_rating(): void
    {
        $post = $this->makePost(['rating_distribution' => [2, 0, 0, 0, 0]]);
        $headers = ['X-Visitor-Token' => 'visitor-alpha-1'];

        // Baseline: two 5★ ratings.
        $this->withHeaders($headers)->postJson('/blog/test-article/rate', ['rating' => 4])
            ->assertOk()
            ->assertJsonPath('userRating', 4)
            ->assertJsonPath('rating.count', 3)
            ->assertJsonPath('rating.average', 4.7)
            ->assertJsonPath('rating.distribution', [2, 1, 0, 0, 0]);

        $this->withHeaders($headers)->postJson('/blog/test-article/rate', ['rating' => 1])
            ->assertOk()
            ->assertJsonPath('userRating', 1)
            ->assertJsonPath('rating.count', 3)
            ->assertJsonPath('rating.average', 3.7)
            ->assertJsonPath('rating.distribution', [2, 0, 0, 0, 1]);

        $this->assertSame(1, BlogRating::query()->where('blog_post_id', $post->id)->count());

        $this->withHeaders($headers)->postJson('/blog/test-article/rate', ['rating' => 6])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('rating');
    }

    public function test_engagement_payload_returns_approved_comments_and_user_rating(): void
    {
        $post = $this->makePost();
        $token = 'visitor-alpha-1';

        BlogComment::query()->create([
            'blog_post_id' => $post->id,
            'name' => 'Seed Reader',
            'text' => 'A seeded comment.',
            'rating' => 5,
            'is_seed' => true,
            'is_approved' => true,
        ]);
        BlogComment::query()->create([
            'blog_post_id' => $post->id,
            'name' => 'Hidden User',
            'text' => 'Waiting for approval.',
            'visitor_token' => 'someone-else-99',
            'is_seed' => false,
            'is_approved' => false,
        ]);
        BlogComment::query()->create([
            'blog_post_id' => $post->id,
            'name' => 'My Name',
            'text' => 'My own comment.',
            'visitor_token' => $token,
            'is_seed' => false,
            'is_approved' => true,
        ]);

        $response = $this->withHeaders(['X-Visitor-Token' => $token])
            ->getJson('/blog/test-article/engagement')
            ->assertOk()
            ->assertJsonPath('views', 10)
            ->assertJsonCount(2, 'comments')
            ->assertJsonPath('comments.0.name', 'My Name')
            ->assertJsonPath('comments.0.is_mine', true)
            ->assertJsonPath('comments.1.name', 'Seed Reader')
            ->assertJsonPath('comments.1.is_seed', true)
            ->assertJsonPath('comments.1.is_mine', false);

        $response->assertJsonMissing(['name' => 'Hidden User']);
    }

    public function test_comment_creation_links_the_visitors_rating_and_ownership(): void
    {
        $post = $this->makePost();
        $token = 'visitor-alpha-1';
        $headers = ['X-Visitor-Token' => $token];

        $this->withHeaders($headers)->postJson('/blog/test-article/rate', ['rating' => 5])->assertOk();

        $this->withHeaders($headers)->postJson('/blog/test-article/comments', [
            'name' => '  Jane  ',
            'text' => '  Great write-up, thanks!  ',
        ])->assertCreated()
            ->assertJsonPath('comment.name', 'Jane')
            ->assertJsonPath('comment.text', 'Great write-up, thanks!')
            ->assertJsonPath('comment.rating', 5)
            ->assertJsonPath('comment.is_mine', true)
            ->assertJsonPath('comment.is_seed', false);

        $this->withHeaders($headers)->postJson('/blog/test-article/comments', [
            'name' => 'J',
            'text' => 'no',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'text']);

        $this->withHeaders(['X-Visitor-Token' => 'another-visitor-2'])
            ->getJson('/blog/test-article/engagement')
            ->assertJsonPath('comments.0.is_mine', false);
    }

    public function test_visitors_can_only_delete_their_own_comments(): void
    {
        $post = $this->makePost();
        $own = BlogComment::query()->create([
            'blog_post_id' => $post->id,
            'name' => 'Mine',
            'text' => 'Delete me.',
            'visitor_token' => 'visitor-alpha-1',
            'is_seed' => false,
            'is_approved' => true,
        ]);
        $seeded = BlogComment::query()->create([
            'blog_post_id' => $post->id,
            'name' => 'Seed',
            'text' => 'Protected seed comment.',
            'visitor_token' => 'visitor-alpha-1',
            'is_seed' => true,
            'is_approved' => true,
        ]);
        $other = BlogComment::query()->create([
            'blog_post_id' => $post->id,
            'name' => 'Other',
            'text' => 'Belongs to someone else.',
            'visitor_token' => 'visitor-beta-22',
            'is_seed' => false,
            'is_approved' => true,
        ]);

        $this->withHeaders(['X-Visitor-Token' => 'visitor-beta-22'])
            ->deleteJson("/blog/test-article/comments/{$own->id}")
            ->assertForbidden();

        $this->withHeaders(['X-Visitor-Token' => 'visitor-alpha-1'])
            ->deleteJson("/blog/test-article/comments/{$seeded->id}")
            ->assertForbidden();

        $this->withHeaders(['X-Visitor-Token' => 'visitor-alpha-1'])
            ->deleteJson("/blog/test-article/comments/{$other->id}")
            ->assertForbidden();

        $this->withHeaders(['X-Visitor-Token' => 'visitor-alpha-1'])
            ->deleteJson("/blog/test-article/comments/{$own->id}")
            ->assertOk()
            ->assertJsonPath('removed', true);

        $this->assertDatabaseMissing('blog_comments', ['id' => $own->id]);
        $this->assertDatabaseHas('blog_comments', ['id' => $seeded->id]);
        $this->assertDatabaseHas('blog_comments', ['id' => $other->id]);
    }

    public function test_engagement_endpoints_404_for_unpublished_posts(): void
    {
        $this->makePost(['slug' => 'draft-article', 'is_published' => false]);

        $this->getJson('/blog/draft-article/engagement')->assertNotFound();
        $this->postJson('/blog/draft-article/view')->assertNotFound();
        $this->postJson('/blog/draft-article/rate', ['rating' => 5])->assertNotFound();
        $this->postJson('/blog/draft-article/comments', ['name' => 'Jane', 'text' => 'Hello there!'])->assertNotFound();
    }
}
