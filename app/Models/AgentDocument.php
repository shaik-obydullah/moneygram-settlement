<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'agent_id',
    'type',
    'file_path',
])]
class AgentDocument extends Model
{
    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class);
    }
}
