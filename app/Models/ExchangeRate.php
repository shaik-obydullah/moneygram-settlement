<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'currency',
    'rate',
    'effective_date',
])]
class ExchangeRate extends Model
{
    protected function casts(): array
    {
        return [
            'rate' => 'decimal:4',
            'effective_date' => 'date',
        ];
    }

    public static function rateFor(string $currency, string $date): ?string
    {
        return static::query()
            ->where('currency', strtoupper($currency))
            ->where('effective_date', '<=', $date)
            ->orderByDesc('effective_date')
            ->value('rate');
    }
}
