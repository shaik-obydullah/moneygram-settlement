<?php

namespace Database\Factories;

use App\Models\Settlement;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Settlement>
 */
class SettlementFactory extends Factory
{
    public function definition(): array
    {
        $expected = fake()->randomFloat(2, 10000, 200000);

        return [
            'batch_date' => fake()->dateTimeBetween('-30 days', 'now')->format('Y-m-d'),
            'status' => fake()->randomElement(['pending', 'approved']),
            'total_transactions' => fake()->numberBetween(5, 200),
            'expected_amount' => $expected,
            'actual_amount' => $expected,
            'difference' => 0,
            'notes' => null,
            'approved_by' => null,
        ];
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'approved']);
    }

    public function withDiscrepancy(): static
    {
        return $this->state(function (array $attributes) {
            $expected = $attributes['expected_amount'] ?? fake()->randomFloat(2, 10000, 200000);
            $actual = round($expected - fake()->randomFloat(2, 10, 1000), 2);

            return [
                'expected_amount' => $expected,
                'actual_amount' => $actual,
                'difference' => round($actual - $expected, 2),
            ];
        });
    }
}
