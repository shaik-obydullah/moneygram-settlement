@extends('layouts.app')

@section('title', $agent->name)

@section('content')
    <div class="mb-4">
        <a href="{{ route('agents.index') }}" class="text-sm text-slate-500 hover:text-slate-700">&larr; Back to agents</a>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <x-card title="Recent Transactions">
                <x-slot:action><a href="{{ route('transactions.index', ['agent_id' => $agent->id]) }}" class="text-xs font-medium text-emerald-600 hover:text-emerald-700">View all</a></x-slot:action>
                @if ($recent->isEmpty())
                    <p class="py-4 text-sm text-slate-500">No transactions yet.</p>
                @else
                    <div class="-mx-5 overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-slate-100 text-left text-xs uppercase tracking-wide text-slate-500">
                                    <th class="px-5 py-3 font-medium">Reference</th>
                                    <th class="px-5 py-3 font-medium">Sender</th>
                                    <th class="px-5 py-3 font-medium">Receiver</th>
                                    <th class="px-5 py-3 font-medium">Amount</th>
                                    <th class="px-5 py-3 font-medium">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recent as $transaction)
                                    <tr class="border-b border-slate-50 last:border-0 hover:bg-slate-50/60">
                                        <td class="px-5 py-3">
                                            <a href="{{ route('transactions.show', $transaction) }}" class="font-medium text-emerald-600 hover:underline">{{ $transaction->reference }}</a>
                                        </td>
                                        <td class="px-5 py-3 text-slate-600">{{ $transaction->sender_name }}</td>
                                        <td class="px-5 py-3 text-slate-600">{{ $transaction->receiver_name }}</td>
                                        <td class="px-5 py-3 font-medium text-slate-800">{{ number_format($transaction->amount, 2) }} {{ $transaction->currency }}</td>
                                        <td class="px-5 py-3"><x-status-badge :status="$transaction->status" /></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </x-card>
        </div>

        <div class="space-y-6">
            <x-card title="Agent">
                <div class="flex items-center gap-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-emerald-100 text-lg font-bold text-emerald-700">
                        {{ strtoupper(substr($agent->name, 0, 1)) }}
                    </div>
                    <div>
                        <p class="font-semibold text-slate-800">{{ $agent->name }}</p>
                        <p class="font-mono text-xs text-slate-500">{{ $agent->code }}</p>
                    </div>
                </div>
                <dl class="mt-4 space-y-2 border-t border-slate-100 pt-4 text-sm">
                    <div class="flex justify-between"><dt class="text-slate-500">Tier</dt><dd><x-status-badge :status="$agent->tier" /></dd></div>
                    <div class="flex justify-between"><dt class="text-slate-500">Status</dt><dd><x-status-badge :status="$agent->status" /></dd></div>
                    @if ($agent->phone)<div class="flex justify-between"><dt class="text-slate-500">Phone</dt><dd class="text-slate-800">{{ $agent->phone }}</dd></div>@endif
                    @if ($agent->email)<div class="flex justify-between"><dt class="text-slate-500">Email</dt><dd class="text-slate-800">{{ $agent->email }}</dd></div>@endif
                </dl>
            </x-card>

            <x-card title="Performance">
                <dl class="space-y-3">
                    <div class="flex justify-between"><dt class="text-sm text-slate-500">Total Transactions</dt><dd class="font-semibold text-slate-800">{{ number_format($agent->transactions_count) }}</dd></div>
                    <div class="flex justify-between"><dt class="text-sm text-slate-500">Settled Transactions</dt><dd class="font-semibold text-slate-800">{{ number_format($settlementCount) }}</dd></div>
                    <div class="flex justify-between"><dt class="text-sm text-slate-500">Total Commission</dt><dd class="font-semibold text-slate-800">{{ number_format($totalCommission, 2) }}</dd></div>
                    <div class="flex justify-between"><dt class="text-sm text-slate-500">Pending Commission</dt><dd class="font-semibold text-amber-600">{{ number_format($pendingCommission, 2) }}</dd></div>
                </dl>
            </x-card>
        </div>
    </div>
@endsection
