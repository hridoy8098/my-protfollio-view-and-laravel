<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Support\Normalize;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ServicesController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Services', [
            'services' => Service::query()
                ->orderBy('position')->orderBy('id')->get()
                ->map(fn (Service $service) => $service->toSiteArray())->all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateService($request);
        Service::query()->create([
            'icon' => trim((string) ($validated['icon'] ?? 'bi-briefcase')) ?: 'bi-briefcase',
            'title' => trim($validated['title']),
            'description' => trim($validated['description']),
            'points' => Normalize::stringList($validated['points'] ?? []),
            'position' => (int) ($validated['position'] ?? ((int) Service::max('position') + 1)),
            'is_published' => (bool) ($validated['is_published'] ?? true),
        ]);

        return back()->with('success', 'Service created.');
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $validated = $this->validateService($request, true);

        $service->fill([
            'icon' => array_key_exists('icon', $validated) ? (trim((string) $validated['icon']) ?: 'bi-briefcase') : $service->icon,
            'title' => array_key_exists('title', $validated) ? trim($validated['title']) : $service->title,
            'description' => array_key_exists('description', $validated) ? trim($validated['description']) : $service->description,
            'points' => array_key_exists('points', $validated) ? Normalize::stringList($validated['points'] ?? []) : $service->points,
            'position' => array_key_exists('position', $validated) && $validated['position'] !== null ? (int) $validated['position'] : $service->position,
            'is_published' => array_key_exists('is_published', $validated) ? (bool) $validated['is_published'] : $service->is_published,
        ]);
        $service->save();

        return back()->with('success', 'Service updated.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();

        return back()->with('success', 'Service removed.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateService(Request $request, bool $partial = false): array
    {
        $required = $partial ? 'sometimes' : 'required';

        return $request->validate([
            'icon' => ['nullable', 'string', 'max:80'],
            'title' => [$required, 'string', 'max:160'],
            'description' => [$required, 'string', 'max:3000'],
            'points' => ['nullable', 'array'],
            'points.*' => ['nullable', 'string', 'max:300'],
            'position' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_published' => ['sometimes', 'boolean'],
        ]);
    }
}
