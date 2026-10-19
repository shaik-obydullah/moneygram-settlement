<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransactionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'reference' => $this->reference,
            'agent' => $this->whenLoaded('agent', fn () => [
                'id' => $this->agent->id,
                'name' => $this->agent->name,
                'code' => $this->agent->code,
            ]),
            'sender_name' => $this->sender_name,
            'sender_country' => $this->sender_country,
            'receiver_name' => $this->receiver_name,
            'receiver_phone' => $this->receiver_phone,
            'amount' => (float) $this->amount,
            'currency' => $this->currency,
            'exchange_rate' => (float) $this->exchange_rate,
            'local_amount' => (float) $this->local_amount,
            'commission' => (float) $this->commission,
            'type' => $this->type,
            'status' => $this->status,
            'transaction_date' => $this->transaction_date?->toDateString(),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
