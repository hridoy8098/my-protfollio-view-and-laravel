<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use App\Models\BlogPost;
use App\Models\BlogCategory;
echo "posts: ".BlogPost::count().PHP_EOL;
echo "published: ".BlogPost::where("is_published", true)->count().PHP_EOL;
echo "featured: ".BlogPost::where("is_featured", true)->count().PHP_EOL;
echo "categories: ".BlogCategory::count().PHP_EOL;
echo "sample slugs: ".implode(", ", BlogPost::orderBy("position")->pluck("slug")->take(6)->all()).PHP_EOL;
echo "featured slugs: ".implode(", ", BlogPost::where("is_featured", true)->pluck("slug")->all()).PHP_EOL;
