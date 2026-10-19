<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DisputeResource extends JsonResource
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
            'agent' => $this->whenLoaded('agent', fn () => [
                'id' => $this->agent->id,
                'name' => $this->agent->name,
                'code' => $this->agent->code,
            ]),
            'type' => $this->type,
            'status' => $this->status,
            'description' => $this->description,
            'resolution' => $this->resolution,
            'resolved_by' => $this->whenLoaded('resolver', fn () => $this->resolver?->name),
            'attachments' => $this->whenLoaded('attachments', fn () => $this->attachments->pluck('file_path')),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
