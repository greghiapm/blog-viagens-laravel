<x-auth-layout title="Criar senha nova">
    <form method="POST" action="{{ route('password.store') }}" class="mt-6 space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <x-field name="email" label="E-mail"><input id="email" name="email" type="email" required autocomplete="username" value="{{ old('email', $request->email) }}" class="campo"></x-field>
        <x-field name="password" label="Senha nova" hint="Pelo menos 8 caracteres."><input id="password" name="password" type="password" required autocomplete="new-password" class="campo"></x-field>
        <x-field name="password_confirmation" label="Repita a senha"><input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="campo"></x-field>
        <button class="botao">Salvar senha</button>
    </form>
</x-auth-layout>
