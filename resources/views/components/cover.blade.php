@props(['post', 'sizes' => '100vw', 'eager' => false])
@if ($post->cover_path)
    <img src="{{ $post->coverUrl() }}" srcset="{{ \App\Services\ImageStore::srcset($post->cover_path) }}" sizes="{{ $sizes }}"
        alt="{{ $post->cover_alt }}" @if ($eager) fetchpriority="high" @else loading="lazy" @endif {{ $attributes->merge(['class' => 'bg-agua object-cover']) }}>
@else
    <div {{ $attributes->merge(['class' => 'grid place-items-center bg-agua']) }}><x-logo class="h-14 w-auto" /></div>
@endif
