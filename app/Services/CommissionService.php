<?php

namespace App\Services;

use App\Models\Agent;
use App\Models\Commission;
use App\Models\Transaction;

class CommissionService
{
    public function calculateFor(Transaction $transaction): ?Commission
    {
        $rate = $this->rateFor($transaction);
        $amount = round($transaction->amount * $rate, 2);

        return Commission::query()->updateOrCreate(
            ['transaction_id' => $transaction->id],
            [
                'agent_id' => $transaction->agent_id,
                'rate' => $rate,
                'amount' => $amount,
                'status' => 'pending',
            ],
        );
    }

    public function rateFor(Transaction $transaction): float
    {
        $agent = $transaction->agent ?? Agent::find($transaction->agent_id);

        if (! $agent) {
            return 0;
        }

        $rate = $agent->commissionRate();

        if ($transaction->type === 'receive') {
            $rate *= 0.5;
        }

        return $rate;
    }

    public function markPaid(Commission $commission): void
    {
        $commission->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);
    }

    public function payAgent(Agent $agent, int $year, int $month): float
    {
        $total = $agent->commissions()
            ->where('status', 'pending')
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->sum('amount');

        $agent->commissions()
            ->where('status', 'pending')
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);

        return (float) $total;
    }
}
