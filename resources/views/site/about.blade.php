<x-site-layout title="Sobre" description="O que é o Mapa Dobrado e como os roteiros são escritos.">
    <div class="pagina py-10 sm:py-14">
        <h1 class="max-w-3xl text-4xl font-black leading-[1.03] tracking-tight sm:text-6xl">Roteiros para quem ainda gosta de abrir o mapa na mesa</h1>
        <div class="prosa mt-8 max-w-[68ch]">
            <p>O Mapa Dobrado reúne roteiros pelo Brasil. Cada post responde às perguntas que aparecem antes de fechar a mala: como chegar, quantos dias ficar, em que época ir e o que precisa ser combinado antes.</p>
            <h2>Como os roteiros são organizados</h2>
            <p>Todo roteiro tem um ponto no mapa, uma categoria e tags. Se você já sabe a região, comece pelo mapa da capa. Se sabe só o tipo de viagem, comece pelas categorias. A busca procura no texto inteiro.</p>
            @if (config('blog.demo'))
                <h2>Sobre este projeto</h2>
                <p>Este blog é um projeto de demonstração, feito em Laravel para portfólio. Os textos e as ilustrações são de exemplo, e o painel pode ser visitado com um clique, sem criar conta.</p>
                <p><a href="{{ route('login') }}">Visitar o painel de demonstração</a></p>
            @endif
        </div>
    </div>
</x-site-layout>
