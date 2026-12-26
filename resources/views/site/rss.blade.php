{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
<channel>
    <title>{{ config('app.name') }}</title>
    <link>{{ route('home') }}</link>
    <description>{{ config('blog.description') }}</description>
    <language>pt-BR</language>
    <atom:link href="{{ route('feed') }}" rel="self" type="application/rss+xml" />
@foreach ($posts as $post)
    <item>
        <title>{{ $post->title }}</title>
        <link>{{ route('posts.show', $post) }}</link>
        <guid>{{ route('posts.show', $post) }}</guid>
        <category>{{ $post->category->name }}</category>
        <pubDate>{{ $post->published_at->toRssString() }}</pubDate>
        <description>{{ $post->excerpt }}</description>
    </item>
@endforeach
</channel>
</rss>
