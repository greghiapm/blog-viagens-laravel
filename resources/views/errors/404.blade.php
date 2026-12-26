<x-site-layout title="Página não encontrada" noindex :newsletter="false">
    <div class="pagina py-16">
        <h1 class="text-4xl font-black sm:text-6xl">Este lugar não está no mapa</h1>
        <p class="mt-4 max-w-prose text-lg text-suave">O endereço pode ter mudado ou o roteiro saiu do ar. Procure pelo nome do lugar.</p>
        <form action="{{ route('search') }}" role="search" class="mt-6 flex max-w-xl gap-2">
            <label for="q" class="sr-only">Lugar, assunto ou tag</label>
            <input id="q" name="q" type="search" placeholder="Lugar, assunto ou tag" class="campo"><button class="botao">Buscar</button>
        </form>
    </div>
</x-site-layout>
