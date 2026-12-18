<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name'))</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-slate-50 font-sans text-slate-900 antialiased">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex w-full max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-sm font-bold text-slate-900">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-600 text-white">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 3v7a2 2 0 0 0 2 2h0a2 2 0 0 0 2-2V3M6 12v9M17 3c-1.5 1.5-2 3.5-2 6 0 2 .8 3 2 3s2-1 2-3c0-2.5-.5-4.5-2-6Zm0 9v9"/></svg>
                </span>
                {{ config('app.name') }}
            </a>

            <nav class="flex items-center gap-2">
                <a href="{{ route('dashboard') }}" class="rounded-xl px-3 py-2 text-sm font-semibold text-slate-600 transition hover:text-slate-900">Dashboard</a>
                <a href="{{ route('categories.index') }}" class="rounded-xl px-3 py-2 text-sm font-semibold text-slate-600 transition hover:text-slate-900">Categories</a>
                <a href="{{ route('meals.index') }}" class="rounded-xl px-3 py-2 text-sm font-semibold text-slate-600 transition hover:text-slate-900">Meals</a>
            </nav>
        </div>
    </header>

    @isset($header)
        <div class="border-b border-slate-200 bg-white">
            <div class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                {{ $header }}
            </div>
        </div>
    @endisset

    <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-8 sm:px-6 lg:px-8">
        {{ $slot }}
    </main>

    <footer class="border-t border-slate-200 bg-white py-6">
        <p class="text-center text-sm font-semibold text-slate-500">Designed by Mahmoud Negm</p>
    </footer>
</body>
</html>
