@if ($paginator->hasPages())
    <nav aria-label="Páginas" class="flex flex-wrap items-center gap-3">
        @unless ($paginator->onFirstPage())<a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="botao-claro">Anterior</a>@endunless
        <span class="px-1 pt-0.5 font-semibold">Página {{ $paginator->currentPage() }} de {{ $paginator->lastPage() }}</span>
        @if ($paginator->hasMorePages())<a href="{{ $paginator->nextPageUrl() }}" rel="next" class="botao-claro">Próxima</a>@endif
    </nav>
@endif
