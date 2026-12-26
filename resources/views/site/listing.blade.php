<x-site-layout :title="$heading" :description="$intro" :noindex="$searchTerm !== null">
    <div class="pagina py-10 sm:py-14">
        <h1 class="text-4xl font-black leading-tight tracking-tight sm:text-5xl">{{ $heading }}</h1>
        @if ($intro)<p class="mt-3 max-w-prose text-lg text-suave">{{ $intro }}</p>@endif

        @if ($searchTerm !== null)
            <form action="{{ route('search') }}" role="search" class="mt-6 flex max-w-xl gap-2">
                <label for="q" class="sr-only">Lugar, assunto ou tag</label>
                <input id="q" name="q" type="search" value="{{ $searchTerm }}" maxlength="80" placeholder="Lugar, assunto ou tag" class="campo">
                <button class="botao">Buscar</button>
            </form>
        @endif

        @if ($posts->isNotEmpty())
            <div class="mt-10 grid gap-x-12 gap-y-9 lg:grid-cols-2">
                @foreach ($posts as $post)<x-post-row :post="$post" heading="h2" />@endforeach
            </div>
            <div class="mt-10">{{ $posts->links() }}</div>
        @elseif ($searchTerm !== '')
            <div class="mt-10 max-w-prose text-lg">
                <p>{{ $searchTerm === null ? 'Ainda não há roteiros aqui.' : 'Nenhum roteiro com essas palavras. Tente o nome do estado ou uma palavra só, como “trilha”.' }}</p>
                <a href="{{ route('posts.index') }}" class="botao mt-5">Ver todos os roteiros</a>
            </div>
        @endif
    </div>
</x-site-layout>
