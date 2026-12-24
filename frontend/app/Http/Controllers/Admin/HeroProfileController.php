<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Support\Normalize;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HeroProfileController extends Controller
{
    /**
     * Show the hero + identity profile content editor.
     */
    public function edit(): Response
    {
        return Inertia::render('Admin/HeroProfile', [
            'profile' => Profile::current()->toSiteArray(),
        ]);
    }

    /**
     * Update the hero identity, contact and media fields.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'max:255'],
            'typed_items' => ['nullable', 'array'],
            'typed_items.*' => ['nullable', 'string', 'max:120'],
            'subtitle' => ['nullable', 'string', 'max:600'],
            'cv_url' => ['nullable', 'string', 'max:500'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:60'],
            'city' => ['nullable', 'string', 'max:120'],
            'degree' => ['nullable', 'string', 'max:200'],
            'availability' => ['nullable', 'string', 'max:160'],
            'github_handle' => ['nullable', 'string', 'max:120'],
            'github_url' => ['nullable', 'string', 'max:500'],
            'linkedin_handle' => ['nullable', 'string', 'max:120'],
            'linkedin_url' => ['nullable', 'string', 'max:500'],
            'photo_url' => ['nullable', 'string', 'max:500'],
            'avatar_url' => ['nullable', 'string', 'max:500'],
            'hero_bg_url' => ['nullable', 'string', 'max:500'],
        ]);

        $profile = Profile::current();
        $profile->fill([
            'name' => trim($validated['name']),
            'role' => trim($validated['role']),
            'typed_items' => Normalize::stringList($validated['typed_items'] ?? []),
            'subtitle' => trim((string) ($validated['subtitle'] ?? '')),
            'cv_url' => trim((string) ($validated['cv_url'] ?? '')),
            'email' => trim((string) ($validated['email'] ?? '')),
            'phone' => trim((string) ($validated['phone'] ?? '')),
            'city' => trim((string) ($validated['city'] ?? '')),
            'degree' => trim((string) ($validated['degree'] ?? '')),
            'availability' => trim((string) ($validated['availability'] ?? '')),
            'github_handle' => trim((string) ($validated['github_handle'] ?? '')),
            'github_url' => trim((string) ($validated['github_url'] ?? '')),
            'linkedin_handle' => trim((string) ($validated['linkedin_handle'] ?? '')),
            'linkedin_url' => trim((string) ($validated['linkedin_url'] ?? '')),
            'photo_url' => trim((string) ($validated['photo_url'] ?? '')),
            'avatar_url' => trim((string) ($validated['avatar_url'] ?? '')),
            'hero_bg_url' => trim((string) ($validated['hero_bg_url'] ?? '')),
        ]);
        $profile->save();

        return back()->with('success', 'Hero & profile content updated.');
    }
}
