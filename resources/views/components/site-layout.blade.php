@props(['title' => null, 'description' => null, 'image' => null, 'type' => 'website', 'noindex' => false, 'newsletter' => true])
@php
    $fullTitle = $title ? "$title | ".config('app.name') : config('app.name').' | '.config('blog.tagline');
    $description ??= config('blog.description');
    $page = request()->integer('page');
    $canonical = url()->current().($page > 1 ? "?page=$page" : '');
@endphp
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ $canonical }}">
    @if ($noindex)<meta name="robots" content="noindex">@endif
    <meta property="og:site_name" content="{{ config('app.name') }}">
    <meta property="og:locale" content="pt_BR">
    <meta property="og:type" content="{{ $type }}">
    <meta property="og:title" content="{{ $title ?? config('app.name') }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ url($image ?? '/social.png') }}">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="alternate" type="application/rss+xml" title="{{ config('app.name') }}" href="{{ route('feed') }}">
    <x-theme-head />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{ $head ?? '' }}
</head>
<body class="flex min-h-screen flex-col">
    <a href="#conteudo" class="sr-only focus:not-sr-only focus:absolute focus:z-50 focus:bg-faixa focus:p-3 focus:font-bold focus:text-tinta">Ir para o conteúdo</a>

    <header x-data="{ aberto: false }" @keydown.escape="aberto = false" class="relative z-20 bg-fundo">
        <div class="pagina flex h-16 items-center gap-2">
            <a href="{{ route('home') }}" class="mr-auto flex items-center gap-2.5 text-xl font-black tracking-tight">
                <x-logo /> <span class="pt-1">{{ config('app.name') }}</span>
            </a>
            <nav aria-label="Principal" class="hidden items-center gap-5 pt-1 font-semibold lg:flex">
                @foreach ($menuCategories as $category)
                    <a class="underline-offset-8 hover:underline" href="{{ route('categories.show', $category) }}">{{ $category->name }}</a>
                @endforeach
                <a class="underline-offset-8 hover:underline" href="{{ route('about') }}">Sobre</a>
                <a class="underline-offset-8 hover:underline" href="{{ route('contact') }}">Contato</a>
            </nav>
            <a href="{{ route('search') }}" class="grid size-11 place-items-center rounded-md hover:bg-superficie lg:ml-3" aria-label="Buscar">
                <svg viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m15.5 15.5 5 5"/></svg>
            </a>
            <x-theme-button />
            <button type="button" class="grid size-11 place-items-center rounded-md hover:bg-superficie lg:hidden" @click="aberto = !aberto" :aria-expanded="aberto.toString()" aria-controls="menu" aria-label="Menu">
                <svg viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path x-show="!aberto" d="M4 7h16M4 12h16M4 17h16"/><path x-cloak x-show="aberto" d="m6 6 12 12M18 6 6 18"/></svg>
            </button>
        </div>
        <nav id="menu" x-cloak x-show="aberto" aria-label="Menu" class="absolute inset-x-0 border-b-4 border-faixa bg-fundo pb-4 lg:hidden">
            <div class="pagina flex flex-col text-lg font-bold">
                <a class="py-2.5" href="{{ route('posts.index') }}">Todos os roteiros</a>
                @foreach ($menuCategories as $category)
                    <a class="py-2.5" href="{{ route('categories.show', $category) }}">{{ $category->name }}</a>
                @endforeach
                <a class="py-2.5" href="{{ route('about') }}">Sobre</a>
                <a class="py-2.5" href="{{ route('contact') }}">Contato</a>
            </div>
        </nav>
    </header>

    <main id="conteudo" class="flex-1">{{ $slot }}</main>

    @if ($newsletter)
        <section id="newsletter" class="bg-faixa text-tinta">
            <div class="pagina grid items-center gap-6 py-12 md:grid-cols-2">
                <div>
                    <h2 class="titulo">Um roteiro novo no seu e-mail</h2>
                    <p class="mt-2 max-w-md text-lg">Você recebe quando sai um post. Para parar, basta um clique no próprio e-mail.</p>
                </div>
                @if (session('newsletter_status'))
                    <p role="status" class="text-xl font-bold">{{ session('newsletter_status') }}</p>
                @else
                    <form method="POST" action="{{ route('newsletter.store') }}#newsletter">
                        @csrf
                        <x-honeypot />
                        <label for="newsletter_email" class="mb-1.5 block font-bold">Seu e-mail</label>
                        <div class="flex flex-col gap-2 sm:flex-row">
                            <input id="newsletter_email" name="newsletter_email" type="email" required maxlength="150" autocomplete="email" value="{{ old('newsletter_email') }}"
                                class="min-h-12 flex-1 rounded-md border-2 border-tinta bg-white text-tinta focus:border-tinta focus:ring-tinta" @error('newsletter_email', 'newsletter') aria-invalid="true" aria-describedby="newsletter-erro" @enderror>
                            <button class="min-h-12 rounded-md bg-tinta px-6 pt-1 font-bold text-white hover:bg-tinta/90">Assinar</button>
                        </div>
                        @error('newsletter_email', 'newsletter')<p id="newsletter-erro" class="mt-2 font-bold">{{ $message }}</p>@enderror
                    </form>
                @endif
            </div>
        </section>
    @endif

    <footer class="bg-tinta text-white">
        <div class="pagina flex flex-col gap-6 py-10 md:flex-row md:items-start md:justify-between">
            <div class="max-w-md">
                <p class="flex items-center gap-2.5 text-lg font-black"><x-logo class="h-7 w-auto" /> <span class="pt-1">{{ config('app.name') }}</span></p>
                @if (config('blog.demo'))
                    <p class="mt-3 text-white/80">Projeto de demonstração feito para portfólio. Os textos e as ilustrações são de exemplo: confirme horários e regras antes de viajar.</p>
                @endif
            </div>
            <nav aria-label="Rodapé" class="flex flex-wrap gap-x-6 gap-y-3 font-semibold">
                <a class="underline-offset-4 hover:underline" href="{{ route('posts.index') }}">Roteiros</a>
                <a class="underline-offset-4 hover:underline" href="{{ route('about') }}">Sobre</a>
                <a class="underline-offset-4 hover:underline" href="{{ route('contact') }}">Contato</a>
                <a class="underline-offset-4 hover:underline" href="{{ route('feed') }}">RSS</a>
                <a class="underline-offset-4 hover:underline" href="{{ route('admin.dashboard') }}">Painel</a>
            </nav>
        </div>
    </footer>
</body>
</html>
