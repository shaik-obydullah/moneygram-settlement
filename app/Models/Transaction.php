<?php

namespace App\Models;

use Database\Factories\TransactionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'reference',
    'agent_id',
    'sender_name',
    'sender_country',
    'receiver_name',
    'receiver_phone',
    'amount',
    'currency',
    'exchange_rate',
    'local_amount',
    'commission',
    'type',
    'status',
    'settlement_id',
    'transaction_date',
])]
class Transaction extends Model
{
    /** @use HasFactory<TransactionFactory> */
    use HasFactory;

    public const STATUSES = ['received', 'validated', 'settled', 'paid'];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'exchange_rate' => 'decimal:4',
            'local_amount' => 'decimal:2',
            'commission' => 'decimal:2',
            'transaction_date' => 'date',
        ];
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class);
    }

    public function settlement(): BelongsTo
    {
        return $this->belongsTo(Settlement::class);
    }

    public function commissionRecord(): HasOne
    {
        return $this->hasOne(Commission::class);
    }

    public function dispute(): HasOne
    {
        return $this->hasOne(Dispute::class);
    }
}
