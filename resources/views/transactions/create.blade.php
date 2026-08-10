@extends('layouts.app')

@section('title', 'New Transaction')

@section('content')
    <div class="mx-auto max-w-2xl">
        <x-card title="Create Transaction">
            <x-slot:action><a href="{{ route('transactions.index') }}" class="text-xs font-medium text-slate-500 hover:text-slate-700">&larr; Back</a></x-slot:action>
            <form method="POST" action="{{ route('transactions.store') }}" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <x-form.input label="Reference (optional)" name="reference" placeholder="Leave blank to auto-generate" />
                    <x-form.input label="Agent" name="agent_id" :options="$agents->pluck('code', 'id')->map(fn ($code, $id) => $agents->firstWhere('id', $id)->name.' ('.$code.')')" required />
                    <x-form.input label="Sender Name" name="sender_name" required />
                    <x-form.input label="Sender Country" name="sender_country" required placeholder="e.g. US, UK, SA" />
                    <x-form.input label="Receiver Name" name="receiver_name" required />
                    <x-form.input label="Receiver Phone" name="receiver_phone" required />
                    <x-form.input label="Amount" name="amount" type="number" step="0.01" min="0.01" required />
                    <x-form.input label="Currency" name="currency" required value="USD" />
                    <x-form.input label="Exchange Rate" name="exchange_rate" type="number" step="0.0001" placeholder="Optional - auto from exchange rates" />
                    <x-form.input label="Transaction Date" name="transaction_date" type="date" value="{{ now()->toDateString() }}" />
                    <x-form.input label="Type" name="type" :options="['receive' => 'Receive', 'send' => 'Send']" required />
                </div>
                <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
                    <a href="{{ route('transactions.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Cancel</a>
                    <button class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Create Transaction</button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
