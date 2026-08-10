<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\ExchangeRate;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransactionService
{
    public function create(array $data): Transaction
    {
        return DB::transaction(function () use ($data) {
            $data['reference'] ??= $this->generateReference();
            $data['status'] ??= 'received';
            $data['transaction_date'] ??= now()->toDateString();

            $transaction = new Transaction($data);
            $this->applyAmounts($transaction);
            $transaction->save();

            (new CommissionService)->calculateFor($transaction);
            $this->audit('created', $transaction, null, $transaction->toArray());

            return $transaction;
        });
    }

    public function update(Transaction $transaction, array $data): Transaction
    {
        return DB::transaction(function () use ($transaction, $data) {
            $old = $transaction->toArray();
            $transaction->fill($data);
            $this->applyAmounts($transaction);
            $transaction->save();

            (new CommissionService)->calculateFor($transaction);
            $this->audit('updated', $transaction, $old, $transaction->toArray());

            return $transaction;
        });
    }

    public function delete(Transaction $transaction): void
    {
        DB::transaction(function () use ($transaction) {
            $old = $transaction->toArray();
            $transaction->delete();
            $this->audit('deleted', $transaction, $old, null);
        });
    }

    private function applyAmounts(Transaction $transaction): void
    {
        if (($transaction->currency ?: 'USD') !== 'BDT') {
            $rate = $transaction->exchange_rate
                ?? ExchangeRate::rateFor($transaction->currency, $transaction->transaction_date ?? now()->toDateString())
                ?? 1;
            $transaction->exchange_rate = $rate;
            $transaction->local_amount = round($transaction->amount * $rate, 2);
        } else {
            $transaction->exchange_rate = 1;
            $transaction->local_amount = $transaction->amount;
        }
    }

    public function import(array $rows): array
    {
        $created = 0;
        $failed = 0;

        foreach ($rows as $row) {
            try {
                $this->create($this->normalizeRow($row));
                $created++;
            } catch (\Throwable) {
                $failed++;
            }
        }

        return ['created' => $created, 'failed' => $failed];
    }

    public function markSettled(Transaction $transaction): void
    {
        $transaction->update(['status' => 'settled']);
        $this->audit('settled', $transaction, ['status' => 'validated'], ['status' => 'settled']);
    }

    public function markPaid(Transaction $transaction): void
    {
        $transaction->update(['status' => 'paid']);
        $this->audit('paid', $transaction, ['status' => 'settled'], ['status' => 'paid']);
    }

    public function generateReference(): string
    {
        do {
            $reference = 'MG'.strtoupper(Str::random(10));
        } while (Transaction::query()->where('reference', $reference)->exists());

        return $reference;
    }

    private function normalizeRow(array $row): array
    {
        $row['amount'] = (float) ($row['amount'] ?? 0);
        $row['currency'] = strtoupper($row['currency'] ?? 'USD');

        return $row;
    }

    private function audit(string $action, Transaction $transaction, ?array $old, ?array $new): void
    {
        AuditLog::query()->create([
            'user_id' => auth()->id(),
            'action' => "transaction.{$action}",
            'subject_type' => Transaction::class,
            'subject_id' => $transaction->id,
            'old_values' => $old,
            'new_values' => $new,
            'ip_address' => request()->ip(),
        ]);
    }
}
