@props(['title'])
@php
    $links = array_filter([
        ['admin.dashboard', 'Resumo', 'admin.dashboard', true],
        ['admin.posts.index', 'Posts', 'admin.posts.*', true],
        ['admin.comments.index', 'Comentários', 'admin.comments.*', Gate::allows('edit-everything')],
        ['admin.categories.index', 'Categorias', 'admin.categories.*', Gate::allows('edit-everything')],
        ['admin.tags.index', 'Tags', 'admin.tags.*', Gate::allows('edit-everything')],
        ['admin.messages.index', 'Mensagens', 'admin.messages.*', Gate::allows('manage-site')],
        ['admin.subscribers.index', 'Newsletter', 'admin.subscribers.*', Gate::allows('manage-site')],
        ['admin.users.index', 'Usuários', 'admin.users.*', Gate::allows('manage-site')],
        ['admin.profile.edit', 'Meu perfil', 'admin.profile.*', true],
    ], fn ($link) => $link[3]);
@endphp
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
    <title>{{ $title }} | Painel {{ config('app.name') }}</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <x-theme-head />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen lg:grid lg:grid-cols-[15rem_minmax(0,1fr)]">
    <header x-data="{ aberto: false }" class="bg-tinta text-white lg:min-h-screen">
        <div class="lg:sticky lg:top-0">
            <div class="flex h-16 items-center justify-between px-5">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 text-lg font-black"><x-logo class="h-7 w-auto" /> <span class="pt-1">{{ config('app.name') }}</span></a>
                <button type="button" class="min-h-11 rounded-md border-2 border-white/40 px-4 pt-1 font-bold lg:hidden" @click="aberto = !aberto" :aria-expanded="aberto.toString()" aria-controls="menu-painel">Menu</button>
            </div>
            <nav id="menu-painel" aria-label="Painel" class="px-3 pb-5 max-lg:hidden" :class="aberto && 'max-lg:!block'">
                @foreach ($links as [$route, $label, $pattern])
                    <a href="{{ route($route) }}" @if (request()->routeIs($pattern)) aria-current="page" @endif
                        @class(['flex min-h-11 items-center rounded-md px-3 pt-0.5 font-semibold', 'bg-faixa text-tinta' => request()->routeIs($pattern), 'hover:bg-white/10' => ! request()->routeIs($pattern)])>{{ $label }}</a>
                @endforeach
                <div class="mt-4 border-t border-white/20 pt-4">
                    <a href="{{ route('home') }}" class="flex min-h-11 items-center rounded-md px-3 font-semibold hover:bg-white/10">Ver o blog</a>
                    <form method="POST" action="{{ route('logout') }}">@csrf <button class="flex min-h-11 w-full items-center rounded-md px-3 font-semibold hover:bg-white/10">Sair</button></form>
                </div>
            </nav>
        </div>
    </header>
    <main class="min-w-0 px-5 py-8 sm:px-8 lg:px-10">
        @if (auth()->user()->isDemo())
            <p class="mb-6 rounded-md bg-superficie px-4 py-3">Você está na demonstração. Os números e os nomes são de exemplo, e nada que você envia é salvo.</p>
        @endif
        @if (session('status'))<p role="status" class="mb-6 rounded-md bg-placa px-4 py-3 font-bold text-white">{{ session('status') }}</p>@endif
        @if (session('warning'))<p role="alert" class="mb-6 rounded-md bg-faixa px-4 py-3 font-bold text-tinta">{{ session('warning') }}</p>@endif
        <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <h1 class="titulo">{{ $title }}</h1>
            {{ $actions ?? '' }}
        </div>
        {{ $slot }}
    </main>
</body>
</html>
