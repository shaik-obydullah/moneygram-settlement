@extends('layouts.app')

@section('title', 'Settlement '.$settlement->batch_date->toDateString())

@section('content')
    <div class="mb-4">
        <a href="{{ route('settlements.index') }}" class="text-sm text-slate-500 hover:text-slate-700">&larr; Back to settlements</a>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <x-card title="Settlement Items">
                @if ($settlement->status === 'approved')
                    <x-slot:action>{{ $settlement->approver?->name ?? 'Approved' }}</x-slot:action>
                @endif
                @if ($settlement->items->isEmpty())
                    <p class="py-4 text-sm text-slate-500">No transactions in this batch.</p>
                @else
                    <div class="-mx-5 overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-slate-100 text-left text-xs uppercase tracking-wide text-slate-500">
                                    <th class="px-5 py-3 font-medium">Reference</th>
                                    <th class="px-5 py-3 font-medium">Agent</th>
                                    <th class="px-5 py-3 font-medium">Sender</th>
                                    <th class="px-5 py-3 font-medium">Receiver</th>
                                    <th class="px-5 py-3 font-medium">Amount</th>
                                    <th class="px-5 py-3 font-medium">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($settlement->items as $item)
                                    @php($t = $item->transaction)
                                    <tr class="border-b border-slate-50 last:border-0 hover:bg-slate-50/60">
                                        <td class="px-5 py-3">
                                            <a href="{{ route('transactions.show', $t) }}" class="font-medium text-emerald-600 hover:underline">{{ $t->reference }}</a>
                                        </td>
                                        <td class="px-5 py-3 text-slate-600">{{ $t->agent?->name }}</td>
                                        <td class="px-5 py-3 text-slate-600">{{ $t->sender_name }}</td>
                                        <td class="px-5 py-3 text-slate-600">{{ $t->receiver_name }}</td>
                                        <td class="px-5 py-3 font-medium text-slate-800">{{ number_format($t->amount, 2) }} {{ $t->currency }}</td>
                                        <td class="px-5 py-3"><x-status-badge :status="$t->status" /></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </x-card>
        </div>

        <div class="space-y-6">
            <x-card title="Batch Summary">
                <dl class="space-y-3">
                    <div class="flex justify-between"><dt class="text-sm text-slate-500">Status</dt><dd><x-status-badge :status="$settlement->status" /></dd></div>
                    <div class="flex justify-between"><dt class="text-sm text-slate-500">Batch Date</dt><dd class="font-medium text-slate-800">{{ $settlement->batch_date->toDateString() }}</dd></div>
                    <div class="flex justify-between"><dt class="text-sm text-slate-500">Transactions</dt><dd class="font-medium text-slate-800">{{ $settlement->total_transactions }}</dd></div>
                    <div class="flex justify-between"><dt class="text-sm text-slate-500">Expected</dt><dd class="font-medium text-slate-800">{{ number_format($settlement->expected_amount, 2) }}</dd></div>
                    <div class="flex justify-between"><dt class="text-sm text-slate-500">Actual (MoneyGram)</dt><dd class="font-medium text-slate-800">{{ number_format($settlement->actual_amount, 2) }}</dd></div>
                    <div class="flex justify-between border-t border-slate-100 pt-3">
                        <dt class="text-sm text-slate-500">Difference</dt>
                        <dd class="font-semibold {{ $settlement->difference == 0 ? 'text-emerald-600' : ($settlement->difference < 0 ? 'text-red-600' : 'text-amber-600') }}">
                            {{ $settlement->difference == 0 ? 'Matched' : number_format($settlement->difference, 2) }}
                        </dd>
                    </div>
                </dl>
                @if ($settlement->notes)
                    <div class="mt-4 rounded-lg bg-amber-50 p-3 text-sm text-amber-800 ring-1 ring-amber-200">{{ $settlement->notes }}</div>
                @endif
            </x-card>

            @if ($settlement->status === 'pending')
                <x-card title="Actions">
                    <div class="space-y-3">
                        <form method="POST" action="{{ route('settlements.approve', $settlement) }}">
                            @csrf
                            <button class="w-full rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Approve &amp; Mark Settled</button>
                        </form>
                        <form method="POST" action="{{ route('settlements.adjust', $settlement) }}" class="space-y-2">
                            @csrf
                            <input type="number" name="actual_amount" step="0.01" min="0" required placeholder="Actual amount from MoneyGram"
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                            <input type="text" name="notes" required placeholder="Reason for adjustment"
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                            <button class="w-full rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Adjust Amount</button>
                        </form>
                        <form method="POST" action="{{ route('settlements.reject', $settlement) }}" class="space-y-2"
                              onsubmit="return confirm('Reject this settlement?')">
                            @csrf
                            <input type="text" name="notes" required placeholder="Rejection reason"
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-red-500 focus:outline-none">
                            <button class="w-full rounded-lg border border-red-300 px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-50">Reject Settlement</button>
                        </form>
                    </div>
                </x-card>
            @endif
        </div>
    </div>
@endsection
