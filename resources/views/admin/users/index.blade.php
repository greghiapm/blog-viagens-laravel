<x-admin-layout title="Usuários">
    <x-slot:actions><a href="{{ route('admin.users.create') }}" class="botao">Criar usuário</a></x-slot:actions>
    <ul class="divide-y divide-linha border-y border-linha">
        @foreach ($users as $user)
            <li class="flex flex-wrap items-center justify-between gap-3 py-4">
                <div><p class="text-lg font-bold">{{ $user->name }}</p><p class="text-suave">{{ $user->role->label() }}, {{ $user->email }}, {{ $user->posts_count }} {{ $user->posts_count === 1 ? 'post' : 'posts' }}</p></div>
                @unless ($user->isDemo())<a href="{{ route('admin.users.edit', $user) }}" class="botao-claro">Editar</a>@endunless
            </li>
        @endforeach
    </ul>
    <section class="mt-10 max-w-prose">
        <h2 class="text-xl font-extrabold">O que cada papel pode fazer</h2>
        <dl class="mt-3 space-y-2">
            <div><dt class="inline font-bold">Autor:</dt> <dd class="inline">escreve e edita os próprios posts.</dd></div>
            <div><dt class="inline font-bold">Editor:</dt> <dd class="inline">edita todos os posts, escolhe os destaques e cuida de comentários, categorias e tags.</dd></div>
            <div><dt class="inline font-bold">Administrador:</dt> <dd class="inline">faz tudo isso e também cuida de usuários, mensagens e newsletter.</dd></div>
        </dl>
    </section>
</x-admin-layout>
