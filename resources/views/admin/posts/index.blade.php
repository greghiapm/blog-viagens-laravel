<x-admin-layout title="Posts">
    <x-slot:actions><a href="{{ route('admin.posts.create') }}" class="botao">Escrever post</a></x-slot:actions>

    <form class="mb-6 flex flex-wrap items-end gap-3">
        <x-field name="q" label="Buscar" class="min-w-52 flex-1 sm:max-w-sm"><input id="q" name="q" type="search" value="{{ $term }}" class="campo"></x-field>
        <x-field name="status" label="Situação">
            <select id="status" name="status" class="campo pr-10">
                <option value="">Todos</option>
                @foreach (\App\Enums\PostStatus::cases() as $case)<option value="{{ $case->value }}" @selected($status === $case)>{{ $case->label() }}</option>@endforeach
            </select>
        </x-field>
        <button class="botao-claro">Filtrar</button>
    </form>

    <ul class="divide-y divide-linha border-y border-linha">
        @forelse ($posts as $post)
            <li class="flex items-center gap-4 py-4">
                <x-cover :post="$post" sizes="80px" class="hidden h-14 w-20 shrink-0 rounded sm:grid" />
                <div class="min-w-0 flex-1">
                    <a href="{{ route('admin.posts.edit', $post) }}" class="text-lg font-bold underline-offset-4 hover:underline">{{ $post->title }}</a>
                    <p class="text-sm text-suave">{{ $post->category->name }}, por {{ $post->author->name }}. {{ $post->published_at ? 'Data: '.$post->published_at->format('d/m/Y').'.' : '' }} {{ (int) $post->views_sum_views }} visitas.</p>
                </div>
                <span @class(['shrink-0 rounded-full px-3 pb-0.5 pt-1 text-sm font-bold', 'bg-placa text-white' => $post->isLive(), 'bg-faixa text-tinta' => ! $post->isLive()])>{{ $post->statusLabel() }}</span>
            </li>
        @empty
            <li class="py-8 text-lg">Nenhum post por aqui. <a class="font-bold text-link underline underline-offset-4" href="{{ route('admin.posts.create') }}">Escreva o primeiro</a>.</li>
        @endforelse
    </ul>
    <div class="mt-6">{{ $posts->links() }}</div>
</x-admin-layout>
