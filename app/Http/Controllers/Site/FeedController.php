<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Response;

class FeedController extends Controller
{
    public function sitemap(): Response
    {
        return response()->view('site.sitemap', [
            'posts' => Post::published()->latest('published_at')->get(['slug', 'updated_at']),
            'categories' => Category::whereHas('posts', fn ($q) => $q->published())->get(['slug']),
        ])->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function rss(): Response
    {
        return response()->view('site.rss', [
            'posts' => Post::published()->with('category')->latest('published_at')->limit(20)->get(),
        ])->header('Content-Type', 'application/rss+xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        return response("User-agent: *\nDisallow: /painel\nDisallow: /entrar\n\nSitemap: ".route('sitemap')."\n")
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
