<?php

use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BlogCommentsController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HeroProfileController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\MessagesController;
use App\Http\Controllers\Admin\NavigationController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ProjectsController;
use App\Http\Controllers\Admin\ResumeController;
use App\Http\Controllers\Admin\ServicesController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\SkillsController;
use App\Http\Controllers\BlogEngagementController;
use App\Http\Controllers\ContactController;
use App\Models\BlogPost;
use App\Models\PortfolioCategory;
use App\Models\PortfolioItem;
use App\Models\Service;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', fn () => Inertia::render('Home'))->name('home');

Route::get('/projects/{slug}', function (string $slug) {
    abort_unless(
        PortfolioItem::query()->where('slug', $slug)->where('is_published', true)->exists(),
        404,
    );

    return Inertia::render('ProjectDetails', [
        'slug' => $slug,
    ]);
})->name('projects.show');

Route::get('/portfolio/{slug}', fn (string $slug) => redirect()->to("/projects/{$slug}"));

Route::get('/service-details', fn () => Inertia::render('ServiceDetails'))->name('service-details');

Route::get('/starter-page', fn () => Inertia::render('StarterPage'))->name('starter-page');

/*
|--------------------------------------------------------------------------
| Public Engagement + Contact endpoints
|--------------------------------------------------------------------------
*/

Route::get('/blog/{slug}/engagement', [BlogEngagementController::class, 'engagement'])->name('blog.engagement');
Route::post('/blog/{slug}/view', [BlogEngagementController::class, 'view'])->name('blog.view');
Route::post('/blog/{slug}/rate', [BlogEngagementController::class, 'rate'])->name('blog.rate');
Route::post('/blog/{slug}/comments', [BlogEngagementController::class, 'storeComment'])->name('blog.comments.store');
Route::delete('/blog/{slug}/comments/{comment}', [BlogEngagementController::class, 'destroyComment'])->name('blog.comments.destroy');

Route::post('/contact', ContactController::class)->name('contact.submit');

/*
|--------------------------------------------------------------------------
| SEO: Sitemap & Robots
|--------------------------------------------------------------------------
*/
Route::get('/sitemap.xml', function () {
    $base = rtrim(url('/'), '/');
    $urls = [];

    // Static pages
    $staticPages = [
        ['url' => $base . '/', 'changefreq' => 'weekly', 'priority' => 1.0],
        ['url' => $base . '/about', 'changefreq' => 'monthly', 'priority' => 0.8],
        ['url' => $base . '/skills', 'changefreq' => 'monthly', 'priority' => 0.8],
        ['url' => $base . '/resume', 'changefreq' => 'monthly', 'priority' => 0.8],
        ['url' => $base . '/featured-projects', 'changefreq' => 'weekly', 'priority' => 0.9],
        ['url' => $base . '/blog', 'changefreq' => 'daily', 'priority' => 0.9],
        ['url' => $base . '/services', 'changefreq' => 'monthly', 'priority' => 0.8],
        ['url' => $base . '/contact', 'changefreq' => 'monthly', 'priority' => 0.7],
        ['url' => $base . '/service-details', 'changefreq' => 'monthly', 'priority' => 0.6],
    ];
    $urls = array_merge($urls, $staticPages);

    // Published blog posts
    $posts = BlogPost::query()
        ->where('is_published', true)
        ->orderByDesc('published_at')
        ->get(['slug', 'published_at', 'updated_at']);
    foreach ($posts as $post) {
        $urls[] = [
            'url' => $base . '/blog/' . $post->slug,
            'lastmod' => $post->updated_at?->toAtomString() ?? $post->published_at?->toAtomString(),
            'changefreq' => 'weekly',
            'priority' => 0.8,
        ];
    }

    // Published projects
    $projects = PortfolioItem::query()
        ->where('is_published', true)
        ->orderByDesc('updated_at')
        ->get(['slug', 'updated_at']);
    foreach ($projects as $project) {
        $urls[] = [
            'url' => $base . '/projects/' . $project->slug,
            'lastmod' => $project->updated_at?->toAtomString(),
            'changefreq' => 'monthly',
            'priority' => 0.7,
        ];
    }

    // Published portfolio categories
    $categories = PortfolioCategory::query()
        ->where('is_published', true)
        ->get(['value']);
    foreach ($categories as $category) {
        $urls[] = [
            'url' => $base . '/featured-projects?category=' . $category->value,
            'changefreq' => 'monthly',
            'priority' => 0.5,
        ];
    }

    // Published services
    $services = Service::query()
        ->where('is_published', true)
        ->get(['id']);
    foreach ($services as $service) {
        $urls[] = [
            'url' => $base . '/services#service-' . $service->id,
            'changefreq' => 'monthly',
            'priority' => 0.6,
        ];
    }

    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach ($urls as $url) {
        $xml .= '  <url>' . "\n";
        $xml .= '    <loc>' . htmlspecialchars($url['url']) . '</loc>' . "\n";
        if (isset($url['lastmod'])) {
            $xml .= '    <lastmod>' . $url['lastmod'] . '</lastmod>' . "\n";
        }
        $xml .= '    <changefreq>' . $url['changefreq'] . '</changefreq>' . "\n";
        $xml .= '    <priority>' . $url['priority'] . '</priority>' . "\n";
        $xml .= '  </url>' . "\n";
    }
    $xml .= '</urlset>';

    return response($xml, 200, ['Content-Type' => 'application/xml']);
})->name('sitemap');

Route::get('/robots.txt', function () {
    $base = rtrim(url('/'), '/');
    $content = "User-agent: *\n";
    $content .= "Allow: /\n\n";
    $content .= "Sitemap: {$base}/sitemap.xml\n";
    $content .= "\n";
    $content .= "# Disallow admin area\n";
    $content .= "Disallow: /admin/\n";

    return response($content, 200, ['Content-Type' => 'text/plain']);
})->name('robots');

/*
|--------------------------------------------------------------------------
| Admin panel
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('/login', [AuthController::class, 'create'])->name('login');
        Route::post('/login', [AuthController::class, 'store'])->name('login.store');
    });

    Route::middleware(['auth', 'admin'])->group(function (): void {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::match(['post', 'put'], '/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
        Route::post('/media', [MediaController::class, 'store'])->name('media.store');

        /* Hero + About */
        Route::get('/hero-profile', [HeroProfileController::class, 'edit'])->name('hero.edit');
        Route::put('/hero-profile', [HeroProfileController::class, 'update'])->name('hero.update');
        Route::get('/about', [AboutController::class, 'edit'])->name('about.edit');
        Route::put('/about', [AboutController::class, 'update'])->name('about.update');

        /* Skills */
        Route::get('/skills', [SkillsController::class, 'index'])->name('skills.index');
        Route::post('/skills/categories', [SkillsController::class, 'storeCategory'])->name('skills.categories.store');
        Route::put('/skills/categories/{category}', [SkillsController::class, 'updateCategory'])->name('skills.categories.update');
        Route::delete('/skills/categories/{category}', [SkillsController::class, 'destroyCategory'])->name('skills.categories.destroy');
        Route::post('/skills', [SkillsController::class, 'storeSkill'])->name('skills.store');
        Route::put('/skills/{skill}', [SkillsController::class, 'updateSkill'])->name('skills.update');
        Route::delete('/skills/{skill}', [SkillsController::class, 'destroySkill'])->name('skills.destroy');

        /* Resume */
        Route::get('/resume', [ResumeController::class, 'index'])->name('resume.index');
        Route::put('/resume/summary', [ResumeController::class, 'updateSummary'])->name('resume.summary');
        Route::post('/resume/education', [ResumeController::class, 'storeEducation'])->name('resume.education.store');
        Route::put('/resume/education/{education}', [ResumeController::class, 'updateEducation'])->name('resume.education.update');
        Route::delete('/resume/education/{education}', [ResumeController::class, 'destroyEducation'])->name('resume.education.destroy');
        Route::post('/resume/experience', [ResumeController::class, 'storeExperience'])->name('resume.experience.store');
        Route::put('/resume/experience/{experience}', [ResumeController::class, 'updateExperience'])->name('resume.experience.update');
        Route::delete('/resume/experience/{experience}', [ResumeController::class, 'destroyExperience'])->name('resume.experience.destroy');

        /* Projects */
        Route::get('/projects', [ProjectsController::class, 'index'])->name('projects.index');
        Route::post('/projects', [ProjectsController::class, 'store'])->name('projects.store');
        Route::put('/projects/{project}', [ProjectsController::class, 'update'])->name('projects.update');
        Route::delete('/projects/{project}', [ProjectsController::class, 'destroy'])->name('projects.destroy');
        Route::post('/projects/categories', [ProjectsController::class, 'storeCategory'])->name('projects.categories.store');
        Route::put('/projects/categories/{category}', [ProjectsController::class, 'updateCategory'])->name('projects.categories.update');
        Route::delete('/projects/categories/{category}', [ProjectsController::class, 'destroyCategory'])->name('projects.categories.destroy');

        /* Blog */
        Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
        Route::get('/blog/{post}', [BlogController::class, 'show'])->whereNumber('post')->name('blog.show');
        Route::post('/blog', [BlogController::class, 'store'])->name('blog.store');
        Route::put('/blog/{post}', [BlogController::class, 'update'])->name('blog.update');
        Route::delete('/blog/{post}', [BlogController::class, 'destroy'])->name('blog.destroy');
        Route::post('/blog/categories', [BlogController::class, 'storeCategory'])->name('blog.categories.store');
        Route::put('/blog/categories/{category}', [BlogController::class, 'updateCategory'])->name('blog.categories.update');
        Route::delete('/blog/categories/{category}', [BlogController::class, 'destroyCategory'])->name('blog.categories.destroy');
        Route::get('/blog-comments', [BlogCommentsController::class, 'index'])->name('blog.comments.index');
        Route::put('/blog-comments/{comment}', [BlogCommentsController::class, 'update'])->name('blog.comments.update');
        Route::delete('/blog-comments/{comment}', [BlogCommentsController::class, 'destroy'])->name('blog.comments.destroy');

        /* Services */
        Route::get('/services', [ServicesController::class, 'index'])->name('services.index');
        Route::post('/services', [ServicesController::class, 'store'])->name('services.store');
        Route::put('/services/{service}', [ServicesController::class, 'update'])->name('services.update');
        Route::delete('/services/{service}', [ServicesController::class, 'destroy'])->name('services.destroy');

        /* Messages */
        Route::get('/messages', [MessagesController::class, 'index'])->name('messages.index');
        Route::put('/messages/{message}', [MessagesController::class, 'update'])->name('messages.update');
        Route::delete('/messages/{message}', [MessagesController::class, 'destroy'])->name('messages.destroy');

        /* Navigation + Socials */
        Route::get('/navigation', [NavigationController::class, 'index'])->name('navigation.index');
        Route::post('/navigation/items', [NavigationController::class, 'storeNav'])->name('navigation.items.store');
        Route::put('/navigation/items/{navItem}', [NavigationController::class, 'updateNav'])->name('navigation.items.update');
        Route::delete('/navigation/items/{navItem}', [NavigationController::class, 'destroyNav'])->name('navigation.items.destroy');
        Route::post('/navigation/socials', [NavigationController::class, 'storeSocial'])->name('navigation.socials.store');
        Route::put('/navigation/socials/{socialLink}', [NavigationController::class, 'updateSocial'])->name('navigation.socials.update');
        Route::delete('/navigation/socials/{socialLink}', [NavigationController::class, 'destroySocial'])->name('navigation.socials.destroy');

        /* Settings / Appearance */
        Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
    });
});
