@props(['title'])
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
    <title>{{ $title }} | {{ config('app.name') }}</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <x-theme-head />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-agua">
    <main class="mx-auto max-w-md px-5 py-10 sm:py-16">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-xl font-black"><x-logo /> <span class="pt-1">{{ config('app.name') }}</span></a>
        <div class="mt-6 rounded-lg bg-fundo p-6 sm:p-8">
            <h1 class="text-3xl font-extrabold">{{ $title }}</h1>
            @if (session('status'))<p role="status" class="mt-4 rounded-md bg-superficie p-3 font-semibold">{{ session('status') }}</p>@endif
            {{ $slot }}
        </div>
    </main>
</body>
</html>
