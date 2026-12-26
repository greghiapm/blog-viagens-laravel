<x-admin-layout title="Comentários">
    <nav aria-label="Situação" class="mb-6 flex flex-wrap gap-2">
        @foreach (\App\Enums\CommentStatus::cases() as $case)
            <a href="{{ route('admin.comments.index', ['status' => $case->value]) }}" @if ($status === $case) aria-current="page" @endif
                @class(['inline-flex min-h-11 items-center rounded-full px-4 pt-0.5 font-bold', 'bg-texto text-fundo' => $status === $case, 'bg-superficie' => $status !== $case])>{{ $case->label() }} ({{ $counts[$case->value] ?? 0 }})</a>
        @endforeach
    </nav>
    <ul class="divide-y divide-linha border-y border-linha">
        @forelse ($comments as $comment)
            <li class="py-5">
                <p class="font-bold">{{ $comment->name }} <span class="font-normal text-suave">{{ $comment->email }}, {{ $comment->created_at->diffForHumans() }}</span></p>
                <p class="text-sm">Em <a class="text-link underline underline-offset-4" href="{{ route('posts.show', $comment->post) }}">{{ $comment->post->title }}</a></p>
                <p class="mt-2 max-w-prose whitespace-pre-line font-serif text-lg">{{ $comment->body }}</p>
                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach ([['approved', 'Aprovar'], ['rejected', 'Recusar']] as [$value, $label])
                        @if ($status->value !== $value)
                            <form method="POST" action="{{ route('admin.comments.update', $comment) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="{{ $value }}"><button @class(['botao' => $value === 'approved', 'botao-claro' => $value !== 'approved'])>{{ $label }}</button></form>
                        @endif
                    @endforeach
                    <form method="POST" action="{{ route('admin.comments.destroy', $comment) }}">@csrf @method('DELETE') <button class="min-h-11 px-3 font-bold text-erro underline underline-offset-4">Excluir</button></form>
                </div>
            </li>
        @empty
            <li class="py-8 text-lg">{{ $status === \App\Enums\CommentStatus::Pending ? 'Nada para aprovar. Os comentários novos chegam aqui primeiro.' : 'Nenhum comentário nesta lista.' }}</li>
        @endforelse
    </ul>
    <div class="mt-6">{{ $comments->links() }}</div>
</x-admin-layout>
