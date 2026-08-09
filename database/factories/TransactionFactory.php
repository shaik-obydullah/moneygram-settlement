<?php

namespace Database\Factories;

use App\Models\Settlement;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Transaction>
 */
class TransactionFactory extends Factory
{
    public function definition(): array
    {
        $amount = fake()->randomFloat(2, 50, 5000);
        $currency = fake()->randomElement(['USD', 'GBP', 'SAR', 'AED']);
        $rate = fake()->randomFloat(4, 90, 130);
        $type = fake()->randomElement(['send', 'receive']);

        return [
            'reference' => 'MG'.strtoupper(fake()->unique()->bothify('??????###')),
            'agent_id' => null,
            'sender_name' => fake()->name(),
            'sender_country' => fake()->countryCode(),
            'receiver_name' => fake()->name(),
            'receiver_phone' => fake()->numerify('01########'),
            'amount' => $amount,
            'currency' => $currency,
            'exchange_rate' => $rate,
            'local_amount' => round($amount * $rate, 2),
            'commission' => round($amount * fake()->randomElement([0.005, 0.01, 0.015, 0.02]), 2),
            'type' => $type,
            'status' => fake()->randomElement(['received', 'validated', 'settled', 'paid']),
            'settlement_id' => null,
            'transaction_date' => fake()->dateTimeBetween('-30 days', 'now')->format('Y-m-d'),
        ];
    }

    public function unassigned(): static
    {
        return $this->state(fn (array $attributes) => ['settlement_id' => null]);
    }

    public function received(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'received', 'settlement_id' => null]);
    }

    public function settled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'settled',
            'settlement_id' => Settlement::factory(),
        ]);
    }

    public function forDate(string $date): static
    {
        return $this->state(fn (array $attributes) => [
            'transaction_date' => $date,
            'settlement_id' => null,
        ]);
    }
}
