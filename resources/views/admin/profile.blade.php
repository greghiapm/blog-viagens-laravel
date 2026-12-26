<x-admin-layout title="Meu perfil">
    <div class="grid max-w-4xl gap-12 md:grid-cols-2">
        <form method="POST" action="{{ route('admin.profile.update') }}" class="space-y-5">
            @csrf @method('PATCH')
            <x-field name="name" label="Nome"><input id="name" name="name" required maxlength="80" value="{{ old('name', $user->name) }}" class="campo"></x-field>
            <x-field name="email" label="E-mail"><input id="email" name="email" type="email" required maxlength="150" value="{{ old('email', $user->email) }}" class="campo"></x-field>
            <x-field name="bio" label="Apresentação"><textarea id="bio" name="bio" rows="3" maxlength="300" class="campo">{{ old('bio', $user->bio) }}</textarea></x-field>
            <button class="botao">Salvar perfil</button>
        </form>
        <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
            @csrf @method('PUT')
            <x-field name="current_password" label="Senha atual" bag="updatePassword"><input id="current_password" name="current_password" type="password" required autocomplete="current-password" class="campo"></x-field>
            <x-field name="password" label="Senha nova" bag="updatePassword" hint="Pelo menos 8 caracteres."><input id="password" name="password" type="password" required autocomplete="new-password" class="campo"></x-field>
            <x-field name="password_confirmation" label="Repita a senha nova" bag="updatePassword"><input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="campo"></x-field>
            <button class="botao">Trocar senha</button>
        </form>
    </div>
</x-admin-layout>
