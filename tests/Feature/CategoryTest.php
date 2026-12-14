<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_category(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/categories', ['name' => 'Jedzenie', 'color' => '#ff0000'])
            ->assertRedirect(route('categories.index'));

        $this->assertDatabaseHas('categories', ['name' => 'Jedzenie', 'user_id' => $user->id]);
    }

    public function test_user_cannot_edit_foreign_category(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $category = $owner->categories()->create(['name' => 'Cudza']);

        $this->actingAs($other)->put("/categories/{$category->id}", ['name' => 'Zmiana'])
            ->assertForbidden();
    }

    public function test_duplicate_name_is_rejected(): void
    {
        $user = User::factory()->create();
        $user->categories()->create(['name' => 'Dom']);

        $this->actingAs($user)->post('/categories', ['name' => 'Dom'])
            ->assertSessionHasErrors('name');
    }

    public function test_guest_cannot_see_categories(): void
    {
        $this->get('/categories')->assertRedirect(route('login'));
    }
}