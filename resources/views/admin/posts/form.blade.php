@php $input = fn ($name) => old($name, $post->{$name}); @endphp
<x-admin-layout :title="$post->exists ? 'Editar post' : 'Novo post'">
    @if ($post->exists)
        <x-slot:actions><a href="{{ route('posts.show', $post) }}" target="_blank" class="botao-claro">{{ $post->isLive() ? 'Ver no blog' : 'Ver prévia' }}</a></x-slot:actions>
    @endif
    @if ($errors->any())<p role="alert" class="mb-6 rounded-md border-2 border-erro px-4 py-3 font-bold text-erro">O post não foi salvo. Confira os campos marcados.</p>@endif

    <form id="post" method="POST" enctype="multipart/form-data" action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}" class="grid gap-10 xl:grid-cols-[minmax(0,1fr)_20rem]">
        @csrf
        @if ($post->exists) @method('PUT') @endif

        <div class="min-w-0 space-y-6">
            <x-field name="title" label="Título"><input id="title" name="title" required maxlength="150" value="{{ $input('title') }}" class="campo text-xl font-bold"></x-field>
            <x-field name="excerpt" label="Resumo" hint="Aparece na capa, nas listas e no Google. Até 300 caracteres."><textarea id="excerpt" name="excerpt" rows="2" required maxlength="300" class="campo">{{ $input('excerpt') }}</textarea></x-field>
            <x-field name="body" label="Texto">
                <input id="body-valor" type="hidden" name="body" value="{{ str_replace(['<h2>', '</h2>'], ['<h1>', '</h1>'], (string) $input('body')) }}">
                <trix-editor id="body" input="body-valor" aria-label="Texto"></trix-editor>
            </x-field>

            <fieldset>
                <legend class="text-xl font-extrabold">Fotos</legend>
                <div class="mt-4 grid gap-6 sm:grid-cols-2">
                    <x-field name="cover" label="Capa" hint="JPG, PNG ou WebP até 8 MB. O site cria os tamanhos menores.">
                        @if ($post->cover_path)<x-cover :post="$post" sizes="320px" class="mb-3 aspect-video w-full rounded-md" />@endif
                        <input id="cover" name="cover" type="file" accept="image/jpeg,image/png,image/webp" class="campo-arquivo">
                    </x-field>
                    <x-field name="cover_alt" label="Descrição da capa" hint="Para quem usa leitor de tela."><input id="cover_alt" name="cover_alt" maxlength="200" value="{{ $input('cover_alt') }}" class="campo"></x-field>
                </div>
                <x-field name="gallery" label="Adicionar à galeria" hint="Escolha até 12 fotos de uma vez." class="mt-6"><input id="gallery" name="gallery[]" type="file" multiple accept="image/jpeg,image/png,image/webp" class="campo-arquivo"></x-field>
                @error('gallery.*')<p class="mt-1.5 font-semibold text-erro">{{ $message }}</p>@enderror
                @if ($post->exists && $post->images->isNotEmpty())
                    <ul class="mt-5 grid gap-5 sm:grid-cols-3">
                        @foreach ($post->images as $image)
                            <li>
                                <img src="{{ $image->url(480) }}" alt="" class="aspect-[3/2] w-full rounded-md object-cover">
                                <label class="mt-2 block text-sm font-bold" for="legenda-{{ $image->id }}">Legenda</label>
                                <input id="legenda-{{ $image->id }}" name="captions[{{ $image->id }}]" maxlength="200" value="{{ old("captions.{$image->id}", $image->caption) }}" class="campo mt-1">
                                <button form="remover-{{ $image->id }}" class="mt-1 min-h-11 font-bold text-erro underline underline-offset-4">Remover foto</button>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </fieldset>

            <fieldset>
                <legend class="text-xl font-extrabold">Lugar no mapa</legend>
                <div class="mt-4 grid gap-5 sm:grid-cols-[1fr_7rem]">
                    <x-field name="location_name" label="Lugar"><input id="location_name" name="location_name" maxlength="120" value="{{ $input('location_name') }}" class="campo"></x-field>
                    <x-field name="state" label="Estado">
                        <select id="state" name="state" class="campo"><option value=""></option>@foreach (\App\Http\Requests\Admin\PostRequest::STATES as $uf)<option @selected($input('state') === $uf)>{{ $uf }}</option>@endforeach</select>
                    </x-field>
                </div>
                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <x-field name="latitude" label="Latitude" hint="Exemplo: -12.5616"><input id="latitude" name="latitude" inputmode="text" value="{{ $input('latitude') }}" class="campo"></x-field>
                    <x-field name="longitude" label="Longitude" hint="Exemplo: -41.3900"><input id="longitude" name="longitude" inputmode="text" value="{{ $input('longitude') }}" class="campo"></x-field>
                </div>
            </fieldset>

            <fieldset>
                <legend class="text-xl font-extrabold">Google e redes sociais</legend>
                <div class="mt-4 space-y-5">
                    <x-field name="slug" label="Endereço da página" hint="Deixe em branco para usar o título."><input id="slug" name="slug" maxlength="150" value="{{ $input('slug') }}" class="campo"></x-field>
                    <x-field name="meta_title" label="Título para buscadores" hint="Opcional, até 70 caracteres."><input id="meta_title" name="meta_title" maxlength="70" value="{{ $input('meta_title') }}" class="campo"></x-field>
                    <x-field name="meta_description" label="Descrição para buscadores" hint="Opcional, até 170 caracteres."><input id="meta_description" name="meta_description" maxlength="170" value="{{ $input('meta_description') }}" class="campo"></x-field>
                </div>
            </fieldset>
        </div>

        <div class="space-y-6 xl:sticky xl:top-8 xl:self-start">
            <x-field name="status" label="Situação">
                <select id="status" name="status" class="campo">@foreach (\App\Enums\PostStatus::cases() as $case)<option value="{{ $case->value }}" @selected(old('status', $post->status->value) === $case->value)>{{ $case->label() }}</option>@endforeach</select>
            </x-field>
            <x-field name="published_at" label="Data de publicação" hint="Uma data futura agenda o post."><input id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}" class="campo"></x-field>
            <x-field name="category_id" label="Categoria">
                <select id="category_id" name="category_id" required class="campo"><option value="">Escolha</option>@foreach ($categories as $category)<option value="{{ $category->id }}" @selected((int) $input('category_id') === $category->id)>{{ $category->name }}</option>@endforeach</select>
            </x-field>
            <x-field name="tags" label="Tags" :hint="'Separe por vírgula. Já usadas: '.($allTags->take(8)->join(', ') ?: 'nenhuma').'.'"><input id="tags" name="tags" maxlength="300" value="{{ old('tags', $post->exists ? $post->tags->pluck('name')->join(', ') : '') }}" class="campo"></x-field>
            @can('feature', App\Models\Post::class)
                <label class="flex min-h-11 items-center gap-2.5 font-bold"><input type="checkbox" name="is_featured" value="1" @checked($input('is_featured')) class="size-5 rounded text-placa focus:ring-placa"> Destacar na capa</label>
            @endcan
            <button class="botao w-full">Salvar post</button>
            @if ($post->exists)<button form="excluir" class="min-h-11 w-full font-bold text-erro underline underline-offset-4">Excluir post</button>@endif
        </div>
    </form>

    @if ($post->exists)
        <form id="excluir" method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('Excluir este post, com as fotos e os comentários?')">@csrf @method('DELETE')</form>
        @foreach ($post->images as $image)
            <form id="remover-{{ $image->id }}" method="POST" action="{{ route('admin.images.destroy', $image) }}">@csrf @method('DELETE')</form>
        @endforeach
    @endif
</x-admin-layout>
