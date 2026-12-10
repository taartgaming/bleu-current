<?php

namespace Database\Factories;

use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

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
            'business_id' => null,
            'amount' => fake()->randomFloat(2, 5, 100),
            'billing_cycle' => fake()->randomElement(['week', 'month', 'year']),
            'status' => 'active',
            'started_at' => now()->subDays(10),
        ];
    }

    public function paused(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'paused']);
    }

    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'cancelled']);
    }
}
