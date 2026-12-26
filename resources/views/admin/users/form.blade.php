<x-admin-layout :title="$user->exists ? 'Editar usuário' : 'Novo usuário'">
    <form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" class="max-w-xl space-y-5">
        @csrf
        @if ($user->exists) @method('PUT') @endif
        <x-field name="name" label="Nome"><input id="name" name="name" required maxlength="80" value="{{ old('name', $user->name) }}" class="campo"></x-field>
        <x-field name="email" label="E-mail"><input id="email" name="email" type="email" required maxlength="150" value="{{ old('email', $user->email) }}" class="campo"></x-field>
        <x-field name="role" label="Papel">
            <select id="role" name="role" class="campo">@foreach (array_reverse(\App\Enums\Role::assignable()) as $role)<option value="{{ $role->value }}" @selected(old('role', $user->role?->value) === $role->value)>{{ $role->label() }}</option>@endforeach</select>
        </x-field>
        <x-field name="bio" label="Apresentação"><textarea id="bio" name="bio" rows="3" maxlength="300" class="campo">{{ old('bio', $user->bio) }}</textarea></x-field>
        <x-field name="password" label="Senha" :hint="$user->exists ? 'Deixe em branco para manter a atual.' : 'Pelo menos 8 caracteres.'"><input id="password" name="password" type="password" autocomplete="new-password" @required(! $user->exists) class="campo"></x-field>
        <button class="botao">{{ $user->exists ? 'Salvar usuário' : 'Criar usuário' }}</button>
    </form>
    @if ($user->exists && ! $user->is(auth()->user()))
        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="mt-6" onsubmit="return confirm('Excluir este usuário?')">@csrf @method('DELETE') <button class="min-h-11 font-bold text-erro underline underline-offset-4">Excluir usuário</button></form>
    @endif
</x-admin-layout>
