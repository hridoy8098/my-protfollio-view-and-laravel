<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NavItem;
use App\Models\SocialLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class NavigationController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Navigation', [
            'navItems' => NavItem::query()
                ->orderBy('position')->orderBy('id')->get()
                ->map(fn (NavItem $item) => $item->toSiteArray())->all(),
            'socialLinks' => SocialLink::query()
                ->orderBy('position')->orderBy('id')->get()
                ->map(fn (SocialLink $link) => $link->toSiteArray())->all(),
        ]);
    }

    public function storeNav(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'section_id' => ['required', 'string', 'max:60', 'alpha_dash', 'unique:nav_items,section_id'],
            'label' => ['required', 'string', 'max:80'],
            'icon' => ['nullable', 'string', 'max:80'],
            'position' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        NavItem::query()->create([
            'section_id' => trim($validated['section_id']),
            'label' => trim($validated['label']),
            'icon' => trim((string) ($validated['icon'] ?? 'bi-circle')) ?: 'bi-circle',
            'position' => (int) ($validated['position'] ?? ((int) NavItem::max('position') + 1)),
            'is_published' => (bool) ($validated['is_published'] ?? true),
        ]);

        return back()->with('success', 'Navigation item created.');
    }

    public function updateNav(Request $request, NavItem $navItem): RedirectResponse
    {
        $validated = $request->validate([
            'section_id' => ['sometimes', 'required', 'string', 'max:60', 'alpha_dash', Rule::unique('nav_items', 'section_id')->ignore($navItem->id)],
            'label' => ['sometimes', 'required', 'string', 'max:80'],
            'icon' => ['sometimes', 'nullable', 'string', 'max:80'],
            'position' => ['sometimes', 'nullable', 'integer', 'min:0', 'max:9999'],
            'is_published' => ['sometimes', 'boolean'],
        ]);

        $navItem->fill([
            'section_id' => array_key_exists('section_id', $validated) ? trim($validated['section_id']) : $navItem->section_id,
            'label' => array_key_exists('label', $validated) ? trim($validated['label']) : $navItem->label,
            'icon' => array_key_exists('icon', $validated) ? (trim((string) $validated['icon']) ?: 'bi-circle') : $navItem->icon,
            'position' => array_key_exists('position', $validated) && $validated['position'] !== null ? (int) $validated['position'] : $navItem->position,
            'is_published' => array_key_exists('is_published', $validated) ? (bool) $validated['is_published'] : $navItem->is_published,
        ]);
        $navItem->save();

        return back()->with('success', 'Navigation item updated.');
    }

    public function destroyNav(NavItem $navItem): RedirectResponse
    {
        $navItem->delete();

        return back()->with('success', 'Navigation item removed.');
    }

    public function storeSocial(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:80'],
            'icon' => ['nullable', 'string', 'max:80'],
            'url' => ['required', 'string', 'max:500'],
            'position' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        SocialLink::query()->create([
            'label' => trim($validated['label']),
            'icon' => trim((string) ($validated['icon'] ?? 'bi-link-45deg')) ?: 'bi-link-45deg',
            'url' => trim($validated['url']),
            'position' => (int) ($validated['position'] ?? ((int) SocialLink::max('position') + 1)),
            'is_published' => (bool) ($validated['is_published'] ?? true),
        ]);

        return back()->with('success', 'Social link created.');
    }

    public function updateSocial(Request $request, SocialLink $socialLink): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['sometimes', 'required', 'string', 'max:80'],
            'icon' => ['sometimes', 'nullable', 'string', 'max:80'],
            'url' => ['sometimes', 'required', 'string', 'max:500'],
            'position' => ['sometimes', 'nullable', 'integer', 'min:0', 'max:9999'],
            'is_published' => ['sometimes', 'boolean'],
        ]);

        $socialLink->fill([
            'label' => array_key_exists('label', $validated) ? trim($validated['label']) : $socialLink->label,
            'icon' => array_key_exists('icon', $validated) ? (trim((string) $validated['icon']) ?: 'bi-link-45deg') : $socialLink->icon,
            'url' => array_key_exists('url', $validated) ? trim($validated['url']) : $socialLink->url,
            'position' => array_key_exists('position', $validated) && $validated['position'] !== null ? (int) $validated['position'] : $socialLink->position,
            'is_published' => array_key_exists('is_published', $validated) ? (bool) $validated['is_published'] : $socialLink->is_published,
        ]);
        $socialLink->save();

        return back()->with('success', 'Social link updated.');
    }

    public function destroySocial(SocialLink $socialLink): RedirectResponse
    {
        $socialLink->delete();

        return back()->with('success', 'Social link removed.');
    }
}
