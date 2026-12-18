<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Meal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MealController extends Controller
{
    public function index(): View
    {
        $meals = Meal::with('category')->latest()->get();
        $categories = Category::orderBy('name')->get();

        return view('meals.index', compact('meals', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'price' => ['required', 'numeric', 'min:0', 'max:999999.99'],
        ], [
            'category_id.required' => 'Please choose a category.',
            'category_id.exists' => 'The selected category does not exist.',
            'name.required' => 'Meal name is required.',
            'price.required' => 'Price is required.',
            'price.numeric' => 'Price must be a number.',
            'price.min' => 'Price cannot be negative.',
        ]);

        Meal::create($validated);

        return redirect()->route('meals.index')->with('success', 'Meal added successfully.');
    }

    public function destroy(Meal $meal): RedirectResponse
    {
        $meal->delete();

        return redirect()->route('meals.index')->with('success', 'Meal deleted successfully.');
    }
}
