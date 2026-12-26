<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CommentStatus;
use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CommentController extends Controller
{
    public function index(Request $request): View
    {
        $status = CommentStatus::tryFrom((string) $request->string('status')) ?? CommentStatus::Pending;
        $visible = fn () => Comment::visibleTo($request->user());

        return view('admin.comments', [
            'comments' => $visible()->with('post')->where('status', $status)->latest()->paginate(20)->withQueryString(),
            'status' => $status,
            'counts' => $visible()->toBase()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
        ]);
    }

    public function update(Request $request, Comment $comment): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::enum(CommentStatus::class)]]);
        $comment->status = CommentStatus::from($data['status']);
        $comment->save();

        return back()->with('status', match ($comment->status) {
            CommentStatus::Approved => 'Comentário aprovado. Já aparece no post.',
            CommentStatus::Rejected => 'Comentário recusado.',
            CommentStatus::Pending => 'Comentário voltou para a fila.',
        });
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        $comment->delete();

        return back()->with('status', 'Comentário excluído.');
    }
}
