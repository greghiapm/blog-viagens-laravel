<x-site-layout>
    <section class="overflow-hidden bg-agua" x-data="{ ativo: 0 }" aria-labelledby="titulo-mapa">
        <div class="pagina grid gap-x-10 py-8 lg:grid-cols-[minmax(0,5fr)_minmax(0,6fr)] lg:py-12">
            <h1 id="titulo-mapa" class="text-[2.6rem] font-black leading-[.98] tracking-tight sm:text-6xl lg:self-end lg:text-[4.25rem]">Abra o mapa e escolha a próxima viagem</h1>

            <div class="mx-auto mt-6 w-full max-w-md lg:row-span-2 lg:mt-0 lg:max-w-none">
                <svg viewBox="-6 -6 806 806" class="h-auto w-full" role="group" aria-label="Mapa do Brasil com os roteiros do blog">
                    @foreach ($states as $state)
                        @php $here = $pins->keys()->filter(fn ($i) => $pins[$i]['post']->state === $state['uf'])->values(); @endphp
                        <path d="{{ $state['d'] }}" @class(['mapa-estado', 'ativo' => $here->contains(0)]) @if ($here->isNotEmpty()) :class="{ ativo: {{ $here->toJson() }}.includes(ativo) }" @endif />
                    @endforeach
                    @foreach ($pins as $i => $pin)
                        <a href="{{ route('posts.show', $pin['post']) }}" aria-label="{{ $pin['post']->title }}" class="group outline-none"
                            @mouseenter="ativo = {{ $i }}" @focus="ativo = {{ $i }}"
                            @click="if (ativo !== {{ $i }} || matchMedia('(hover: none)').matches) { $event.preventDefault(); ativo = {{ $i }} }">
                            <circle cx="{{ $pin['x'] }}" cy="{{ $pin['y'] }}" r="44" fill="transparent" />
                            <circle cx="{{ $pin['x'] }}" cy="{{ $pin['y'] }}" r="{{ $i ? 13 : 20 }}" :r="ativo === {{ $i }} ? 20 : 13" fill="#FFC629" stroke="#14304F" stroke-width="6" class="transition-all group-focus-visible:stroke-white" />
                        </a>
                    @endforeach
                </svg>
            </div>

            <div class="mt-4 lg:mt-8" aria-live="polite">
                @foreach ($pins as $i => $pin)
                    <article x-show="ativo === {{ $i }}" @if ($i) x-cloak @endif class="grid grid-cols-[7rem_1fr] gap-4 sm:grid-cols-[13rem_1fr] sm:gap-6">
                        <x-cover :post="$pin['post']" :eager="$i === 0" sizes="(min-width: 640px) 208px, 112px" class="aspect-[4/5] w-full rounded-md" />
                        <div>
                            <p class="font-semibold">{{ $pin['post']->location_name }}</p>
                            <h2 class="mt-1 text-2xl font-extrabold leading-tight sm:text-3xl">{{ $pin['post']->title }}</h2>
                            <p class="mt-2 hidden sm:block">{{ $pin['post']->excerpt }}</p>
                            <a href="{{ route('posts.show', $pin['post']) }}" class="botao mt-4">Ler roteiro<span class="sr-only">: {{ $pin['post']->title }}</span></a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <nav aria-label="Categorias" class="pagina flex flex-wrap gap-3 py-8">
        @foreach ($categories as $category)
            <a href="{{ route('categories.show', $category) }}" class="placa min-h-14 grow px-6 pb-2 pt-3 text-lg hover:brightness-110 sm:text-xl">{{ $category->name }}</a>
        @endforeach
    </nav>

    @if ($featured->isNotEmpty())
        <section class="pagina pb-14 pt-6" aria-labelledby="destaques">
            <h2 id="destaques" class="titulo">Destaques</h2>
            <div class="mt-6 grid gap-8 lg:grid-cols-[3fr_2fr]">
                @foreach ($featured as $post)
                    <article @class(['group relative', 'lg:row-span-2' => $loop->first])>
                        <x-cover :post="$post" sizes="(min-width: 1024px) 640px, 100vw" @class(['w-full rounded-md', 'aspect-[4/3] lg:aspect-[8/7]' => $loop->first, 'aspect-[16/9] lg:aspect-[2/1]' => ! $loop->first]) />
                        <h3 @class(['mt-3 font-extrabold leading-tight', 'text-3xl sm:text-4xl' => $loop->first, 'text-2xl' => ! $loop->first])>
                            <a href="{{ route('posts.show', $post) }}" class="decoration-faixa decoration-4 underline-offset-4 after:absolute after:inset-0 group-hover:underline">{{ $post->title }}</a>
                        </h3>
                        @if ($loop->first)<p class="mt-2 max-w-prose text-lg text-suave">{{ $post->excerpt }}</p>@endif
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    <section class="bg-superficie" aria-labelledby="recentes">
        <div class="pagina py-14">
            <h2 id="recentes" class="titulo">Recentes</h2>
            <div class="mt-8 grid gap-x-12 gap-y-8 lg:grid-cols-2">
                @foreach ($recent as $post)<x-post-row :post="$post" />@endforeach
            </div>
            <a href="{{ route('posts.index') }}" class="botao-claro mt-10">Ver todos os roteiros</a>
        </div>
    </section>
</x-site-layout>
