@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-card>
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Transactions Today</p>
                    <p class="mt-1 text-2xl font-bold text-slate-800">{{ number_format($stats['transactions_today']) }}</p>
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-400">Total volume today: {{ number_format($stats['volume_today'], 2) }} {{ \App\Models\Setting::get('currency', 'BDT') }}</p>
        </x-card>

        <x-card>
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Pending Settlements</p>
                    <p class="mt-1 text-2xl font-bold text-slate-800">{{ number_format($stats['pending_settlements']) }}</p>
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-400">Awaiting reconciliation review</p>
        </x-card>

        <x-card>
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Open Disputes</p>
                    <p class="mt-1 text-2xl font-bold text-slate-800">{{ number_format($stats['open_disputes']) }}</p>
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-rose-50 text-rose-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-400">Open or under review</p>
        </x-card>

        <x-card>
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Pending Commission</p>
                    <p class="mt-1 text-2xl font-bold text-slate-800">{{ number_format($stats['pending_commission'], 2) }}</p>
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-400">{{ $stats['active_agents'] }} of {{ $stats['agents'] }} agents active</p>
        </x-card>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
        <x-card title="Volume - Last 14 Days" class="lg:col-span-2">
            <x-slot:action><span class="text-xs font-medium text-slate-500">{{ number_format($volumeByDay->sum(), 2) }} total</span></x-slot:action>
            @if ($volumeByDay->sum() == 0)
                <p class="py-8 text-center text-sm text-slate-400">No transaction data available.</p>
            @else
                @php $max = max($volumeByDay->max(), 1); @endphp
                <div class="flex h-52 items-end gap-1.5">
                    @foreach ($volumeByDay as $date => $total)
                        @php
                            $day = \Carbon\Carbon::parse($date);
                        @endphp
                        <div class="group flex h-full flex-1 flex-col justify-end">
                            <div class="flex flex-1 items-end">
                                <div class="relative w-full" style="height: {{ $total > 0 ? max(($total / $max) * 150, 3) : 0 }}px">
                                    <div class="pointer-events-none absolute inset-x-0 top-0 hidden justify-center group-hover:flex" style="transform: translateY(-100%)">
                                        <span class="whitespace-nowrap rounded-md bg-slate-800 px-1.5 py-0.5 text-[10px] font-medium text-white">{{ number_format($total, 2) }}</span>
                                    </div>
                                    <div class="h-full w-full rounded-t bg-emerald-500/80 transition hover:bg-emerald-600"
                                         title="{{ $day->format('d M') }}: {{ number_format($total, 2) }}"></div>
                                </div>
                            </div>
                            <div class="mt-1 hidden text-center text-[10px] text-slate-500 sm:block">{{ $day->format('D') }}<span class="text-slate-400"> {{ $day->format('d') }}</span></div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-2 flex justify-between text-[10px] text-slate-400">
                    <span>Avg {{ number_format($volumeByDay->sum() / 14, 2) }} per day</span>
                    <span>{{ $volumeByDay->keys()->first() }} to {{ $volumeByDay->keys()->last() }}</span>
                </div>
            @endif
        </x-card>

        <x-card title="Transactions by Status">
            @foreach (['received', 'validated', 'settled', 'paid'] as $status)
                @php
                    $count = $statusDistribution[$status] ?? 0;
                    $total = $statusDistribution->sum() ?: 1;
                    $pct = round(($count / $total) * 100);
                @endphp
                <div class="mb-4 last:mb-0">
                    <div class="mb-1 flex items-center justify-between text-sm">
                        <x-status-badge :status="$status" />
                        <span class="font-medium text-slate-600">{{ number_format($count) }}</span>
                    </div>
                    <div class="h-2 rounded-full bg-slate-100">
                        <div class="h-2 rounded-full bg-emerald-500" style="width: {{ $pct }}%"></div>
                    </div>
                </div>
            @endforeach
        </x-card>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <x-card title="Recent Transactions">
            <x-slot:action><a href="{{ route('transactions.index') }}" class="text-xs font-medium text-emerald-600 hover:text-emerald-700">View all</a></x-slot:action>
            <div class="-mx-5 overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 text-left text-xs text-slate-500">
                            <th class="px-5 py-2 font-medium">Reference</th>
                            <th class="px-5 py-2 font-medium">Agent</th>
                            <th class="px-5 py-2 font-medium">Amount</th>
                            <th class="px-5 py-2 font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentTransactions as $transaction)
                            <tr class="border-b border-slate-50 last:border-0">
                                <td class="px-5 py-2.5"><a class="font-medium text-emerald-600 hover:underline" href="{{ route('transactions.show', $transaction) }}">{{ $transaction->reference }}</a></td>
                                <td class="px-5 py-2.5 text-slate-600">{{ $transaction->agent?->name }}</td>
                                <td class="px-5 py-2.5 font-medium text-slate-800">{{ number_format($transaction->amount, 2) }} {{ $transaction->currency }}</td>
                                <td class="px-5 py-2.5"><x-status-badge :status="$transaction->status" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-6 text-center text-slate-400">No transactions yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>

        <x-card title="Recent Settlements">
            <x-slot:action><a href="{{ route('settlements.index') }}" class="text-xs font-medium text-emerald-600 hover:text-emerald-700">View all</a></x-slot:action>
            <div class="-mx-5 overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 text-left text-xs text-slate-500">
                            <th class="px-5 py-2 font-medium">Batch Date</th>
                            <th class="px-5 py-2 font-medium">Transactions</th>
                            <th class="px-5 py-2 font-medium">Expected</th>
                            <th class="px-5 py-2 font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentSettlements as $settlement)
                            <tr class="border-b border-slate-50 last:border-0">
                                <td class="px-5 py-2.5"><a class="font-medium text-emerald-600 hover:underline" href="{{ route('settlements.show', $settlement) }}">{{ $settlement->batch_date->toDateString() }}</a></td>
                                <td class="px-5 py-2.5 text-slate-600">{{ $settlement->total_transactions }}</td>
                                <td class="px-5 py-2.5 font-medium text-slate-800">{{ number_format($settlement->expected_amount, 2) }}</td>
                                <td class="px-5 py-2.5"><x-status-badge :status="$settlement->status" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-6 text-center text-slate-400">No settlements yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>
    </div>
@endsection
