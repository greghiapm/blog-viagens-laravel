<x-site-layout title="Sair da newsletter" noindex :newsletter="false">
    <div class="pagina py-14">
        <h1 class="titulo">{{ $done ? 'Você saiu da newsletter' : 'Sair da newsletter?' }}</h1>
        @if ($done)
            <p class="mt-3 text-lg">Não enviaremos mais e-mails para este endereço.</p>
        @else
            <form method="POST" action="{{ $action }}" class="mt-6">@csrf <button class="botao">Sair da newsletter</button></form>
        @endif
    </div>
</x-site-layout>
