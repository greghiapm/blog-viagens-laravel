@php
    $url = route('posts.show', $post);
    $social = $post->cover_path ? url($post->coverUrl('social')) : null;
    $jsonLd = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'BlogPosting',
        'headline' => $post->title,
        'description' => $post->excerpt,
        'image' => $social,
        'datePublished' => $post->published_at?->toAtomString(),
        'dateModified' => $post->updated_at->toAtomString(),
        'author' => ['@type' => 'Person', 'name' => $post->author->name],
        'mainEntityOfPage' => $url,
        'contentLocation' => $post->hasLocation() ? [
            '@type' => 'Place', 'name' => $post->location_name,
            'geo' => ['@type' => 'GeoCoordinates', 'latitude' => $post->latitude, 'longitude' => $post->longitude],
        ] : null,
    ]);
@endphp
<x-site-layout :title="$post->meta_title ?: $post->title" :description="$post->meta_description ?: $post->excerpt" :image="$social" type="article" :noindex="! $post->isLive()">
    <x-slot:head>
        <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
    </x-slot:head>

    @unless ($post->isLive())
        <p class="bg-faixa px-5 py-3 text-center font-bold text-tinta">Prévia: este post está como {{ mb_strtolower($post->statusLabel()) }} e só a equipe vê.</p>
    @endunless

    <article>
        <header class="pagina pb-8 pt-8 sm:pt-12">
            <a href="{{ route('categories.show', $post->category) }}" class="placa min-h-11 px-5 pb-1.5 pt-2.5">{{ $post->category->name }}</a>
            <h1 class="mt-5 max-w-4xl text-4xl font-black leading-[1.03] tracking-tight sm:text-6xl">{{ $post->title }}</h1>
            <p class="mt-4 max-w-2xl text-xl text-suave">{{ $post->excerpt }}</p>
            <p class="mt-5 font-semibold">Por {{ $post->author->name }}@if ($post->published_at), em {{ $post->published_at->translatedFormat('j \d\e F \d\e Y') }}@endif. Leitura de {{ $post->readingMinutes() }} min.</p>
        </header>

        <x-cover :post="$post" eager class="aspect-[4/3] w-full sm:aspect-[21/9]" />

        <div class="pagina grid gap-12 py-12 lg:grid-cols-[minmax(0,1fr)_20rem]">
            <div class="min-w-0">
                <div class="prosa max-w-[68ch]">{!! $post->body !!}</div>

                @if ($post->tags->isNotEmpty())
                    <ul class="mt-10 flex flex-wrap gap-2" aria-label="Tags">
                        @foreach ($post->tags as $tag)
                            <li><a href="{{ route('tags.show', $tag) }}" class="inline-flex min-h-11 items-center rounded-full bg-superficie px-4 pt-0.5 font-semibold hover:bg-agua">{{ $tag->name }}</a></li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <aside class="space-y-8 lg:sticky lg:top-6 lg:self-start">
                @if ($post->hasLocation())
                    <section aria-labelledby="onde">
                        <h2 id="onde" class="text-xl font-extrabold">Onde fica</h2>
                        <p class="mt-1 text-suave">{{ $post->location_name }}</p>
                        <div data-mapa data-lat="{{ $post->latitude }}" data-lng="{{ $post->longitude }}" role="region" aria-label="Mapa de {{ $post->location_name }}" class="mt-3 h-64 w-full rounded-md bg-agua"></div>
                        <a class="mt-2 inline-block py-2 font-bold text-link underline underline-offset-4" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&query={{ $post->latitude }},{{ $post->longitude }}">Abrir no Google Maps</a>
                    </section>
                @endif
                <section aria-labelledby="compartilhar" x-data="compartilhar(@js($post->title), @js($url))">
                    <h2 id="compartilhar" class="text-xl font-extrabold">Compartilhar</h2>
                    <div class="mt-3 flex flex-wrap gap-2">
                        <a class="botao-claro" target="_blank" rel="noopener" href="https://wa.me/?text={{ rawurlencode($post->title.' '.$url) }}">WhatsApp</a>
                        <a class="botao-claro" target="_blank" rel="noopener" href="https://www.facebook.com/sharer/sharer.php?u={{ rawurlencode($url) }}">Facebook</a>
                        <a class="botao-claro" target="_blank" rel="noopener" href="https://twitter.com/intent/tweet?text={{ rawurlencode($post->title) }}&url={{ rawurlencode($url) }}">X</a>
                        <button type="button" class="botao-claro" @click="copiar"><span x-text="copiado ? 'Link copiado' : 'Copiar link'" aria-live="polite">Copiar link</span></button>
                        <button type="button" class="botao-claro" x-cloak x-show="nativo" @click="abrir">Outros apps</button>
                    </div>
                </section>
            </aside>
        </div>
    </article>

    @if ($post->images->isNotEmpty())
        <section class="pagina pb-14" aria-labelledby="galeria"
            x-data="galeria(@js($post->images->map(fn ($i) => ['url' => $i->url(1600), 'legenda' => $i->caption])))">
            <h2 id="galeria" class="titulo">Galeria</h2>
            <div class="mt-6 grid grid-cols-2 gap-3 md:grid-cols-6">
                @foreach ($post->images as $i => $image)
                    <button type="button" @click="ver({{ $i }})" @class(['overflow-hidden rounded-md', 'col-span-2 md:col-span-3' => $i % 5 < 2, 'md:col-span-2' => $i % 5 > 1, 'col-span-2 md:col-span-6' => $loop->last && $i % 5 === 2])>
                        <img src="{{ $image->url() }}" loading="lazy" alt="{{ $image->caption ?: 'Foto '.($i + 1).' da galeria' }}" @class(['w-full bg-agua object-cover', 'aspect-[3/2]' => ! ($loop->last && $i % 5 === 2), 'aspect-[3/2] md:aspect-[3/1]' => $loop->last && $i % 5 === 2])>
                    </button>
                @endforeach
            </div>
            <dialog x-ref="janela" @keydown.arrow-right="mover(1)" @keydown.arrow-left="mover(-1)" @click.self="$refs.janela.close()"
                aria-label="Foto ampliada" class="m-auto w-full max-w-5xl bg-transparent p-3 text-white backdrop:bg-tinta/95">
                <img :src="fotos[atual].url" :alt="fotos[atual].legenda || ''" class="mx-auto max-h-[75vh] w-auto rounded-md">
                <p class="mt-3 text-center text-lg" x-text="fotos[atual].legenda"></p>
                <div class="mt-3 flex justify-center gap-2">
                    <button type="button" class="min-h-11 rounded-md bg-white px-5 pt-1 font-bold text-tinta" @click="mover(-1)">Anterior</button>
                    <button type="button" class="min-h-11 rounded-md bg-white px-5 pt-1 font-bold text-tinta" @click="mover(1)">Próxima</button>
                    <button type="button" class="min-h-11 rounded-md border-2 border-white px-5 pt-1 font-bold" @click="$refs.janela.close()">Fechar</button>
                </div>
            </dialog>
        </section>
    @endif

    @if ($post->isLive())
        <section id="comentarios" class="bg-superficie">
            <div class="pagina grid gap-12 py-14 lg:grid-cols-2">
                <div>
                    <h2 class="titulo">Comentários</h2>
                    @forelse ($post->approvedComments as $comment)
                        <div class="mt-6">
                            <p class="font-bold">{{ $comment->name }} <span class="font-normal text-suave">em {{ $comment->created_at->translatedFormat('j \d\e F') }}</span></p>
                            <p class="mt-1 max-w-prose whitespace-pre-line font-serif text-lg">{{ $comment->body }}</p>
                        </div>
                    @empty
                        <p class="mt-4 text-lg text-suave">Ninguém comentou ainda. Já foi? Conte como estava.</p>
                    @endforelse
                </div>
                <div>
                    <h3 class="text-2xl font-extrabold">Deixe o seu</h3>
                    @if (session('comment_status'))
                        <p role="status" class="mt-4 rounded-md bg-placa px-5 py-4 text-lg font-bold text-white">{{ session('comment_status') }}</p>
                    @else
                        <form method="POST" action="{{ route('comments.store', $post) }}#comentarios" class="mt-4 space-y-4">
                            @csrf
                            <x-honeypot />
                            <div class="grid gap-4 sm:grid-cols-2">
                                <x-field name="name" label="Nome" bag="comment"><input id="name" name="name" required maxlength="80" autocomplete="name" value="{{ old('name') }}" class="campo"></x-field>
                                <x-field name="email" label="E-mail" bag="comment" hint="Não aparece no site."><input id="email" name="email" type="email" required maxlength="150" autocomplete="email" value="{{ old('email') }}" class="campo"></x-field>
                            </div>
                            <x-field name="body" label="Comentário" bag="comment"><textarea id="body" name="body" rows="4" required maxlength="2000" class="campo">{{ old('body') }}</textarea></x-field>
                            <button class="botao">Enviar comentário</button>
                        </form>
                    @endif
                </div>
            </div>
        </section>
    @endif

    @if ($related->isNotEmpty())
        <section class="pagina py-14" aria-labelledby="mais">
            <h2 id="mais" class="titulo">Continue a viagem</h2>
            <div class="mt-6 grid gap-8 sm:grid-cols-3">
                @foreach ($related as $item)
                    <article class="group relative">
                        <x-cover :post="$item" sizes="(min-width: 640px) 33vw, 100vw" class="aspect-[3/2] w-full rounded-md" />
                        <h3 class="mt-3 text-xl font-extrabold leading-tight"><a href="{{ route('posts.show', $item) }}" class="decoration-faixa decoration-4 underline-offset-4 after:absolute after:inset-0 group-hover:underline">{{ $item->title }}</a></h3>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
</x-site-layout>
