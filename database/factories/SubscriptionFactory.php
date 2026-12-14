<?php

namespace Database\Factories;

use App\Models\Subscription;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Enums\BillingCycle;
use App\Enums\SubscriptionStatus;
use App\Models\User;

/**
 * @extends Factory<Subscription>
 */
class SubscriptionFactory extends Factory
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
            'name' => fake()->company(),
            'amount' => fake()->randomFloat(2, 10, 200),
            'billing_cycle' => BillingCycle::Monthly,
            'next_payment_date' => now()->addDays(fake()->numberBetween(1, 28))->toDateString(),
            'status' => SubscriptionStatus::Active,
        ];
    }
}
