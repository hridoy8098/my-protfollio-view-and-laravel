<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Support\Normalize;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AboutController extends Controller
{
    /**
     * Show the About section narrative editor.
     */
    public function edit(): Response
    {
        return Inertia::render('Admin/About', [
            'profile' => Profile::current()->toSiteArray(),
        ]);
    }

    /**
     * Update About headline, intro, paragraphs and quick facts.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'about_headline' => ['required', 'string', 'max:255'],
            'about_intro' => ['nullable', 'string', 'max:1200'],
            'about_body' => ['nullable', 'array'],
            'about_body.*' => ['nullable', 'string', 'max:2000'],
            'facts' => ['nullable', 'array'],
            'facts.*.label' => ['nullable', 'string', 'max:80'],
            'facts.*.value' => ['nullable', 'string', 'max:200'],
        ]);

        $profile = Profile::current();
        $profile->fill([
            'about_headline' => trim($validated['about_headline']),
            'about_intro' => trim((string) ($validated['about_intro'] ?? '')),
            'about_body' => Normalize::stringList($validated['about_body'] ?? []),
            'facts' => Normalize::factPairs($validated['facts'] ?? []),
        ]);
        $profile->save();

        return back()->with('success', 'About section content updated.');
    }
}
