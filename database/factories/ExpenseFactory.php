<?php

namespace Database\Factories;

use App\Models\Expense;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Expense>
 */
class ExpenseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'category_id' => null,
            'subscription_id' => null,
            'amount' => fake()->randomFloat(2, 5, 300),
            'spent_at' => fake()->dateTimeBetween('-60 days', 'now')->format('Y-m-d'),
            'note' => fake()->sentence(3),
        ];
    }
}
