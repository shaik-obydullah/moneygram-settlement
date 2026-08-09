<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SettlementResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'batch_date' => $this->batch_date?->toDateString(),
            'status' => $this->status,
            'total_transactions' => $this->total_transactions,
            'expected_amount' => (float) $this->expected_amount,
            'actual_amount' => (float) $this->actual_amount,
            'difference' => (float) $this->difference,
            'notes' => $this->notes,
            'approved_by' => $this->whenLoaded('approver', fn () => $this->approver?->name),
            'items' => SettlementItemResource::collection($this->whenLoaded('items')),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
