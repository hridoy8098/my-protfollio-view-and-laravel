<?php
$cats = App\Models\BlogCategory::withCount('posts')->get();
foreach ($cats as $c) echo $c->id.' | '.$c->value.' | '.$c->label.' | posts='.$c->posts_count.PHP_EOL;
foreach (App\Models\BlogPost::orderBy('position')->get() as $p) echo $p->id.' | pos='.$p->position.' | featured='.(int)$p->is_featured.' | views='.$p->views.' | '.$p->slug.' | cat='.$p->blog_category_id.PHP_EOL;
