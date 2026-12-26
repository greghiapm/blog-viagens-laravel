<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Services\BrazilMap;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $live = fn () => Post::published()->with(['category', 'author']);

        $featured = $live()->where('is_featured', true)->latest('published_at')->limit(3)->get();

        return view('site.home', [
            'pins' => $live()->whereNotNull('latitude')->whereNotNull('longitude')
                ->orderByDesc('is_featured')->latest('published_at')->limit(12)->get()
                ->map(fn (Post $post) => ['post' => $post, ...BrazilMap::project($post->latitude, $post->longitude)]),
            'featured' => $featured,
            'recent' => $live()->whereKeyNot($featured->modelKeys())->latest('published_at')->limit(6)->get(),
            'categories' => Category::withCount(['posts' => fn ($q) => $q->published()])
                ->orderBy('name')->get()->where('posts_count', '>', 0),
            'states' => BrazilMap::states(),
        ]);
    }
}
