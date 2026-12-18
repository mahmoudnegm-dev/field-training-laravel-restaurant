@extends('layouts.admin')

@section('title', 'Categories')
@section('heading', 'Categories')
@section('subheading', 'Create the sections your menu is organised into.')

@section('content')
    @if (session('success'))
        <div class="alert-success mb-6">{{ session('success') }}</div>
    @endif

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-1">
            <div class="card card-pad">
                <h2 class="section-title">New category</h2>
                <p class="mt-1 text-sm text-slate-500">Give the section a clear name, like Starters or Desserts.</p>

                <form method="POST" action="{{ route('categories.store') }}" class="mt-5 space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="label">Category name</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" class="input" placeholder="e.g. Grilled dishes" required autofocus>
                        @error('name')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="btn-primary w-full">Add category</button>
                </form>
            </div>

            <div class="rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4">
                <p class="text-sm font-semibold text-amber-800">Heads up</p>
                <p class="mt-1 text-sm leading-relaxed text-amber-700">Deleting a category also deletes every meal inside it.</p>
            </div>
        </div>

        <div class="min-w-0 lg:col-span-2">
            <div class="card overflow-hidden">
                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                    <h2 class="section-title">All categories</h2>
                    <span class="badge">{{ $categories->count() }} total</span>
                </div>

                <div class="w-full overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100">
                        <thead class="table-head">
                            <tr>
                                <th class="px-4 py-3 font-semibold sm:px-6">Category</th>
                                <th class="px-4 py-3 font-semibold sm:px-6">Meals</th>
                                <th class="hidden px-6 py-3 font-semibold sm:table-cell">Added</th>
                                <th class="px-4 py-3 text-right font-semibold sm:px-6">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($categories as $category)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="whitespace-nowrap px-4 py-3.5 sm:px-6">
                                        <div class="flex items-center gap-3">
                                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-50 text-xs font-bold text-brand-700">
                                                {{ strtoupper(substr($category->name, 0, 2)) }}
                                            </span>
                                            <span class="text-sm font-semibold text-slate-800">{{ $category->name }}</span>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 sm:px-6">
                                        <span class="badge">{{ $category->meals_count }}</span>
                                    </td>
                                    <td class="hidden whitespace-nowrap px-6 py-3.5 text-sm text-slate-500 sm:table-cell">{{ $category->created_at->format('d M Y') }}</td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-right sm:px-6">
                                        <form method="POST" action="{{ route('categories.destroy', $category) }}" onsubmit="return confirm('Delete this category and all of its meals?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center">
                                        <p class="text-sm font-semibold text-slate-500">No categories yet</p>
                                        <p class="mt-1 text-sm text-slate-400">Use the form on the left to add your first one.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
