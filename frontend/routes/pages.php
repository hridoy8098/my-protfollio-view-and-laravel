<?php

use App\Http\Controllers\PublicBlogController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Public Page Routes
|--------------------------------------------------------------------------
|
| Every sidebar entry has its own dedicated page. These public pages live in
| their own route file so the admin routes in web.php stay independent from
| the public site pages. Featured Projects uses /featured-projects because
| /portfolio is the public image folder.
|
*/

Route::get('/about', fn () => Inertia::render('About'))->name('pages.about');
Route::get('/skills', fn () => Inertia::render('Skills'))->name('pages.skills');
Route::get('/resume', fn () => Inertia::render('Resume'))->name('pages.resume');
Route::get('/featured-projects', fn () => Inertia::render('Portfolio'))->name('pages.portfolio');
Route::get('/blog', [PublicBlogController::class, 'index'])->name('pages.blog');
Route::get('/blog/{slug}', [PublicBlogController::class, 'show'])->name('pages.blog.show');
Route::get('/services', fn () => Inertia::render('Services'))->name('pages.services');
Route::get('/contact', fn () => Inertia::render('Contact'))->name('pages.contact');
