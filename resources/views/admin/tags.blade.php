<x-admin-layout title="Tags">
    <p class="mb-6 max-w-prose text-suave">Tags novas são criadas ao escrever um post. Aqui você corrige o nome ou exclui.</p>
    @error('name')<p role="alert" class="mb-6 font-bold text-erro">{{ $message }}</p>@enderror
    <ul class="grid gap-x-10 gap-y-5 md:grid-cols-2">
        @forelse ($tags as $tag)
            <li class="flex items-end gap-2">
                <form method="POST" action="{{ route('admin.tags.update', $tag) }}" class="flex flex-1 items-end gap-2">
                    @csrf @method('PUT')
                    <label class="flex-1 text-sm text-suave">{{ $tag->posts_count }} {{ $tag->posts_count === 1 ? 'post' : 'posts' }}<input name="name" aria-label="Nome da tag" required maxlength="40" value="{{ $tag->name }}" class="campo mt-1"></label>
                    <button class="botao-claro">Salvar</button>
                </form>
                <form method="POST" action="{{ route('admin.tags.destroy', $tag) }}">@csrf @method('DELETE') <button class="min-h-11 px-2 font-bold text-erro underline underline-offset-4">Excluir</button></form>
            </li>
        @empty
            <li>Nenhuma tag ainda.</li>
        @endforelse
    </ul>
</x-admin-layout>
