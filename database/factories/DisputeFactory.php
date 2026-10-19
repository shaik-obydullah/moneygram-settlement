<?php

namespace Database\Factories;

use App\Models\Agent;
use App\Models\Dispute;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Dispute>
 */
class DisputeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'transaction_id' => Transaction::factory(),
            'agent_id' => Agent::factory(),
            'type' => fake()->randomElement(['amount_mismatch', 'duplicate', 'fraud', 'other']),
            'status' => fake()->randomElement(['open', 'in_review', 'resolved', 'rejected']),
            'description' => fake()->sentence(8),
            'resolution' => null,
            'resolved_by' => null,
        ];
    }

    public function open(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'open']);
    }
}
