<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use App\Models\SkillCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SkillsController extends Controller
{
    public function index(): Response
    {
        $categories = SkillCategory::query()
            ->with(['skills' => fn ($query) => $query->orderBy('position')->orderBy('id')])
            ->orderBy('position')
            ->orderBy('id')
            ->get()
            ->map(fn (SkillCategory $category) => $category->toSiteArray())
            ->all();

        return Inertia::render('Admin/Skills', [
            'categories' => $categories,
        ]);
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:100'],
            'icon' => ['nullable', 'string', 'max:80'],
            'position' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        SkillCategory::query()->create([
            'label' => trim($validated['label']),
            'icon' => trim((string) ($validated['icon'] ?? 'bi-stars')) ?: 'bi-stars',
            'position' => (int) ($validated['position'] ?? ((int) SkillCategory::max('position') + 1)),
            'is_published' => (bool) ($validated['is_published'] ?? true),
        ]);

        return back()->with('success', 'Skill category created.');
    }

    public function updateCategory(Request $request, SkillCategory $category): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['sometimes', 'required', 'string', 'max:100'],
            'icon' => ['sometimes', 'nullable', 'string', 'max:80'],
            'position' => ['sometimes', 'nullable', 'integer', 'min:0', 'max:9999'],
            'is_published' => ['sometimes', 'boolean'],
        ]);

        $category->fill([
            'label' => array_key_exists('label', $validated) ? trim($validated['label']) : $category->label,
            'icon' => array_key_exists('icon', $validated)
                ? (trim((string) $validated['icon']) ?: 'bi-stars')
                : $category->icon,
            'position' => array_key_exists('position', $validated) && $validated['position'] !== null
                ? (int) $validated['position']
                : $category->position,
            'is_published' => array_key_exists('is_published', $validated)
                ? (bool) $validated['is_published']
                : $category->is_published,
        ]);
        $category->save();

        return back()->with('success', 'Skill category updated.');
    }

    public function destroyCategory(SkillCategory $category): RedirectResponse
    {
        $category->delete();

        return back()->with('success', 'Skill category and its skills removed.');
    }

    public function storeSkill(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'skill_category_id' => ['required', 'integer', 'exists:skill_categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'icon' => ['nullable', 'string', 'max:80'],
            'position' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        Skill::query()->create([
            'skill_category_id' => (int) $validated['skill_category_id'],
            'name' => trim($validated['name']),
            'icon' => trim((string) ($validated['icon'] ?? 'bi-circle')) ?: 'bi-circle',
            'position' => (int) ($validated['position'] ?? ((int) Skill::where('skill_category_id', $validated['skill_category_id'])->max('position') + 1)),
            'is_published' => (bool) ($validated['is_published'] ?? true),
        ]);

        return back()->with('success', 'Skill added.');
    }

    public function updateSkill(Request $request, Skill $skill): RedirectResponse
    {
        $validated = $request->validate([
            'skill_category_id' => ['sometimes', 'integer', 'exists:skill_categories,id'],
            'name' => ['sometimes', 'required', 'string', 'max:120'],
            'icon' => ['sometimes', 'nullable', 'string', 'max:80'],
            'position' => ['sometimes', 'nullable', 'integer', 'min:0', 'max:9999'],
            'is_published' => ['sometimes', 'boolean'],
        ]);

        $skill->fill([
            'skill_category_id' => array_key_exists('skill_category_id', $validated)
                ? (int) $validated['skill_category_id']
                : $skill->skill_category_id,
            'name' => array_key_exists('name', $validated) ? trim($validated['name']) : $skill->name,
            'icon' => array_key_exists('icon', $validated)
                ? (trim((string) $validated['icon']) ?: 'bi-circle')
                : $skill->icon,
            'position' => array_key_exists('position', $validated) && $validated['position'] !== null
                ? (int) $validated['position']
                : $skill->position,
            'is_published' => array_key_exists('is_published', $validated)
                ? (bool) $validated['is_published']
                : $skill->is_published,
        ]);
        $skill->save();

        return back()->with('success', 'Skill updated.');
    }

    public function destroySkill(Skill $skill): RedirectResponse
    {
        $skill->delete();

        return back()->with('success', 'Skill removed.');
    }
}
