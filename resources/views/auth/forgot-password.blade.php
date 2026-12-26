<x-auth-layout title="Esqueci a senha">
    <p class="mt-3 text-suave">Informe o e-mail da sua conta para receber um link e criar uma senha nova.</p>
    <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-5">
        @csrf
        <x-field name="email" label="E-mail"><input id="email" name="email" type="email" required autocomplete="username" value="{{ old('email') }}" class="campo"></x-field>
        <button class="botao">Enviar link</button>
    </form>
</x-auth-layout>
