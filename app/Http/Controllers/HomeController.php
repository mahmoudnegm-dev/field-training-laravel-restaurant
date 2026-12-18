<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = Category::with(['meals' => function ($query) {
            $query->orderBy('name');
        }])->withCount('meals')->orderBy('name')->get();

        return view('home', compact('categories'));
    }
}
