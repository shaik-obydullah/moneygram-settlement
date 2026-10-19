<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'dispute_id',
    'file_path',
])]
class DisputeAttachment extends Model
{
    public function dispute(): BelongsTo
    {
        return $this->belongsTo(Dispute::class);
    }
}
