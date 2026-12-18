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
<body class="flex min-h-screen flex-col bg-slate-100 font-sans text-slate-900 antialiased">
    <div class="flex flex-1 items-center justify-center px-4 py-10 sm:px-6">
        <div class="w-full sm:max-w-md">
            <a href="{{ route('home') }}" class="mb-6 flex items-center justify-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-brand-600 text-white shadow-sm">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 3v7a2 2 0 0 0 2 2h0a2 2 0 0 0 2-2V3M6 12v9M17 3c-1.5 1.5-2 3.5-2 6 0 2 .8 3 2 3s2-1 2-3c0-2.5-.5-4.5-2-6Zm0 9v9"/>
                    </svg>
                </span>
                <span class="leading-tight">
                    <span class="block text-lg font-extrabold tracking-tight text-slate-900">{{ config('app.name') }}</span>
                    <span class="block text-xs font-medium text-slate-500">Staff access</span>
                </span>
            </a>

            <div class="card card-pad">
                {{ $slot }}
            </div>

            <p class="mt-6 text-center text-xs font-medium text-slate-500">
                <a href="{{ route('home') }}" class="transition hover:text-slate-700">&larr; Back to the public menu</a>
            </p>
        </div>
    </div>

    <footer class="border-t border-slate-200 bg-white py-5">
        <p class="text-center text-sm font-semibold text-slate-500">Designed by Mahmoud Negm</p>
    </footer>
</body>
</html>
