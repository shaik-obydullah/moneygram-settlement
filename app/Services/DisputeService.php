<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Dispute;
use App\Models\Transaction;

class DisputeService
{
    public function create(array $data): Dispute
    {
        $dispute = Dispute::query()->create($data);

        AuditLog::query()->create([
            'user_id' => auth()->id(),
            'action' => 'dispute.created',
            'subject_type' => Dispute::class,
            'subject_id' => $dispute->id,
            'new_values' => $dispute->toArray(),
            'ip_address' => request()->ip(),
        ]);

        return $dispute;
    }

    public function resolve(Dispute $dispute, string $resolution, string $status = 'resolved'): Dispute
    {
        $dispute->update([
            'status' => $status,
            'resolution' => $resolution,
            'resolved_by' => auth()->id(),
        ]);

        if ($status === 'resolved' && $dispute->transaction->status === 'received') {
            $dispute->transaction->update(['status' => 'validated']);
        }

        AuditLog::query()->create([
            'user_id' => auth()->id(),
            'action' => "dispute.{$status}",
            'subject_type' => Dispute::class,
            'subject_id' => $dispute->id,
            'new_values' => ['status' => $status, 'resolution' => $resolution],
            'ip_address' => request()->ip(),
        ]);

        return $dispute;
    }

    public function addAttachment(Dispute $dispute, string $filePath): void
    {
        $dispute->attachments()->create(['file_path' => $filePath]);
    }

    public function openForTransaction(Transaction $transaction): ?Dispute
    {
        return Dispute::query()
            ->where('transaction_id', $transaction->id)
            ->whereNotIn('status', ['resolved', 'rejected'])
            ->first();
    }
}
