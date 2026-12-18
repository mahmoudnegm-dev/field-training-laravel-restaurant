<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Meal;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $categoryCount = Category::count();
        $mealCount = Meal::count();
        $averagePrice = (float) Meal::avg('price');
        $topCategory = Category::withCount('meals')->orderByDesc('meals_count')->first();
        $recentMeals = Meal::with('category')->latest()->take(6)->get();

        return view('dashboard', compact('categoryCount', 'mealCount', 'averagePrice', 'topCategory', 'recentMeals'));
    }
}
