@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')
@section('subheading', 'A quick look at your menu today.')

@section('content')
    @if (session('success'))
        <div class="alert-success mb-6">{{ session('success') }}</div>
    @endif

    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        <div class="card card-pad">
            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Categories</p>
            <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $categoryCount }}</p>
            <a href="{{ route('categories.index') }}" class="mt-3 inline-flex text-xs font-semibold text-brand-600 hover:text-brand-700">Manage categories &rarr;</a>
        </div>

        <div class="card card-pad">
            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Meals</p>
            <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $mealCount }}</p>
            <a href="{{ route('meals.index') }}" class="mt-3 inline-flex text-xs font-semibold text-brand-600 hover:text-brand-700">Manage meals &rarr;</a>
        </div>

        <div class="card card-pad">
            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Average price</p>
            <p class="mt-2 text-3xl font-extrabold text-slate-900">${{ number_format($averagePrice, 2) }}</p>
            <p class="mt-3 text-xs font-medium text-slate-400">Across all meals</p>
        </div>

        <div class="card card-pad">
            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Biggest category</p>
            <p class="mt-2 truncate text-2xl font-extrabold text-slate-900">{{ $topCategory->name ?? '—' }}</p>
            <p class="mt-3 text-xs font-medium text-slate-400">{{ $topCategory->meals_count ?? 0 }} meals listed</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <div class="card min-w-0 overflow-hidden lg:col-span-2">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                <h2 class="section-title">Recently added meals</h2>
                <a href="{{ route('meals.index') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-700">View all</a>
            </div>

            <div class="w-full overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100">
                    <thead class="table-head">
                        <tr>
                            <th class="px-4 py-3 font-semibold sm:px-6">Meal</th>
                            <th class="hidden px-6 py-3 font-semibold sm:table-cell">Category</th>
                            <th class="px-4 py-3 text-right font-semibold sm:px-6 sm:text-left">Price</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($recentMeals as $meal)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 py-3.5 sm:px-6">
                                    <span class="block text-sm font-semibold text-slate-800">{{ $meal->name }}</span>
                                    <span class="mt-0.5 block text-xs font-medium text-slate-500 sm:hidden">{{ $meal->category->name ?? 'Uncategorised' }}</span>
                                </td>
                                <td class="hidden whitespace-nowrap px-6 py-3.5 text-sm text-slate-500 sm:table-cell">{{ $meal->category->name ?? 'Uncategorised' }}</td>
                                <td class="whitespace-nowrap px-4 py-3.5 text-right text-sm font-bold text-brand-600 sm:px-6 sm:text-left">${{ number_format((float) $meal->price, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-10 text-center text-sm font-medium text-slate-400">No meals yet. Add your first meal to see it here.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card card-pad">
            <h2 class="section-title">Quick actions</h2>
            <p class="mt-1 text-sm text-slate-500">Everything you need to keep the menu fresh.</p>

            <div class="mt-5 space-y-3">
                <a href="{{ route('categories.index') }}" class="btn-outline w-full justify-start">
                    <svg class="h-4 w-4 text-brand-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
                    Add a category
                </a>
                <a href="{{ route('meals.index') }}" class="btn-outline w-full justify-start">
                    <svg class="h-4 w-4 text-brand-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
                    Add a meal
                </a>
                <a href="{{ route('home') }}" target="_blank" class="btn-dark w-full justify-start">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h6v6m0-6-8 8-4-4-3 3"/></svg>
                    Open the public menu
                </a>
            </div>

            <div class="mt-6 rounded-xl bg-slate-50 px-4 py-3.5">
                <p class="text-xs font-semibold text-slate-500">Signed in as</p>
                <p class="mt-1 truncate text-sm font-bold text-slate-800">{{ auth()->user()->name }}</p>
                <p class="truncate text-xs text-slate-500">{{ auth()->user()->email }}</p>
            </div>
        </div>
    </div>
@endsection
