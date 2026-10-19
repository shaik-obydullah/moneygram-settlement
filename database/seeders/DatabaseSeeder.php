<?php

namespace Database\Seeders;

use App\Models\Agent;
use App\Models\Dispute;
use App\Models\ExchangeRate;
use App\Models\Settlement;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call(RoleAndPermissionSeeder::class);

        $admin = User::query()->create([
            'name' => 'Admin User',
            'email' => 'admin@moneygram.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'active',
        ]);
        $admin->assignRole('admin');

        $manager = User::query()->create([
            'name' => 'Settlement Manager',
            'email' => 'manager@moneygram.com',
            'password' => Hash::make('password'),
            'role' => 'manager',
            'status' => 'active',
        ]);
        $manager->assignRole('manager');

        $agentUser = User::query()->create([
            'name' => 'Agent User',
            'email' => 'agent@moneygram.com',
            'password' => Hash::make('password'),
            'role' => 'agent',
            'status' => 'active',
        ]);
        $agentUser->assignRole('agent');

        $agents = Agent::factory(12)->create();
        $agents->first()->update(['user_id' => $agentUser->id]);

        $transactions = Transaction::factory(150)->make()->each(function (Transaction $transaction) use ($agents) {
            $transaction->agent_id = $agents->random()->id;
            $transaction->save();
        });

        $this->seedSettlements($transactions);
        $this->seedCommissions($transactions);
        $this->seedDisputes();
        $this->seedSettings();
    }

    private function seedSettlements($transactions): void
    {
        $transactions->groupBy(fn (Transaction $t) => $t->transaction_date->toDateString())
            ->each(function ($group, $date) {
                $expected = $group->sum('amount');

                $settlement = Settlement::query()->create([
                    'batch_date' => $date,
                    'status' => fake()->randomElement(['pending', 'approved']),
                    'total_transactions' => $group->count(),
                    'expected_amount' => $expected,
                    'actual_amount' => $expected,
                    'difference' => 0,
                    'approved_by' => User::query()->where('role', 'admin')->first()?->id,
                ]);

                $group->each(function (Transaction $transaction) use ($settlement) {
                    $transaction->update([
                        'settlement_id' => $settlement->id,
                        'status' => in_array($settlement->status, ['approved', 'rejected']) ? 'settled' : 'validated',
                    ]);
                    $settlement->items()->create([
                        'transaction_id' => $transaction->id,
                        'status' => 'matched',
                    ]);
                });
            });
    }

    private function seedCommissions($transactions): void
    {
        $transactions->each(function (Transaction $transaction) {
            $rate = $transaction->amount > 0
                ? round($transaction->commission / $transaction->amount, 4)
                : 0;

            $transaction->commissionRecord()->create([
                'agent_id' => $transaction->agent_id,
                'rate' => $rate,
                'amount' => $transaction->commission,
                'status' => fake()->randomElement(['pending', 'paid']),
                'paid_at' => fake()->optional()->dateTimeBetween('-30 days', 'now'),
            ]);
        });
    }

    private function seedDisputes(): void
    {
        $transaction = Transaction::query()->where('status', '!=', 'settled')->first();

        if ($transaction) {
            Dispute::factory()->open()->create([
                'transaction_id' => $transaction->id,
                'agent_id' => $transaction->agent_id,
            ]);
        }
    }

    private function seedSettings(): void
    {
        Setting::set('company_name', 'MoneyGram Settlement Management', 'general');
        Setting::set('currency', 'BDT', 'general');
        Setting::set('commission.tiers', json_encode([
            'bronze' => 0.01,
            'silver' => 0.015,
            'gold' => 0.02,
        ]), 'commission');

        $rates = ['USD' => 118.5, 'GBP' => 148.2, 'SAR' => 31.6, 'AED' => 32.3, 'EUR' => 127.8];

        foreach ($rates as $currency => $rate) {
            ExchangeRate::query()->create([
                'currency' => $currency,
                'rate' => $rate,
                'effective_date' => now()->toDateString(),
            ]);
        }
    }
}
