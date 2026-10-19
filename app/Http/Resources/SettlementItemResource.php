<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SettlementItemResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'transaction' => $this->whenLoaded('transaction', fn () => [
                'id' => $this->transaction->id,
                'reference' => $this->transaction->reference,
                'amount' => (float) $this->transaction->amount,
                'currency' => $this->transaction->currency,
            ]),
            'status' => $this->status,
            'discrepancy_reason' => $this->discrepancy_reason,
        ];
    }
}
