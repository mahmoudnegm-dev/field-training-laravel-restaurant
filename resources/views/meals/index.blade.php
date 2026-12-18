@extends('layouts.admin')

@section('title', 'Meals')
@section('heading', 'Meals')
@section('subheading', 'Add dishes to a category and keep prices current.')

@section('content')
    @if (session('success'))
        <div class="alert-success mb-6">{{ session('success') }}</div>
    @endif

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-1">
            <div class="card card-pad">
                <h2 class="section-title">New meal</h2>
                <p class="mt-1 text-sm text-slate-500">Pick the category, name the dish and set its price.</p>

                <form method="POST" action="{{ route('meals.store') }}" class="mt-5 space-y-4">
                    @csrf

                    <div>
                        <label for="category_id" class="label">Category</label>
                        <select id="category_id" name="category_id" class="input" required>
                            <option value="" disabled {{ old('category_id') ? '' : 'selected' }}>Choose a category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ (string) old('category_id') === (string) $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="name" class="label">Meal name</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" class="input" placeholder="e.g. Chicken shawarma" required>
                        @error('name')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="price" class="label">Price</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-sm font-semibold text-slate-400">$</span>
                            <input id="price" name="price" type="number" step="0.01" min="0" value="{{ old('price') }}" class="input pl-8" placeholder="0.00" required>
                        </div>
                        @error('price')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="btn-primary w-full" @disabled($categories->isEmpty())>Add meal</button>
                </form>
            </div>

            @if ($categories->isEmpty())
                <div class="rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4">
                    <p class="text-sm font-semibold text-amber-800">No categories yet</p>
                    <p class="mt-1 text-sm leading-relaxed text-amber-700">A meal must belong to a category.</p>
                    <a href="{{ route('categories.index') }}" class="mt-3 inline-flex text-sm font-semibold text-amber-900 underline">Create a category first</a>
                </div>
            @endif
        </div>

        <div class="min-w-0 lg:col-span-2">
            <div class="card overflow-hidden">
                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                    <h2 class="section-title">All meals</h2>
                    <span class="badge">{{ $meals->count() }} total</span>
                </div>

                <div class="w-full overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100">
                        <thead class="table-head">
                            <tr>
                                <th class="px-4 py-3 font-semibold sm:px-6">Meal</th>
                                <th class="hidden px-6 py-3 font-semibold sm:table-cell">Category</th>
                                <th class="px-4 py-3 font-semibold sm:px-6">Price</th>
                                <th class="hidden px-6 py-3 font-semibold md:table-cell">Added</th>
                                <th class="px-4 py-3 text-right font-semibold sm:px-6">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($meals as $meal)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-4 py-3.5 sm:px-6">
                                        <span class="block text-sm font-semibold text-slate-800">{{ $meal->name }}</span>
                                        <span class="mt-0.5 block text-xs font-medium text-slate-500 sm:hidden">{{ $meal->category->name ?? 'Uncategorised' }}</span>
                                    </td>
                                    <td class="hidden whitespace-nowrap px-6 py-3.5 sm:table-cell">
                                        <span class="badge-brand">{{ $meal->category->name ?? 'Uncategorised' }}</span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-sm font-bold text-brand-600 sm:px-6">${{ number_format((float) $meal->price, 2) }}</td>
                                    <td class="hidden whitespace-nowrap px-6 py-3.5 text-sm text-slate-500 md:table-cell">{{ $meal->created_at->format('d M Y') }}</td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-right sm:px-6">
                                        <form method="POST" action="{{ route('meals.destroy', $meal) }}" onsubmit="return confirm('Delete this meal from the menu?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <p class="text-sm font-semibold text-slate-500">No meals yet</p>
                                        <p class="mt-1 text-sm text-slate-400">Use the form on the left to add your first dish.</p>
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
