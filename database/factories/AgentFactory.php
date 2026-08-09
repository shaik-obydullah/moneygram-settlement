<?php

namespace Database\Factories;

use App\Models\Agent;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Agent>
 */
class AgentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'code' => strtoupper('AG'.fake()->unique()->numerify('#####')),
            'address' => fake()->address(),
            'phone' => fake()->phoneNumber(),
            'email' => fake()->unique()->safeEmail(),
            'tier' => fake()->randomElement(['bronze', 'silver', 'gold']),
            'status' => 'active',
            'balance' => fake()->randomFloat(2, 0, 100000),
            'user_id' => null,
        ];
    }

    public function gold(): static
    {
        return $this->state(fn (array $attributes) => ['tier' => 'gold']);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'inactive']);
    }
}
