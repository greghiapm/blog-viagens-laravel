<x-site-layout title="Contato" description="Mande uma pergunta, uma correção ou uma sugestão de destino." :newsletter="false">
    <div class="pagina grid gap-10 py-10 sm:py-14 lg:grid-cols-2">
        <div>
            <h1 class="text-4xl font-black leading-[1.03] tracking-tight sm:text-6xl">Fale com o blog</h1>
            <p class="mt-4 max-w-md text-xl text-suave">Mande uma pergunta, uma correção ou o nome de um lugar que merece um roteiro.</p>
        </div>
        @if (session('status'))
            <p role="status" class="self-start rounded-md bg-placa px-5 py-4 text-lg font-bold text-white">{{ session('status') }}</p>
        @else
            <form method="POST" action="{{ route('contact.store') }}" class="space-y-5">
                @csrf
                <x-honeypot />
                <x-field name="name" label="Nome"><input id="name" name="name" required maxlength="80" autocomplete="name" value="{{ old('name') }}" class="campo"></x-field>
                <x-field name="email" label="E-mail"><input id="email" name="email" type="email" required maxlength="150" autocomplete="email" value="{{ old('email') }}" class="campo"></x-field>
                <x-field name="subject" label="Assunto"><input id="subject" name="subject" required maxlength="120" value="{{ old('subject') }}" class="campo"></x-field>
                <x-field name="message" label="Mensagem"><textarea id="message" name="message" rows="6" required minlength="10" maxlength="4000" class="campo">{{ old('message') }}</textarea></x-field>
                <button class="botao">Enviar mensagem</button>
            </form>
        @endif
    </div>
</x-site-layout>
