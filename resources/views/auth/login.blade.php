<x-auth-layout title="Entrar no painel">
    @if (config('blog.demo'))
        <form method="POST" action="{{ route('login.demo') }}" class="mt-5 rounded-md bg-faixa p-4 text-tinta">
            @csrf
            <p class="font-semibold">Quer só conhecer o painel? Entre sem senha: você vê tudo e nada é alterado.</p>
            <button class="mt-3 min-h-11 w-full rounded-md bg-tinta px-5 pt-1 font-bold text-white">Visitar a demonstração</button>
        </form>
    @endif
    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5">
        @csrf
        <x-field name="email" label="E-mail"><input id="email" name="email" type="email" required autocomplete="username" value="{{ old('email') }}" class="campo"></x-field>
        <x-field name="password" label="Senha"><input id="password" name="password" type="password" required autocomplete="current-password" class="campo"></x-field>
        <label class="flex min-h-11 items-center gap-2.5"><input type="checkbox" name="remember" class="size-5 rounded text-placa focus:ring-placa"> Continuar conectado</label>
        <div class="flex flex-wrap items-center gap-5">
            <button class="botao">Entrar</button>
            <a href="{{ route('password.request') }}" class="font-semibold text-link underline underline-offset-4">Esqueci a senha</a>
        </div>
    </form>
</x-auth-layout>
