<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Meal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_public_menu_lists_categories_and_meals(): void
    {
        $category = Category::create(['name' => 'Grilled']);
        Meal::create(['category_id' => $category->id, 'name' => 'Mixed grill', 'price' => 18.00]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Grilled')
            ->assertSee('Mixed grill')
            ->assertSee('Designed by Mahmoud Negm');
    }

    public function test_guests_cannot_open_the_menu_management_pages(): void
    {
        $this->get('/categories')->assertRedirect('/login');
        $this->get('/meals')->assertRedirect('/login');
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_a_signed_in_user_can_create_a_category_and_a_meal(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/categories', ['name' => 'Pizza'])->assertRedirect('/categories');

        $category = Category::where('name', 'Pizza')->firstOrFail();

        $this->actingAs($user)
            ->post('/meals', ['category_id' => $category->id, 'name' => 'Margherita', 'price' => 8.5])
            ->assertRedirect('/meals');

        $this->assertDatabaseHas('meals', ['name' => 'Margherita', 'category_id' => $category->id]);
    }

    public function test_a_meal_requires_an_existing_category(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from('/meals')
            ->post('/meals', ['category_id' => 999, 'name' => 'Ghost meal', 'price' => 5])
            ->assertSessionHasErrors('category_id');

        $this->assertDatabaseMissing('meals', ['name' => 'Ghost meal']);
    }

    public function test_a_category_can_be_deleted_with_its_meals(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Drinks']);
        Meal::create(['category_id' => $category->id, 'name' => 'Tea', 'price' => 2]);

        $this->actingAs($user)->delete('/categories/'.$category->id)->assertRedirect('/categories');

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
        $this->assertDatabaseMissing('meals', ['category_id' => $category->id]);
    }
}
