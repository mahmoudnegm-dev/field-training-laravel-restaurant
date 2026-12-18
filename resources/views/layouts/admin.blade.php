<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') · {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full font-sans antialiased">
    <div x-data="{ open: false }" class="min-h-screen lg:flex">
        <div x-show="open" x-transition.opacity class="fixed inset-0 z-30 bg-slate-900/60 backdrop-blur-sm lg:hidden" @click="open = false"></div>

        <aside :class="open ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-40 flex w-72 flex-col bg-slate-900 px-5 py-6 transition-transform duration-200 ease-out lg:static lg:translate-x-0">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-1.5">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-brand-600 text-white shadow-lg shadow-brand-900/40">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 3v7a2 2 0 0 0 2 2h0a2 2 0 0 0 2-2V3M6 12v9M17 3c-1.5 1.5-2 3.5-2 6 0 2 .8 3 2 3s2-1 2-3c0-2.5-.5-4.5-2-6Zm0 9v9"/>
                    </svg>
                </span>
                <span class="leading-tight">
                    <span class="block text-sm font-bold text-white">Unit 21</span>
                    <span class="block text-xs font-medium text-slate-400">Restaurant Portal</span>
                </span>
            </a>

            <nav class="mt-9 flex-1 space-y-1.5">
                <p class="px-3.5 pb-2 text-[11px] font-bold uppercase tracking-widest text-slate-500">Management</p>

                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'sidebar-link-active' : 'sidebar-link' }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 13h6V4H4v9Zm0 7h6v-4H4v4Zm10 0h6v-9h-6v9Zm0-16v4h6V4h-6Z"/></svg>
                    Dashboard
                </a>

                <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'sidebar-link-active' : 'sidebar-link' }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10"/></svg>
                    Categories
                </a>

                <a href="{{ route('meals.index') }}" class="{{ request()->routeIs('meals.*') ? 'sidebar-link-active' : 'sidebar-link' }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 3v8a2 2 0 0 0 2 2v8M9 3v8a2 2 0 0 1-2 2M19 3c-1.7 1.6-2.5 4-2.5 7 0 2.2 1 3.5 2.5 3.5V21"/></svg>
                    Meals
                </a>

                <p class="px-3.5 pb-2 pt-6 text-[11px] font-bold uppercase tracking-widest text-slate-500">Public site</p>

                <a href="{{ route('home') }}" target="_blank" class="sidebar-link">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h6v6m0-6-8 8-4-4-3 3"/></svg>
                    View menu
                </a>
            </nav>

            <div class="mt-6 rounded-2xl bg-white/5 p-3.5">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-500/20 text-sm font-bold text-brand-300">
                        {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                    </span>
                    <span class="min-w-0 leading-tight">
                        <span class="block truncate text-sm font-semibold text-white">{{ auth()->user()->name ?? 'Guest' }}</span>
                        <span class="block truncate text-xs text-slate-400">{{ auth()->user()->email ?? '' }}</span>
                    </span>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl border border-white/10 px-3 py-2 text-xs font-semibold text-slate-300 transition hover:border-white/20 hover:bg-white/5 hover:text-white">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 16l4-4-4-4m4 4H9M12 20H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h6"/></svg>
                        Sign out
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex min-h-screen flex-1 flex-col">
            <header class="sticky top-0 z-20 border-b border-slate-200 bg-white/85 backdrop-blur">
                <div class="mx-auto flex w-full max-w-7xl items-center gap-3 px-4 py-4 sm:px-6 lg:px-10">
                    <button @click="open = true" class="rounded-xl border border-slate-200 p-2 text-slate-600 transition hover:bg-slate-50 lg:hidden">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>

                    <div class="min-w-0 flex-1">
                        <h1 class="truncate text-lg font-bold text-slate-900">@yield('heading', 'Dashboard')</h1>
                        <p class="hidden text-xs font-medium text-slate-500 sm:block">@yield('subheading', 'Manage your restaurant menu from one place.')</p>
                    </div>

                    <a href="{{ route('home') }}" target="_blank" class="btn-outline hidden sm:inline-flex">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h6v6m0-6-8 8-4-4-3 3"/></svg>
                        Live menu
                    </a>
                </div>
            </header>

            <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-8 sm:px-6 lg:px-10">
                @yield('content')
            </main>

            <footer class="border-t border-slate-200 bg-white py-6">
                <p class="text-center text-sm font-medium text-slate-500">Designed by Mahmoud Negm</p>
            </footer>
        </div>
    </div>
</body>
</html>
