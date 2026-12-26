<x-admin-layout title="Mensagens">
    <ul class="divide-y divide-linha border-y border-linha">
        @forelse ($messages as $message)
            <li class="py-5">
                <h2 class="text-lg font-bold">{{ $message->subject }} @unless ($message->read_at)<span class="ml-1 rounded-full bg-faixa px-2.5 pb-0.5 pt-1 text-sm text-tinta">Nova</span>@endunless</h2>
                <p class="text-suave">{{ $message->name }}, {{ $message->email }}, {{ $message->created_at->diffForHumans() }}</p>
                <p class="mt-2 max-w-prose whitespace-pre-line font-serif text-lg">{{ $message->message }}</p>
                <div class="mt-3 flex flex-wrap gap-2">
                    <a class="botao" href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: '.$message->subject) }}">Responder por e-mail</a>
                    <form method="POST" action="{{ route('admin.messages.update', $message) }}">@csrf @method('PATCH') <button class="botao-claro">{{ $message->read_at ? 'Marcar como não lida' : 'Marcar como lida' }}</button></form>
                    <form method="POST" action="{{ route('admin.messages.destroy', $message) }}">@csrf @method('DELETE') <button class="min-h-11 px-3 font-bold text-erro underline underline-offset-4">Excluir</button></form>
                </div>
            </li>
        @empty
            <li class="py-8 text-lg">Nenhuma mensagem. O que chega pela página de contato aparece aqui.</li>
        @endforelse
    </ul>
    <div class="mt-6">{{ $messages->links() }}</div>
</x-admin-layout>
