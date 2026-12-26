@props(['post', 'heading' => 'h3'])
<article class="group relative grid grid-cols-[6.5rem_1fr] items-start gap-4 sm:grid-cols-[11rem_1fr] sm:gap-6">
    <x-cover :post="$post" sizes="(min-width: 640px) 176px, 104px" class="aspect-square w-full rounded-md sm:aspect-[4/3]" />
    <div>
        <{{ $heading }} class="text-xl font-extrabold leading-tight sm:text-2xl">
            <a href="{{ route('posts.show', $post) }}" class="decoration-faixa decoration-4 underline-offset-4 after:absolute after:inset-0 group-hover:underline">{{ $post->title }}</a>
        </{{ $heading }}>
        <p class="mt-1.5 hidden max-w-prose text-suave sm:block">{{ $post->excerpt }}</p>
        <p class="mt-2 text-sm font-semibold text-suave">{{ $post->category->name }}, {{ $post->published_at?->translatedFormat('j \d\e F \d\e Y') }}</p>
    </div>
</article>
