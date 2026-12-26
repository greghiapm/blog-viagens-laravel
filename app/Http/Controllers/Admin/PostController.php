<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PostStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Services\HtmlCleaner;
use App\Services\ImageStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PostController extends Controller
{
    public function __construct(private ImageStore $images, private HtmlCleaner $cleaner) {}

    public function index(Request $request): View
    {
        $status = PostStatus::tryFrom((string) $request->string('status'));
        $term = trim((string) $request->string('q'));

        return view('admin.posts.index', [
            'posts' => Post::with(['category', 'author'])->withSum('views', 'views')
                ->unless($request->user()->canEditEverything(), fn ($q) => $q->whereBelongsTo($request->user(), 'author'))
                ->when($status, fn ($q) => $q->where('status', $status))
                ->when($term !== '', fn ($q) => $q->search($term))
                ->latest('updated_at')->paginate(15)->withQueryString(),
            'status' => $status,
            'term' => $term,
        ]);
    }

    public function create(): View
    {
        return $this->form(new Post(['status' => PostStatus::Draft]));
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $post = new Post;
        $post->author()->associate($request->user());
        $this->save($post, $request);

        return to_route('admin.posts.edit', $post)->with('status', $this->savedMessage($post));
    }

    public function edit(Post $post): View
    {
        Gate::authorize('update', $post);

        return $this->form($post->load(['tags', 'images']));
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        Gate::authorize('update', $post);
        $this->save($post, $request);

        return to_route('admin.posts.edit', $post)->with('status', $this->savedMessage($post));
    }

    public function destroy(Post $post): RedirectResponse
    {
        Gate::authorize('delete', $post);

        $paths = [$post->cover_path, ...$post->images()->pluck('path')];
        $post->delete();
        array_map($this->images->delete(...), $paths);

        return to_route('admin.posts.index')->with('status', 'Post excluído.');
    }

    private function form(Post $post): View
    {
        return view('admin.posts.form', [
            'post' => $post,
            'categories' => Category::orderBy('name')->get(),
            'allTags' => Tag::orderBy('name')->pluck('name'),
        ]);
    }

    private function save(Post $post, PostRequest $request): void
    {
        $data = $request->safe()->except(['tags', 'cover', 'gallery', 'captions', 'is_featured']);
        $data['body'] = $this->cleaner->clean($data['body']);
        $data['slug'] = Post::uniqueSlug($data['slug'] ?? $data['title'], $post->id);

        if ($data['status'] === PostStatus::Published->value) {
            $data['published_at'] ??= $post->published_at ?? now();
        }
        if (Gate::allows('feature', Post::class)) {
            $data['is_featured'] = $request->boolean('is_featured');
        }

        $post->fill($data);
        $oldCover = null;
        if ($request->hasFile('cover')) {
            $oldCover = $post->cover_path;
            $post->cover_path = $this->images->store($request->file('cover')->getRealPath(), 'posts');
        }
        $post->save();
        $this->images->delete($oldCover);

        $post->tags()->sync(Tag::idsFromList($request->validated('tags')));

        foreach ($request->validated('captions', []) as $id => $caption) {
            $post->images()->whereKey($id)->update(['caption' => $caption]);
        }
        $position = (int) $post->images()->max('position');
        foreach ($request->file('gallery', []) as $file) {
            $post->images()->create(['path' => $this->images->store($file->getRealPath(), 'galeria'), 'position' => ++$position]);
        }
    }

    private function savedMessage(Post $post): string
    {
        return match ($post->statusLabel()) {
            'Agendado' => 'Post agendado para '.$post->published_at->translatedFormat('j \d\e F \à\s H:i').'.',
            'Publicado' => 'Post publicado.',
            default => 'Rascunho salvo.',
        };
    }
}
