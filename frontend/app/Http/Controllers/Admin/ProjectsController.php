<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortfolioCategory;
use App\Models\PortfolioItem;
use App\Support\Normalize;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ProjectsController extends Controller
{
    public function index(): Response
    {
        $categories = PortfolioCategory::query()
            ->orderBy('position')->orderBy('id')->get()
            ->map(fn (PortfolioCategory $category) => $category->toSiteArray())->all();

        $projects = PortfolioItem::query()
            ->with(['categories', 'sections'])
            ->orderBy('position')->orderBy('id')->get()
            ->map(fn (PortfolioItem $item) => $item->toSiteArray())->all();

        return Inertia::render('Admin/Projects', [
            'categories' => $categories,
            'projects' => $projects,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProject($request);

        DB::transaction(function () use ($validated): void {
            $item = PortfolioItem::query()->create($this->projectAttributes($validated));
            $this->syncCategories($item, $validated['categories'] ?? []);
            $this->syncSections($item, $validated['sections'] ?? []);
        });

        return back()->with('success', 'Project created.');
    }

    public function update(Request $request, PortfolioItem $project): RedirectResponse
    {
        $validated = $this->validateProject($request, $project);

        DB::transaction(function () use ($project, $validated): void {
            $project->update($this->projectAttributes($validated, $project));
            if (array_key_exists('categories', $validated)) {
                $this->syncCategories($project, $validated['categories'] ?? []);
            }
            if (array_key_exists('sections', $validated)) {
                $this->syncSections($project, $validated['sections'] ?? []);
            }
        });

        return back()->with('success', 'Project updated.');
    }

    public function destroy(PortfolioItem $project): RedirectResponse
    {
        $project->delete();

        return back()->with('success', 'Project removed.');
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'value' => ['required', 'string', 'max:80', 'alpha_dash', 'unique:portfolio_categories,value'],
            'label' => ['required', 'string', 'max:100'],
            'position' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        PortfolioCategory::query()->create([
            'value' => trim($validated['value']),
            'label' => trim($validated['label']),
            'position' => (int) ($validated['position'] ?? ((int) PortfolioCategory::max('position') + 1)),
            'is_published' => (bool) ($validated['is_published'] ?? true),
        ]);

        return back()->with('success', 'Project category created.');
    }

    public function updateCategory(Request $request, PortfolioCategory $category): RedirectResponse
    {
        $validated = $request->validate([
            'value' => ['sometimes', 'required', 'string', 'max:80', 'alpha_dash', Rule::unique('portfolio_categories', 'value')->ignore($category->id)],
            'label' => ['sometimes', 'required', 'string', 'max:100'],
            'position' => ['sometimes', 'nullable', 'integer', 'min:0', 'max:9999'],
            'is_published' => ['sometimes', 'boolean'],
        ]);

        $category->fill([
            'value' => array_key_exists('value', $validated) ? trim($validated['value']) : $category->value,
            'label' => array_key_exists('label', $validated) ? trim($validated['label']) : $category->label,
            'position' => array_key_exists('position', $validated) && $validated['position'] !== null ? (int) $validated['position'] : $category->position,
            'is_published' => array_key_exists('is_published', $validated) ? (bool) $validated['is_published'] : $category->is_published,
        ]);
        $category->save();

        return back()->with('success', 'Project category updated.');
    }

    public function destroyCategory(PortfolioCategory $category): RedirectResponse
    {
        $category->delete();

        return back()->with('success', 'Project category removed.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateProject(Request $request, ?PortfolioItem $project = null): array
    {
        $required = $project ? 'sometimes' : 'required';

        return $request->validate([
            'slug' => ['nullable', 'string', 'max:160', 'alpha_dash', Rule::unique('portfolio_items', 'slug')->ignore($project?->id)],
            'title' => [$required, 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:4000'],
            'image' => ['nullable', 'string', 'max:500'],
            'screenshots' => ['nullable', 'array'],
            'screenshots.*' => ['nullable', 'string', 'max:500'],
            'technologies' => ['nullable', 'array'],
            'technologies.*' => ['nullable', 'string', 'max:100'],
            'live_url' => ['nullable', 'string', 'max:500'],
            'github_url' => ['nullable', 'string', 'max:500'],
            'detail_category' => ['nullable', 'string', 'max:160'],
            'detail_client' => ['nullable', 'string', 'max:160'],
            'detail_date' => ['nullable', 'string', 'max:80'],
            'detail_status' => ['nullable', 'string', 'max:80'],
            'is_featured' => ['sometimes', 'boolean'],
            'is_published' => ['sometimes', 'boolean'],
            'position' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'categories' => ['nullable', 'array'],
            'categories.*' => ['string', 'max:80'],
            'sections' => ['nullable', 'array'],
            'sections.*.id' => ['nullable', 'string', 'max:100'],
            'sections.*.title' => ['required_with:sections', 'string', 'max:160'],
            'sections.*.icon' => ['nullable', 'string', 'max:80'],
            'sections.*.items' => ['nullable', 'array'],
            'sections.*.items.*' => ['nullable', 'string', 'max:1000'],
        ]);
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function projectAttributes(array $validated, ?PortfolioItem $project = null): array
    {
        $title = array_key_exists('title', $validated) ? trim($validated['title']) : $project?->title ?? '';
        $slugSource = trim((string) ($validated['slug'] ?? '')) ?: $title;
        $slug = $project && ! array_key_exists('slug', $validated) && $project->title === $title
            ? $project->slug
            : $this->uniqueSlug(Str::slug($slugSource), $project?->id);

        $attributes = [];

        if (! $project || array_key_exists('title', $validated)) {
            $attributes['title'] = $title;
            $attributes['slug'] = $slug;
        } elseif (array_key_exists('slug', $validated) && trim((string) $validated['slug']) !== '') {
            $attributes['slug'] = $this->uniqueSlug(Str::slug((string) $validated['slug']), $project->id);
        }

        $stringFields = [
            'description', 'image', 'live_url', 'github_url',
            'detail_category', 'detail_client', 'detail_date', 'detail_status',
        ];
        foreach ($stringFields as $field) {
            if (array_key_exists($field, $validated)) {
                $attributes[$field] = trim((string) ($validated[$field] ?? ''));
            }
        }

        if (array_key_exists('screenshots', $validated)) {
            $attributes['screenshots'] = Normalize::stringList($validated['screenshots'] ?? []);
        }
        if (array_key_exists('technologies', $validated)) {
            $attributes['technologies'] = Normalize::stringList($validated['technologies'] ?? []);
        }
        if (array_key_exists('is_featured', $validated)) {
            $attributes['is_featured'] = (bool) $validated['is_featured'];
        }
        if (array_key_exists('is_published', $validated)) {
            $attributes['is_published'] = (bool) $validated['is_published'];
        }
        if (array_key_exists('position', $validated) && $validated['position'] !== null) {
            $attributes['position'] = (int) $validated['position'];
        } elseif (! $project) {
            $attributes['position'] = (int) PortfolioItem::max('position') + 1;
        }
        if (! $project) {
            $attributes['is_featured'] = (bool) ($validated['is_featured'] ?? false);
            $attributes['is_published'] = (bool) ($validated['is_published'] ?? true);
        }

        return $attributes;
    }

    private function uniqueSlug(string $base, ?int $ignoreId = null): string
    {
        $slug = $base !== '' ? $base : 'project';
        $candidate = $slug;
        $suffix = 2;

        while (PortfolioItem::query()
            ->where('slug', $candidate)
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $candidate = $slug.'-'.$suffix;
            $suffix++;
        }

        return $candidate;
    }

    /**
     * @param  array<int, string>  $values
     */
    private function syncCategories(PortfolioItem $item, array $values): void
    {
        $ids = PortfolioCategory::query()
            ->whereIn('value', Normalize::stringList($values))
            ->pluck('id')
            ->all();

        $item->categories()->sync($ids);
    }

    /**
     * @param  array<int, array<string, mixed>>  $sections
     */
    private function syncSections(PortfolioItem $item, array $sections): void
    {
        $item->sections()->delete();

        $usedKeys = [];
        foreach (array_values($sections) as $index => $section) {
            $title = trim((string) ($section['title'] ?? ''));
            if ($title === '') {
                continue;
            }

            $key = trim((string) ($section['id'] ?? ''));
            if ($key === '' || in_array($key, $usedKeys, true)) {
                $key = Str::slug($title) ?: 'section';
                $suffix = 2;
                $base = $key;
                while (in_array($key, $usedKeys, true)) {
                    $key = $base.'-'.$suffix;
                    $suffix++;
                }
            }
            $usedKeys[] = $key;

            $item->sections()->create([
                'section_key' => Str::limit($key, 100, ''),
                'title' => Str::limit($title, 160, ''),
                'icon' => trim((string) ($section['icon'] ?? '')) ?: 'bi-collection',
                'items' => Normalize::stringList($section['items'] ?? []),
                'position' => $index + 1,
            ]);
        }
    }
}
