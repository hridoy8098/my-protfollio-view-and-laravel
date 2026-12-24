<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogComment;
use App\Models\BlogPost;
use App\Models\BlogRating;
use App\Models\ContactMessage;
use App\Models\PortfolioItem;
use App\Models\Service;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Display the administrator dashboard with live content analytics.
     */
    public function __invoke(Request $request): Response
    {
        $connection = DB::connection();
        $databaseDriver = $connection->getDriverName();

        $databaseVersion = match ($databaseDriver) {
            'mysql', 'mariadb' => DB::selectOne('select version() as version')->version ?? 'MySQL',
            'sqlite' => DB::selectOne('select sqlite_version() as version')->version ?? 'SQLite',
            default => 'Connected',
        };

        $stats = [
            'totalUsers' => User::count(),
            'adminUsers' => User::where('is_admin', true)->count(),
            'databaseName' => $connection->getDatabaseName(),
            'databaseDriver' => $databaseDriver,
            'databaseVersion' => (string) $databaseVersion,
            'posts' => BlogPost::count(),
            'publishedPosts' => BlogPost::where('is_published', true)->count(),
            'blogViews' => (int) BlogPost::sum('views'),
            'comments' => BlogComment::count(),
            'pendingComments' => BlogComment::where('is_approved', false)->count(),
            'ratings' => BlogRating::count(),
            'messages' => ContactMessage::count(),
            'unreadMessages' => ContactMessage::where('is_read', false)->count(),
            'projects' => PortfolioItem::count(),
            'publishedProjects' => PortfolioItem::where('is_published', true)->count(),
            'services' => Service::count(),
            'skills' => Skill::count(),
        ];

        $recentUsers = User::query()
            ->latest()
            ->limit(6)
            ->get([
                'id',
                'name',
                'email',
                'is_admin',
                'created_at',
            ]);

        $topPosts = BlogPost::query()
            ->with('category')
            ->withCount('comments')
            ->with('ratings')
            ->orderByDesc('views')
            ->limit(6)
            ->get()
            ->map(fn (BlogPost $post) => $post->toAdminSummaryArray())
            ->all();

        $recentComments = BlogComment::query()
            ->with('post')
            ->latest()
            ->limit(6)
            ->get()
            ->map(fn (BlogComment $comment) => $comment->toAdminArray())
            ->all();

        $recentMessages = ContactMessage::query()
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn (ContactMessage $message) => $message->toAdminArray())
            ->all();

        return Inertia::render('Admin/Dashboard', [
            'stats' => $stats,
            'recentUsers' => $recentUsers,
            'topPosts' => $topPosts,
            'recentComments' => $recentComments,
            'recentMessages' => $recentMessages,
        ]);
    }
}
