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

            if (($data['currency'] ?? 'USD') !== 'BDT') {
                $rate = ExchangeRate::rateFor(
                    $data['currency'],
                    $data['transaction_date'] ?? now()->toDateString(),
                ) ?? ($data['exchange_rate'] ?? 1);

                $data['exchange_rate'] = $rate;
                $data['local_amount'] = round($data['amount'] * $rate, 2);
            } else {
                $data['exchange_rate'] = 1;
                $data['local_amount'] = $data['amount'];
            }

            $transaction = Transaction::query()->create($data);

            (new CommissionService)->calculateFor($transaction);
            $this->audit('created', $transaction, null, $transaction->toArray());

            return $transaction;
        });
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
