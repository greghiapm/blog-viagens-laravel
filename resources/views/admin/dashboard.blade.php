@php $max = max(1, $chart->max('views')); $total = $chart->sum('views'); @endphp
<x-admin-layout title="Resumo">
    <x-slot:actions><a href="{{ route('admin.posts.create') }}" class="botao">Escrever post</a></x-slot:actions>

    <section aria-labelledby="visitas">
        <h2 id="visitas" class="text-xl font-extrabold">{{ number_format($total, 0, ',', '.') }} visitas nos últimos 30 dias</h2>
        <div class="mt-5 flex gap-3">
            <div class="flex h-48 flex-col justify-between text-right text-sm text-suave" aria-hidden="true"><span>{{ $max }}</span><span>0</span></div>
            <div class="min-w-0 flex-1">
                <ul class="flex h-48 items-end gap-0.5 border-b-2 border-linha sm:gap-1" aria-label="Visitas por dia">
                    @foreach ($chart as $day)
                        <li class="group relative flex h-full flex-1 items-end" tabindex="0">
                            <span class="block w-full rounded-t-sm bg-link group-hover:bg-faixa group-focus:bg-faixa" style="height: {{ round($day['views'] / $max * 100, 1) }}%"></span>
                            <span @class(['pointer-events-none absolute -top-9 z-10 whitespace-nowrap rounded bg-texto px-2 pb-0.5 pt-1 text-sm font-bold text-fundo opacity-0 group-hover:opacity-100 group-focus:opacity-100', 'left-0' => $loop->index < 15, 'right-0' => $loop->index >= 15])>{{ $day['label'] }}: {{ $day['views'] }}</span>
                        </li>
                    @endforeach
                </ul>
                <div class="mt-1.5 flex justify-between text-sm text-suave" aria-hidden="true"><span>{{ $chart->first()['label'] }}</span><span>{{ $chart->last()['label'] }}</span></div>
            </div>
        </div>
    </section>

    <div class="mt-12 grid gap-12 xl:grid-cols-[3fr_2fr]">
        <section aria-labelledby="mais-lidos">
            <h2 id="mais-lidos" class="text-xl font-extrabold">Mais lidos no período</h2>
            <ol class="mt-3 divide-y divide-linha">
                @forelse ($topPosts as $post)
                    <li class="flex items-baseline justify-between gap-4 py-3"><a class="font-semibold underline-offset-4 hover:underline" href="{{ route('admin.posts.edit', $post) }}">{{ $post->title }}</a><span class="tabular-nums text-suave">{{ (int) $post->views_sum_views }}</span></li>
                @empty
                    <li class="py-3 text-suave">Publique o primeiro post para ver as visitas aqui.</li>
                @endforelse
            </ol>
        </section>
        <section aria-labelledby="blog-agora">
            <h2 id="blog-agora" class="text-xl font-extrabold">O blog agora</h2>
            <dl class="mt-3 divide-y divide-linha">
                <div class="flex justify-between py-3"><dt>Posts no ar</dt><dd class="font-bold tabular-nums">{{ $published }}</dd></div>
                <div class="flex justify-between py-3"><dt>Rascunhos</dt><dd class="font-bold tabular-nums"><a class="underline underline-offset-4" href="{{ route('admin.posts.index', ['status' => 'draft']) }}">{{ $drafts }}</a></dd></div>
                @if ($pendingComments !== null)
                    <div class="flex justify-between py-3"><dt>Comentários para aprovar</dt><dd class="font-bold tabular-nums"><a class="underline underline-offset-4" href="{{ route('admin.comments.index') }}">{{ $pendingComments->count() }}</a></dd></div>
                @endif
                @if ($subscribers !== null)
                    <div class="flex justify-between py-3"><dt>Assinantes da newsletter</dt><dd class="font-bold tabular-nums">{{ $subscribers }}</dd></div>
                @endif
            </dl>
        </section>
    </div>
</x-admin-layout>
