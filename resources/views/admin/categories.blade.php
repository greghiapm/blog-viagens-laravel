<x-admin-layout title="Categorias">
    <div class="grid gap-12 xl:grid-cols-[minmax(0,1fr)_20rem]">
        <ul class="divide-y divide-linha border-y border-linha">
            @foreach ($categories as $category)
                <li class="py-5">
                    <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="grid items-end gap-3 md:grid-cols-[1fr_2fr_auto]">
                        @csrf @method('PUT')
                        <label class="font-bold">Nome<input name="name" required maxlength="60" value="{{ $category->name }}" class="campo mt-1.5 font-normal"></label>
                        <label class="font-bold">Descrição<input name="description" maxlength="200" value="{{ $category->description }}" class="campo mt-1.5 font-normal"></label>
                        <button class="botao-claro">Salvar</button>
                    </form>
                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="mt-2 flex items-center gap-4 text-sm text-suave">
                        @csrf @method('DELETE') {{ $category->posts_count }} {{ $category->posts_count === 1 ? 'post' : 'posts' }}
                        <button class="min-h-11 font-bold text-erro underline underline-offset-4">Excluir</button>
                    </form>
                </li>
            @endforeach
        </ul>
        <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-4 self-start rounded-lg bg-superficie p-5">
            @csrf
            <h2 class="text-xl font-extrabold">Nova categoria</h2>
            <x-field name="name" label="Nome"><input id="name" name="name" required maxlength="60" class="campo"></x-field>
            <x-field name="description" label="Descrição"><textarea id="description" name="description" maxlength="200" rows="3" class="campo"></textarea></x-field>
            <button class="botao">Criar categoria</button>
        </form>
    </div>
</x-admin-layout>
