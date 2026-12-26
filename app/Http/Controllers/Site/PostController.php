<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        return $this->listing(Post::query(), 'Todos os roteiros', 'Do mais recente ao mais antigo.');
    }

    public function category(Category $category): View
    {
        return $this->listing($category->posts()->getQuery(), $category->name, $category->description);
    }

    public function tag(Tag $tag): View
    {
        return $this->listing(
            Post::whereHas('tags', fn ($q) => $q->whereKey($tag->id)),
            'Roteiros com a tag '.$tag->name,
        );
    }

    public function search(Request $request): View
    {
        $term = Str::limit(trim((string) $request->string('q')), 80, '');

        return $this->listing(
            Post::query()->when($term !== '', fn ($q) => $q->search($term), fn ($q) => $q->whereRaw('1 = 0')),
            $term === '' ? 'Buscar roteiros' : "Resultados para “{$term}”",
            searchTerm: $term,
        );
    }

    public function show(Request $request, Post $post): View
    {
        // Quem pode editar vê a prévia do rascunho; para os demais ele não existe.
        abort_unless($post->isLive() || $request->user()?->can('update', $post), 404);

        if ($post->isLive() && ! $request->session()->has("seen.{$post->id}")) {
            $request->session()->put("seen.{$post->id}", true);
            $post->recordView();
        }

        $post->load(['category', 'author', 'tags', 'images', 'approvedComments']);

        return view('site.post', [
            'post' => $post,
            'related' => Post::published()->with(['category', 'author'])->whereKeyNot($post->id)
                ->orderByRaw('case when category_id = ? then 0 else 1 end', [$post->category_id])
                ->latest('published_at')->limit(3)->get(),
        ]);
    }

    private function listing(Builder $query, string $heading, ?string $intro = null, ?string $searchTerm = null): View
    {
        return view('site.listing', [
            'posts' => $query->published()->with(['category', 'author'])
                ->latest('published_at')->paginate(9)->withQueryString(),
            'heading' => $heading,
            'intro' => $intro,
            'searchTerm' => $searchTerm,
        ]);
    }
}
