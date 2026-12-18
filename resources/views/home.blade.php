@extends('layouts.public')

@section('title', config('app.name').' · Menu')

@section('content')
    <section class="relative overflow-hidden bg-slate-900">
        <div class="pointer-events-none absolute -left-24 -top-24 h-72 w-72 rounded-full bg-brand-500/30 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-32 right-0 h-80 w-80 rounded-full bg-amber-400/20 blur-3xl"></div>

        <div class="relative mx-auto w-full max-w-6xl px-4 py-20 sm:px-6 lg:px-8 lg:py-28">
            <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3.5 py-1.5 text-xs font-semibold uppercase tracking-widest text-brand-200">
                <span class="h-1.5 w-1.5 rounded-full bg-brand-400"></span>
                Today&rsquo;s menu
            </span>

            <h1 class="mt-6 max-w-2xl text-4xl font-extrabold leading-tight tracking-tight text-white sm:text-5xl lg:text-6xl">
                Good food, organised the way you order it.
            </h1>

            <p class="mt-5 max-w-xl text-base leading-relaxed text-slate-300 sm:text-lg">
                Browse every category and every dish on our menu, with live prices kept up to date by the kitchen team.
            </p>

            <div class="mt-8 flex flex-wrap items-center gap-3">
                <a href="#menu" class="btn-primary px-5 py-3">
                    Explore the menu
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </a>

                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/20 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/10">Go to dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/20 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/10">Staff login</a>
                @endauth
            </div>

            <dl class="mt-12 grid max-w-lg grid-cols-2 gap-4">
                <div class="rounded-2xl border border-white/10 bg-white/5 px-5 py-4">
                    <dt class="text-xs font-semibold uppercase tracking-widest text-slate-400">Categories</dt>
                    <dd class="mt-1 text-3xl font-extrabold text-white">{{ $categories->count() }}</dd>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 px-5 py-4">
                    <dt class="text-xs font-semibold uppercase tracking-widest text-slate-400">Meals</dt>
                    <dd class="mt-1 text-3xl font-extrabold text-white">{{ $categories->sum('meals_count') }}</dd>
                </div>
            </dl>
        </div>
    </section>

    <section id="menu" class="mx-auto w-full max-w-6xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h2 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Browse the menu</h2>
                <p class="mt-2 text-sm text-slate-500">Every category we serve, with the dishes inside it.</p>
            </div>
            <span class="badge">{{ $categories->count() }} categories</span>
        </div>

        <div class="mt-8 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($categories as $category)
                <article class="card flex flex-col overflow-hidden">
                    <header class="flex items-start justify-between gap-3 border-b border-slate-100 px-6 py-5">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">{{ $category->name }}</h3>
                            <p class="mt-1 text-xs font-medium text-slate-500">{{ $category->meals_count }} {{ Str::plural('meal', $category->meals_count) }}</p>
                        </div>
                        <span class="badge-brand">${{ number_format((float) $category->meals->avg('price'), 2) }} avg</span>
                    </header>

                    <ul class="flex-1 divide-y divide-slate-100">
                        @forelse ($category->meals as $meal)
                            <li class="flex items-center justify-between gap-4 px-6 py-3.5">
                                <span class="text-sm font-medium text-slate-700">{{ $meal->name }}</span>
                                <span class="text-sm font-bold text-brand-600">${{ number_format((float) $meal->price, 2) }}</span>
                            </li>
                        @empty
                            <li class="px-6 py-8 text-center text-sm font-medium text-slate-400">No meals in this category yet.</li>
                        @endforelse
                    </ul>
                </article>
            @empty
                <div class="card col-span-full px-6 py-16 text-center">
                    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 3v7a2 2 0 0 0 2 2h0a2 2 0 0 0 2-2V3M6 12v9M17 3c-1.5 1.5-2 3.5-2 6 0 2 .8 3 2 3s2-1 2-3c0-2.5-.5-4.5-2-6Zm0 9v9"/></svg>
                    </span>
                    <h3 class="mt-4 text-lg font-bold text-slate-900">The menu is being prepared</h3>
                    <p class="mx-auto mt-2 max-w-sm text-sm text-slate-500">No categories have been added yet. Sign in to start building the menu.</p>
                    <a href="{{ route('login') }}" class="btn-primary mt-6">Sign in to manage the menu</a>
                </div>
            @endforelse
        </div>
    </section>
@endsection
