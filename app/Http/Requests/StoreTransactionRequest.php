<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'reference' => ['nullable', 'string', 'max:50', Rule::unique('transactions', 'reference')->ignore($this->route('transaction')?->id)],
            'agent_id' => ['required', 'exists:agents,id'],
            'sender_name' => ['required', 'string', 'max:255'],
            'sender_country' => ['required', 'string', 'max:100'],
            'receiver_name' => ['required', 'string', 'max:255'],
            'receiver_phone' => ['required', 'string', 'max:30'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'currency' => ['required', 'string', 'max:3'],
            'exchange_rate' => ['nullable', 'numeric', 'min:0'],
            'type' => ['required', 'in:send,receive'],
            'status' => ['nullable', 'in:received,validated,settled,paid'],
            'transaction_date' => ['nullable', 'date'],
        ];
    }
}
