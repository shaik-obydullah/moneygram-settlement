@extends('layouts.app')

@section('title', 'Edit Transaction '.$transaction->reference)

@section('content')
    <div class="mx-auto max-w-2xl">
        <x-card title="Edit Transaction">
            <x-slot:action><a href="{{ route('transactions.show', $transaction) }}" class="text-xs font-medium text-slate-500 hover:text-slate-700">&larr; Back</a></x-slot:action>

            <form method="POST" action="{{ route('transactions.update', $transaction) }}" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <x-form.input label="Reference" name="reference" :value="$transaction->reference" />
                    <x-form.input label="Agent" name="agent_id" :options="$agents->pluck('code', 'id')->map(fn ($code, $id) => $agents->firstWhere('id', $id)->name.' ('.$code.')')" :value="$transaction->agent_id" required />
                    <x-form.input label="Sender Name" name="sender_name" :value="$transaction->sender_name" required />
                    <x-form.input label="Sender Country" name="sender_country" :value="$transaction->sender_country" required />
                    <x-form.input label="Receiver Name" name="receiver_name" :value="$transaction->receiver_name" required />
                    <x-form.input label="Receiver Phone" name="receiver_phone" :value="$transaction->receiver_phone" required />
                    <x-form.input label="Amount" name="amount" type="number" step="0.01" min="0.01" :value="$transaction->amount" required />
                    <x-form.input label="Currency" name="currency" :value="$transaction->currency" required />
                    <x-form.input label="Exchange Rate" name="exchange_rate" type="number" step="0.0001" :value="$transaction->exchange_rate" placeholder="Auto from exchange rates if blank" />
                    <x-form.input label="Transaction Date" name="transaction_date" type="date" :value="$transaction->transaction_date?->toDateString()" />
                    <x-form.input label="Type" name="type" :options="['receive' => 'Receive', 'send' => 'Send']" :value="$transaction->type" required />
                    <x-form.input label="Status" name="status" :options="['received' => 'Received', 'validated' => 'Validated', 'settled' => 'Settled', 'paid' => 'Paid']" :value="$transaction->status" />
                </div>

                <div class="rounded-lg bg-slate-50 px-4 py-3 text-xs text-slate-500">
                    Local amount will be recalculated as amount &times; exchange rate, and the commission for the agent will be re-derived on save.
                </div>

                <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
                    <a href="{{ route('transactions.show', $transaction) }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Cancel</a>
                    <button class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Save Changes</button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
