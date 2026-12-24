<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Support\Normalize;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ResumeController extends Controller
{
    public function index(): Response
    {
        $profile = Profile::current();

        return Inertia::render('Admin/Resume', [
            'summary' => [
                'resume_summary' => (string) ($profile->resume_summary ?? ''),
                'resume_bullets' => array_values($profile->resume_bullets ?? []),
            ],
            'education' => Education::query()
                ->orderBy('position')->orderBy('id')->get()
                ->map(fn (Education $item) => $item->toSiteArray())->all(),
            'experience' => Experience::query()
                ->orderBy('position')->orderBy('id')->get()
                ->map(fn (Experience $item) => $item->toSiteArray())->all(),
        ]);
    }

    public function updateSummary(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'resume_summary' => ['nullable', 'string', 'max:2000'],
            'resume_bullets' => ['nullable', 'array'],
            'resume_bullets.*' => ['nullable', 'string', 'max:300'],
        ]);

        $profile = Profile::current();
        $profile->fill([
            'resume_summary' => trim((string) ($validated['resume_summary'] ?? '')),
            'resume_bullets' => Normalize::stringList($validated['resume_bullets'] ?? []),
        ]);
        $profile->save();

        return back()->with('success', 'Resume summary updated.');
    }

    public function storeEducation(Request $request): RedirectResponse
    {
        $validated = $this->validateEducation($request);
        Education::query()->create([
            'degree' => trim($validated['degree']),
            'institution' => trim($validated['institution']),
            'description' => trim((string) ($validated['description'] ?? '')),
            'position' => (int) ($validated['position'] ?? ((int) Education::max('position') + 1)),
            'is_published' => (bool) ($validated['is_published'] ?? true),
        ]);

        return back()->with('success', 'Education entry added.');
    }

    public function updateEducation(Request $request, Education $education): RedirectResponse
    {
        $validated = $this->validateEducation($request, true);

        $education->fill([
            'degree' => array_key_exists('degree', $validated) ? trim($validated['degree']) : $education->degree,
            'institution' => array_key_exists('institution', $validated) ? trim($validated['institution']) : $education->institution,
            'description' => array_key_exists('description', $validated) ? trim((string) $validated['description']) : $education->description,
            'position' => array_key_exists('position', $validated) && $validated['position'] !== null ? (int) $validated['position'] : $education->position,
            'is_published' => array_key_exists('is_published', $validated) ? (bool) $validated['is_published'] : $education->is_published,
        ]);
        $education->save();

        return back()->with('success', 'Education entry updated.');
    }

    public function destroyEducation(Education $education): RedirectResponse
    {
        $education->delete();

        return back()->with('success', 'Education entry removed.');
    }

    public function storeExperience(Request $request): RedirectResponse
    {
        $validated = $this->validateExperience($request);
        Experience::query()->create([
            'role' => trim($validated['role']),
            'organization' => trim($validated['organization']),
            'period' => trim((string) ($validated['period'] ?? '')),
            'responsibilities' => Normalize::stringList($validated['responsibilities'] ?? []),
            'description' => trim((string) ($validated['description'] ?? '')),
            'position' => (int) ($validated['position'] ?? ((int) Experience::max('position') + 1)),
            'is_published' => (bool) ($validated['is_published'] ?? true),
        ]);

        return back()->with('success', 'Experience entry added.');
    }

    public function updateExperience(Request $request, Experience $experience): RedirectResponse
    {
        $validated = $this->validateExperience($request, true);

        $experience->fill([
            'role' => array_key_exists('role', $validated) ? trim($validated['role']) : $experience->role,
            'organization' => array_key_exists('organization', $validated) ? trim($validated['organization']) : $experience->organization,
            'period' => array_key_exists('period', $validated) ? trim((string) $validated['period']) : $experience->period,
            'responsibilities' => array_key_exists('responsibilities', $validated)
                ? Normalize::stringList($validated['responsibilities'])
                : $experience->responsibilities,
            'description' => array_key_exists('description', $validated) ? trim((string) $validated['description']) : $experience->description,
            'position' => array_key_exists('position', $validated) && $validated['position'] !== null ? (int) $validated['position'] : $experience->position,
            'is_published' => array_key_exists('is_published', $validated) ? (bool) $validated['is_published'] : $experience->is_published,
        ]);
        $experience->save();

        return back()->with('success', 'Experience entry updated.');
    }

    public function destroyExperience(Experience $experience): RedirectResponse
    {
        $experience->delete();

        return back()->with('success', 'Experience entry removed.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateEducation(Request $request, bool $partial = false): array
    {
        $required = $partial ? 'sometimes' : 'required';

        return $request->validate([
            'degree' => [$required, 'string', 'max:200'],
            'institution' => [$required, 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:2000'],
            'position' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_published' => ['sometimes', 'boolean'],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateExperience(Request $request, bool $partial = false): array
    {
        $required = $partial ? 'sometimes' : 'required';

        return $request->validate([
            'role' => [$required, 'string', 'max:200'],
            'organization' => [$required, 'string', 'max:200'],
            'period' => ['nullable', 'string', 'max:80'],
            'responsibilities' => ['nullable', 'array'],
            'responsibilities.*' => ['nullable', 'string', 'max:400'],
            'description' => ['nullable', 'string', 'max:2000'],
            'position' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_published' => ['sometimes', 'boolean'],
        ]);
    }
}
