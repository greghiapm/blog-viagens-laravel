<x-admin-layout title="Newsletter">
    <x-slot:actions><a href="{{ route('admin.subscribers.export') }}" class="botao">Baixar planilha (CSV)</a></x-slot:actions>
    <p class="mb-6 max-w-prose text-lg">{{ $active }} {{ $active === 1 ? 'pessoa recebe' : 'pessoas recebem' }} os novos posts. A planilha traz o link de saída de cada assinante e pode ser importada no serviço de envio de e-mails.</p>
    <ul class="divide-y divide-linha border-y border-linha">
        @forelse ($subscribers as $subscriber)
            <li class="flex flex-wrap justify-between gap-x-6 py-3"><span class="font-semibold">{{ $subscriber->email }}</span><span class="text-suave">{{ $subscriber->unsubscribed_at ? 'Saiu em '.$subscriber->unsubscribed_at->format('d/m/Y') : 'Desde '.$subscriber->created_at->format('d/m/Y') }}</span></li>
        @empty
            <li class="py-8 text-lg">Ninguém assinou ainda. O formulário fica no fim de todas as páginas do blog.</li>
        @endforelse
    </ul>
    <div class="mt-6">{{ $subscribers->links() }}</div>
</x-admin-layout>
