<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function __invoke(Request $request, Post $post): RedirectResponse
    {
        abort_unless($post->isLive(), 404);

        $data = $request->validateWithBag('comment', [
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:150'],
            'body' => ['required', 'string', 'min:3', 'max:2000'],
        ], attributes: ['body' => 'comentário']);

        // Campo invisível: quem preenche é robô. Respondemos igual e descartamos.
        if (! $request->filled('website')) {
            $post->comments()->create($data);
        }

        return to_route('posts.show', $post)->withFragment('comentarios')
            ->with('comment_status', 'Comentário enviado. Ele aparece aqui depois de aprovado.');
    }
}
