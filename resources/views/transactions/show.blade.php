@extends('layouts.app')

@section('title', 'Transaction '.$transaction->reference)

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('transactions.index') }}" class="text-sm text-slate-500 hover:text-slate-700">&larr; Back to transactions</a>
        <div class="flex items-center gap-2">
            <a href="{{ route('transactions.edit', $transaction) }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Edit</a>
            @if ($transaction->settlement_id === null)
                <form method="POST" action="{{ route('transactions.destroy', $transaction) }}"
                      onsubmit="return confirm('Delete transaction {{ $transaction->reference }}? This cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button class="rounded-lg border border-red-200 px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-50">Delete</button>
                </form>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <x-card title="Transaction Details">
                <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Reference</dt><dd class="mt-1 font-semibold text-slate-800">{{ $transaction->reference }}</dd></div>
                    <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Status</dt><dd class="mt-1"><x-status-badge :status="$transaction->status" /></dd></div>
                    <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Type</dt><dd class="mt-1"><x-status-badge :status="$transaction->type" /></dd></div>
                    <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Transaction Date</dt><dd class="mt-1 text-slate-700">{{ $transaction->transaction_date?->toDateString() }}</dd></div>
                    <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Amount</dt><dd class="mt-1 text-lg font-bold text-slate-800">{{ number_format($transaction->amount, 2) }} {{ $transaction->currency }}</dd></div>
                    <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Local Amount (BDT)</dt><dd class="mt-1 text-lg font-bold text-slate-800">{{ number_format($transaction->local_amount, 2) }}</dd></div>
                    <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Exchange Rate</dt><dd class="mt-1 text-slate-700">{{ number_format($transaction->exchange_rate, 4) }}</dd></div>
                    <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Commission</dt><dd class="mt-1 text-slate-700">{{ number_format($transaction->commission, 2) }}</dd></div>
                </dl>
            </x-card>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <x-card title="Sender">
                    <dl>
                        <div class="mb-3"><dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Name</dt><dd class="mt-1 text-slate-800">{{ $transaction->sender_name }}</dd></div>
                        <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Country</dt><dd class="mt-1 text-slate-800">{{ $transaction->sender_country }}</dd></div>
                    </dl>
                </x-card>
                <x-card title="Receiver">
                    <dl>
                        <div class="mb-3"><dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Name</dt><dd class="mt-1 text-slate-800">{{ $transaction->receiver_name }}</dd></div>
                        <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Phone</dt><dd class="mt-1 text-slate-800">{{ $transaction->receiver_phone }}</dd></div>
                    </dl>
                </x-card>
            </div>

            @if ($transaction->dispute)
                <x-card title="Dispute">
                    <x-slot:action><a href="{{ route('disputes.show', $transaction->dispute) }}" class="text-xs font-medium text-emerald-600 hover:text-emerald-700">View dispute</a></x-slot:action>
                    <p class="text-sm text-slate-600">{{ $transaction->dispute->description }}</p>
                    <p class="mt-2"><x-status-badge :status="$transaction->dispute->status" /></p>
                </x-card>
            @endif
        </div>

        <div class="space-y-6">
            <x-card title="Agent">
                @if ($transaction->agent)
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-emerald-100 font-semibold text-emerald-700">
                            {{ strtoupper(substr($transaction->agent->name, 0, 1)) }}
                        </div>
                        <div>
                            <a href="{{ route('agents.show', $transaction->agent) }}" class="font-semibold text-slate-800 hover:text-emerald-600">{{ $transaction->agent->name }}</a>
                            <p class="text-xs text-slate-500">{{ $transaction->agent->code }} &middot; <x-status-badge :status="$transaction->agent->tier" /></p>
                        </div>
                    </div>
                @else
                    <p class="text-sm text-slate-500">No agent assigned.</p>
                @endif
            </x-card>

            <x-card title="Settlement">
                @if ($transaction->settlement)
                    <a href="{{ route('settlements.show', $transaction->settlement) }}" class="font-medium text-emerald-600 hover:underline">
                        Batch {{ $transaction->settlement->batch_date->toDateString() }}
                    </a>
                    <p class="mt-2"><x-status-badge :status="$transaction->settlement->status" /></p>
                @else
                    <p class="text-sm text-slate-500">Not yet included in a settlement batch.</p>
                @endif
            </x-card>

            <x-card title="Commission">
                @if ($transaction->commissionRecord)
                    <p class="text-lg font-bold text-slate-800">{{ number_format($transaction->commissionRecord->amount, 2) }}</p>
                    <p class="mt-1 text-xs text-slate-500">Rate: {{ $transaction->commissionRecord->rate * 100 }}%</p>
                    <p class="mt-2"><x-status-badge :status="$transaction->commissionRecord->status" /></p>
                @else
                    <p class="text-sm text-slate-500">No commission calculated.</p>
                @endif
            </x-card>
        </div>
    </div>
@endsection
