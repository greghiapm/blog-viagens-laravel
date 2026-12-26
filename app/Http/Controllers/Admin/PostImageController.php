<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostImage;
use App\Services\ImageStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class PostImageController extends Controller
{
    public function __invoke(PostImage $image, ImageStore $images): RedirectResponse
    {
        Gate::authorize('update', Post::findOrFail($image->post_id));

        $image->delete();
        $images->delete($image->path);

        return back()->with('status', 'Foto removida da galeria.');
    }
}
