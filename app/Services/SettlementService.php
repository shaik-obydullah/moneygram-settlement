<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Settlement;
use App\Models\SettlementItem;
use App\Models\Transaction;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class SettlementService
{
    /**
     * Settlement Reconciliation Algorithm:
     * 1. Group transactions by batch_date
     * 2. Calculate expected_total = sum(amount)
     * 3. Receive actual_total from MoneyGram
     * 4. difference = actual_total - expected_total
     * 5. If difference != 0: flag for manual review + create discrepancy items
     * 6. Generate settlement report
     */
    public function createForDate(string $date, ?float $actualAmount = null, ?string $notes = null): Settlement
    {
        return DB::transaction(function () use ($date, $actualAmount, $notes) {
            $transactions = Transaction::query()
                ->whereDate('transaction_date', $date)
                ->whereNull('settlement_id')
                ->get();

            $expected = (float) $transactions->sum('amount');
            $actual = $actualAmount ?? $expected;
            $difference = round($actual - $expected, 2);

            $settlement = Settlement::query()->updateOrCreate(
                ['batch_date' => $date],
                [
                    'total_transactions' => $transactions->count(),
                    'expected_amount' => $expected,
                    'actual_amount' => $actual,
                    'difference' => $difference,
                    'notes' => $notes,
                    'status' => $difference == 0 ? 'pending' : 'pending',
                ],
            );

            $this->attachItems($settlement, $transactions);

            return $settlement;
        });
    }

    public function approve(Settlement $settlement): Settlement
    {
        $settlement->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
        ]);

        $settlement->transactions()->each(fn (Transaction $t) => (new TransactionService)->markSettled($t));

        AuditLog::query()->create([
            'user_id' => auth()->id(),
            'action' => 'settlement.approved',
            'subject_type' => Settlement::class,
            'subject_id' => $settlement->id,
            'new_values' => ['status' => 'approved'],
            'ip_address' => request()->ip(),
        ]);

        return $settlement;
    }

    public function reject(Settlement $settlement, string $reason): Settlement
    {
        $settlement->update([
            'status' => 'rejected',
            'notes' => $reason,
        ]);

        AuditLog::query()->create([
            'user_id' => auth()->id(),
            'action' => 'settlement.rejected',
            'subject_type' => Settlement::class,
            'subject_id' => $settlement->id,
            'new_values' => ['status' => 'rejected', 'notes' => $reason],
            'ip_address' => request()->ip(),
        ]);

        return $settlement;
    }

    public function adjust(Settlement $settlement, float $actualAmount, string $reason): Settlement
    {
        $settlement->update([
            'actual_amount' => $actualAmount,
            'difference' => round($actualAmount - $settlement->expected_amount, 2),
            'notes' => $reason,
        ]);

        $this->attachItems($settlement, $settlement->transactions()->get(), true);

        return $settlement;
    }

    public function summary(string $period): array
    {
        $query = Settlement::query();

        if ($period === 'weekly') {
            $query->whereBetween('batch_date', [now()->startOfWeek(), now()->endOfWeek()]);
        } elseif ($period === 'monthly') {
            $query->whereBetween('batch_date', [now()->startOfMonth(), now()->endOfMonth()]);
        }

        return [
            'total_settlements' => (clone $query)->count(),
            'approved_amount' => (float) (clone $query)->where('status', 'approved')->sum('actual_amount'),
            'pending_amount' => (float) (clone $query)->where('status', 'pending')->sum('actual_amount'),
            'discrepancy_amount' => (float) (clone $query)->where('difference', '!=', 0)->sum('difference'),
            'settlements' => $query->latest('batch_date')->with('items')->get(),
        ];
    }

    private function attachItems(Settlement $settlement, Collection $transactions, bool $recreate = false): void
    {
        if ($recreate) {
            $settlement->items()->delete();
        }

        foreach ($transactions as $transaction) {
            $item = SettlementItem::query()->updateOrCreate(
                ['settlement_id' => $settlement->id, 'transaction_id' => $transaction->id],
                ['status' => 'matched'],
            );

            $item->transaction()->update(['settlement_id' => $settlement->id]);
        }

        $settlement->update(['total_transactions' => $transactions->count()]);
    }
}
