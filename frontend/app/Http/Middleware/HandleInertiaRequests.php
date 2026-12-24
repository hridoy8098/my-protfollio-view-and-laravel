<?php

namespace App\Http\Middleware;

use App\Models\ContactMessage;
use App\Services\ContentService;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();
        $isAdminArea = $request->is('admin', 'admin/*');

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $user ? [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'job_title' => $user->job_title,
                    'phone' => $user->phone,
                    'avatar_url' => $user->avatar_url,
                    'is_admin' => $user->is_admin,
                    'last_login_at' => $user->last_login_at?->toIso8601String(),
                    'created_at' => $user->created_at?->toIso8601String(),
                ] : null,
            ],
            'flashMessages' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],
            // Public website content (database driven). Admin pages don't need it.
            // Blog posts are lightweight summaries except for the article open on
            // /blog/{slug}, which receives its full body for the reading view.
            'content' => function () use ($request, $isAdminArea) {
                if ($isAdminArea) {
                    return null;
                }

                $route = $request->route();
                $blogSlug = $route && $route->getName() === 'pages.blog.show'
                    ? trim((string) $route->parameter('slug'))
                    : null;

                return app(ContentService::class)->payload($blogSlug !== '' ? $blogSlug : null);
            },
            'adminBadges' => fn () => $isAdminArea && $user?->is_admin
                ? ['unreadMessages' => ContactMessage::query()->where('is_read', false)->count()]
                : null,
        ];
    }
}
