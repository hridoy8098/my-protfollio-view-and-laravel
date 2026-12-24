<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Support\Normalize;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class BlogController extends Controller
{
    public function index(): Response
    {
        $categories = BlogCategory::query()
            ->orderBy('position')->orderBy('id')->get()
            ->map(fn (BlogCategory $category) => $category->toSiteArray())->all();

        // Lightweight list payload: article bodies are fetched on demand when
        // the editor drawer opens (see show()).
        $posts = BlogPost::query()
            ->with('category')
            ->withCount('comments')
            ->orderBy('position')->orderBy('id')->get()
            ->map(fn (BlogPost $post) => $post->toAdminSummaryArray())->all();

        return Inertia::render('Admin/Blog', [
            'categories' => $categories,
            'posts' => $posts,
        ]);
    }

    /**
     * Full editor payload for a single post, fetched when the admin drawer opens.
     */
    public function show(BlogPost $post): JsonResponse
    {
        return response()->json([
            'post' => $post->toAdminFormArray(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePost($request);
        BlogPost::query()->create($this->postAttributes($validated));

        return back()->with('success', 'Blog post created.');
    }

    public function update(Request $request, BlogPost $post): RedirectResponse
    {
        $validated = $this->validatePost($request, $post);
        $post->update($this->postAttributes($validated, $post));

        return back()->with('success', 'Blog post updated.');
    }

    public function destroy(BlogPost $post): RedirectResponse
    {
        $post->delete();

        return back()->with('success', 'Blog post removed.');
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'value' => ['required', 'string', 'max:80', 'alpha_dash', 'unique:blog_categories,value'],
            'label' => ['required', 'string', 'max:100'],
            'icon' => ['nullable', 'string', 'max:80'],
            'position' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        BlogCategory::query()->create([
            'value' => trim($validated['value']),
            'label' => trim($validated['label']),
            'icon' => trim((string) ($validated['icon'] ?? 'bi-journal-text')) ?: 'bi-journal-text',
            'position' => (int) ($validated['position'] ?? ((int) BlogCategory::max('position') + 1)),
            'is_published' => (bool) ($validated['is_published'] ?? true),
        ]);

        return back()->with('success', 'Blog category created.');
    }

    public function updateCategory(Request $request, BlogCategory $category): RedirectResponse
    {
        $validated = $request->validate([
            'value' => ['sometimes', 'required', 'string', 'max:80', 'alpha_dash', Rule::unique('blog_categories', 'value')->ignore($category->id)],
            'label' => ['sometimes', 'required', 'string', 'max:100'],
            'icon' => ['sometimes', 'nullable', 'string', 'max:80'],
            'position' => ['sometimes', 'nullable', 'integer', 'min:0', 'max:9999'],
            'is_published' => ['sometimes', 'boolean'],
        ]);

        $category->fill([
            'value' => array_key_exists('value', $validated) ? trim($validated['value']) : $category->value,
            'label' => array_key_exists('label', $validated) ? trim($validated['label']) : $category->label,
            'icon' => array_key_exists('icon', $validated) ? (trim((string) $validated['icon']) ?: 'bi-journal-text') : $category->icon,
            'position' => array_key_exists('position', $validated) && $validated['position'] !== null ? (int) $validated['position'] : $category->position,
            'is_published' => array_key_exists('is_published', $validated) ? (bool) $validated['is_published'] : $category->is_published,
        ]);
        $category->save();

        return back()->with('success', 'Blog category updated.');
    }

    public function destroyCategory(BlogCategory $category): RedirectResponse
    {
        if ($category->posts()->exists()) {
            return back()->with('error', 'Move or delete the posts in this category before removing it.');
        }

        $category->delete();

        return back()->with('success', 'Blog category removed.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePost(Request $request, ?BlogPost $post = null): array
    {
        $required = $post ? 'sometimes' : 'required';

        return $request->validate([
            'slug' => ['nullable', 'string', 'max:200', 'alpha_dash', Rule::unique('blog_posts', 'slug')->ignore($post?->id)],
            'title' => [$required, 'string', 'max:240'],
            'excerpt' => ['nullable', 'string', 'max:1000'],
            'blog_category_id' => [$required, 'integer', 'exists:blog_categories,id'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['nullable', 'string', 'max:60'],
            'cover' => ['nullable', 'string', 'max:500'],
            'author' => ['nullable', 'string', 'max:120'],
            'published_at' => [$required, 'date'],
            'read_time' => ['nullable', 'integer', 'min:1', 'max:240'],
            'views' => ['nullable', 'integer', 'min:0'],
            'rating_distribution' => ['nullable', 'array', 'size:5'],
            'rating_distribution.*' => ['integer', 'min:0'],
            'sections' => ['nullable', 'array'],
            'sections.*' => ['array'],
            'sections.*.type' => ['nullable', 'string', 'max:40'],
            'sections.*.text' => ['nullable', 'string', 'max:20000'],
            'sections.*.code' => ['nullable', 'string', 'max:40000'],
            'sections.*.language' => ['nullable', 'string', 'max:40'],
            'sections.*.title' => ['nullable', 'string', 'max:240'],
            'sections.*.cite' => ['nullable', 'string', 'max:240'],
            'sections.*.level' => ['nullable', 'integer', 'in:2,3'],
            'sections.*.url' => ['nullable', 'string', 'max:500'],
            'sections.*.alt' => ['nullable', 'string', 'max:240'],
            'sections.*.caption' => ['nullable', 'string', 'max:500'],
            'sections.*.width' => ['nullable', 'integer', 'min:1', 'max:6000'],
            'sections.*.height' => ['nullable', 'integer', 'min:1', 'max:6000'],
            'sections.*.ordered' => ['nullable', 'boolean'],
            'sections.*.items' => ['nullable', 'array'],
            'sections.*.items.*' => ['nullable', 'string', 'max:2000'],
            'is_featured' => ['sometimes', 'boolean'],
            'is_published' => ['sometimes', 'boolean'],
            'position' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function postAttributes(array $validated, ?BlogPost $post = null): array
    {
        $attributes = [];

        if (! $post || array_key_exists('title', $validated)) {
            $title = trim((string) ($validated['title'] ?? $post?->title ?? ''));
            $slugInput = trim((string) ($validated['slug'] ?? ''));
            $slug = $post && $slugInput === '' && $post->title === $title
                ? $post->slug
                : $this->uniqueSlug(Str::slug($slugInput !== '' ? $slugInput : $title), $post?->id);

            $attributes['title'] = $title;
            $attributes['slug'] = $slug;
        } elseif (array_key_exists('slug', $validated) && trim((string) $validated['slug']) !== '') {
            $attributes['slug'] = $this->uniqueSlug(Str::slug((string) $validated['slug']), $post->id);
        }

        foreach (['excerpt', 'cover', 'author'] as $field) {
            if (array_key_exists($field, $validated)) {
                $attributes[$field] = trim((string) ($validated[$field] ?? ''));
            }
        }

        if (array_key_exists('author', $attributes) && $attributes['author'] === '') {
            $attributes['author'] = $post?->author ?? 'Hridoy Hussain';
        }

        if (array_key_exists('blog_category_id', $validated)) {
            $attributes['blog_category_id'] = (int) $validated['blog_category_id'];
        }
        if (array_key_exists('tags', $validated)) {
            $attributes['tags'] = Normalize::stringList($validated['tags'] ?? []);
        }
        if (array_key_exists('published_at', $validated)) {
            $attributes['published_at'] = $validated['published_at'];
        }
        if (array_key_exists('read_time', $validated) && $validated['read_time'] !== null) {
            $attributes['read_time'] = (int) $validated['read_time'];
        }
        if (array_key_exists('views', $validated) && $validated['views'] !== null) {
            $attributes['views'] = (int) $validated['views'];
        }
        if (array_key_exists('rating_distribution', $validated)) {
            $distribution = array_map('intval', array_values($validated['rating_distribution'] ?? []));
            while (count($distribution) < 5) {
                $distribution[] = 0;
            }
            $attributes['rating_distribution'] = array_slice($distribution, 0, 5);
        }
        if (array_key_exists('sections', $validated)) {
            $attributes['sections'] = $this->normalizeSections($validated['sections'] ?? []);
        }
        if (array_key_exists('is_featured', $validated)) {
            $attributes['is_featured'] = (bool) $validated['is_featured'];
        }
        if (array_key_exists('is_published', $validated)) {
            $attributes['is_published'] = (bool) $validated['is_published'];
        }
        if (array_key_exists('position', $validated) && $validated['position'] !== null) {
            $attributes['position'] = (int) $validated['position'];
        }

        if (! $post) {
            $attributes['author'] = $attributes['author'] ?? 'Hridoy Hussain';
            $attributes['read_time'] = $attributes['read_time'] ?? 5;
            $attributes['views'] = $attributes['views'] ?? 0;
            $attributes['rating_distribution'] = $attributes['rating_distribution'] ?? [0, 0, 0, 0, 0];
            $attributes['sections'] = $attributes['sections'] ?? [];
            $attributes['is_featured'] = $attributes['is_featured'] ?? false;
            $attributes['is_published'] = $attributes['is_published'] ?? true;
            $attributes['position'] = $attributes['position'] ?? ((int) BlogPost::max('position') + 1);
        }

        return $attributes;
    }

    private function uniqueSlug(string $base, ?int $ignoreId = null): string
    {
        $slug = $base !== '' ? $base : 'article';
        $candidate = $slug;
        $suffix = 2;

        while (BlogPost::query()
            ->where('slug', $candidate)
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $candidate = $slug.'-'.$suffix;
            $suffix++;
        }

        return $candidate;
    }

    /**
     * Sanitize rich content blocks to the exact BlogBlock contract.
     *
     * @param  array<int, mixed>  $sections
     * @return array<int, array<string, mixed>>
     */
    private function normalizeSections(array $sections): array
    {
        $types = ['paragraph', 'heading', 'list', 'quote', 'code', 'callout', 'image'];
        $clean = [];

        foreach ($sections as $block) {
            if (! is_array($block)) {
                continue;
            }
            $type = (string) ($block['type'] ?? 'paragraph');
            if (! in_array($type, $types, true)) {
                $type = 'paragraph';
            }

            $entry = ['type' => $type];

            switch ($type) {
                case 'paragraph':
                    $entry['text'] = trim((string) ($block['text'] ?? ''));
                    break;
                case 'heading':
                    $entry['text'] = trim((string) ($block['text'] ?? ''));
                    if ((int) ($block['level'] ?? 2) === 3) {
                        $entry['level'] = 3;
                    }
                    break;
                case 'list':
                    $entry['items'] = Normalize::stringList($block['items'] ?? []);
                    $entry['ordered'] = (bool) ($block['ordered'] ?? false);
                    break;
                case 'quote':
                    $entry['text'] = trim((string) ($block['text'] ?? ''));
                    if (trim((string) ($block['cite'] ?? '')) !== '') {
                        $entry['cite'] = trim((string) $block['cite']);
                    }
                    break;
                case 'code':
                    $entry['code'] = (string) ($block['code'] ?? '');
                    if (trim((string) ($block['language'] ?? '')) !== '') {
                        $entry['language'] = trim((string) $block['language']);
                    }
                    break;
                case 'callout':
                    if (trim((string) ($block['title'] ?? '')) !== '') {
                        $entry['title'] = trim((string) $block['title']);
                    }
                    $entry['text'] = trim((string) ($block['text'] ?? ''));
                    break;
                case 'image':
                    $url = trim((string) ($block['url'] ?? ''));
                    if ($url === '') {
                        continue 2;
                    }
                    $entry['url'] = $url;
                    $entry['alt'] = trim((string) ($block['alt'] ?? ''));
                    if (trim((string) ($block['caption'] ?? '')) !== '') {
                        $entry['caption'] = trim((string) $block['caption']);
                    }
                    $width = (int) ($block['width'] ?? 1200);
                    $height = (int) ($block['height'] ?? 675);
                    $entry['width'] = $width > 0 && $width <= 6000 ? $width : 1200;
                    $entry['height'] = $height > 0 && $height <= 6000 ? $height : 675;
                    break;
            }

            $clean[] = $entry;
        }

        return $clean;
    }
}
