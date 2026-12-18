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
<body class="flex min-h-screen flex-col font-sans antialiased">
    <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/85 backdrop-blur">
        <div class="mx-auto flex w-full max-w-6xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-brand-600 text-white shadow-sm">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 3v7a2 2 0 0 0 2 2h0a2 2 0 0 0 2-2V3M6 12v9M17 3c-1.5 1.5-2 3.5-2 6 0 2 .8 3 2 3s2-1 2-3c0-2.5-.5-4.5-2-6Zm0 9v9"/>
                    </svg>
                </span>
                <span class="leading-tight">
                    <span class="block text-base font-extrabold tracking-tight text-slate-900">{{ config('app.name') }}</span>
                    <span class="block text-xs font-medium text-slate-500">Fresh kitchen · daily menu</span>
                </span>
            </a>

            <nav class="flex items-center gap-2 sm:gap-3">
                <a href="#menu" class="hidden rounded-xl px-3 py-2 text-sm font-semibold text-slate-600 transition hover:text-slate-900 sm:block">Menu</a>

                @auth
                    <a href="{{ route('dashboard') }}" class="btn-primary">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 13h6V4H4v9Zm0 7h6v-4H4v4Zm10 0h6v-9h-6v9Zm0-16v4h6V4h-6Z"/></svg>
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn-outline">Login</a>
                    <a href="{{ route('register') }}" class="btn-primary">Register</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="mt-auto bg-slate-900 text-slate-400">
        <div class="mx-auto grid w-full max-w-6xl gap-8 px-4 py-12 sm:px-6 md:grid-cols-3 lg:px-8">
            <div>
                <p class="text-base font-extrabold text-white">{{ config('app.name') }}</p>
                <p class="mt-3 max-w-xs text-sm leading-relaxed">A simple restaurant menu, organised by category and kept up to date by the kitchen team.</p>
            </div>

            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-slate-500">Explore</p>
                <ul class="mt-3 space-y-2 text-sm">
                    <li><a href="{{ route('home') }}" class="transition hover:text-white">Home</a></li>
                    <li><a href="#menu" class="transition hover:text-white">Full menu</a></li>
                    @auth
                        <li><a href="{{ route('dashboard') }}" class="transition hover:text-white">Dashboard</a></li>
                    @else
                        <li><a href="{{ route('login') }}" class="transition hover:text-white">Staff login</a></li>
                    @endauth
                </ul>
            </div>

            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-slate-500">Kitchen</p>
                <ul class="mt-3 space-y-2 text-sm">
                    @auth
                        <li><a href="{{ route('categories.index') }}" class="transition hover:text-white">Manage categories</a></li>
                        <li><a href="{{ route('meals.index') }}" class="transition hover:text-white">Manage meals</a></li>
                    @else
                        <li><a href="{{ route('register') }}" class="transition hover:text-white">Create an account</a></li>
                    @endauth
                </ul>
            </div>
        </div>

        <div class="border-t border-white/10 py-6">
            <p class="text-center text-sm font-semibold text-slate-300">Designed by Mahmoud Negm</p>
            <p class="mt-1 text-center text-xs text-slate-500">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
