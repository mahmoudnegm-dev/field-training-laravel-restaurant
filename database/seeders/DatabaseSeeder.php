<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Meal;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@restaurant.test'],
            ['name' => 'Restaurant Admin', 'password' => Hash::make('password')]
        );

        $menu = [
            'Starters' => [
                ['Hummus with olive oil', 4.50],
                ['Mozzarella sticks', 6.00],
                ['Garlic bread', 3.50],
            ],
            'Grilled' => [
                ['Mixed grill platter', 18.00],
                ['Chicken shawarma', 9.50],
                ['Kofta kebab', 11.00],
            ],
            'Pizza' => [
                ['Margherita', 8.00],
                ['Pepperoni', 10.50],
                ['Four cheese', 11.50],
            ],
            'Desserts' => [
                ['New York cheesecake', 5.50],
                ['Chocolate lava cake', 6.00],
            ],
            'Drinks' => [
                ['Fresh lemonade', 3.00],
                ['Mint tea', 2.00],
            ],
        ];

        foreach ($menu as $categoryName => $meals) {
            $category = Category::firstOrCreate(['name' => $categoryName]);

            foreach ($meals as [$name, $price]) {
                Meal::firstOrCreate(
                    ['category_id' => $category->id, 'name' => $name],
                    ['price' => $price]
                );
            }
        }
    }
}
