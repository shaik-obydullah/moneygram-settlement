@extends('layouts.app')

@section('title', 'Reports')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" class="flex items-center gap-2">
            <select name="period" class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                @foreach (['daily' => 'Today', 'weekly' => 'This Week', 'monthly' => 'This Month'] as $value => $label)
                    <option value="{{ $value }}" @selected($summary['period'] == $value)>{{ $label }}</option>
                @endforeach
            </select>
            <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900">Apply</button>
        </form>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('reports.export', 'transactions') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Export Transactions</a>
            <a href="{{ route('reports.export', 'settlements') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Export Settlements</a>
            <a href="{{ route('reports.export', 'commissions') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Export Commissions</a>
        </div>
    </div>

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-card>
            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Transactions</p>
            <p class="mt-1 text-2xl font-bold text-slate-800">{{ number_format($summary['transaction_count']) }}</p>
            <p class="mt-1 text-xs text-slate-500">Total volume {{ number_format($summary['volume'], 2) }}</p>
        </x-card>
        <x-card>
            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Commission</p>
            <p class="mt-1 text-2xl font-bold text-slate-800">{{ number_format($summary['commission'], 2) }}</p>
            <p class="mt-1 text-xs text-emerald-600">{{ number_format($summary['paid_commission'], 2) }} paid this period</p>
        </x-card>
        <x-card>
            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Settled Amount</p>
            <p class="mt-1 text-2xl font-bold text-slate-800">{{ number_format($summary['settled_amount'], 2) }}</p>
            <p class="mt-1 text-xs text-slate-500">Approved settlements</p>
        </x-card>
        <x-card>
            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Discrepancies</p>
            <p class="mt-1 text-2xl font-bold {{ $summary['discrepancy_amount'] == 0 ? 'text-emerald-600' : 'text-amber-600' }}">{{ number_format($summary['discrepancy_amount'], 2) }}</p>
            <p class="mt-1 text-xs text-slate-500">Unexplained difference</p>
        </x-card>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <x-card title="Monthly Volume (Last 6 Months)">
            @if ($monthlySeries->isEmpty())
                <p class="py-6 text-sm text-slate-500">No data yet.</p>
            @else
                @php($maxVolume = max($monthlySeries->max('volume'), 1))
                <div class="space-y-3">
                    @foreach ($monthlySeries as $point)
                        <div>
                            <div class="mb-1 flex justify-between text-xs text-slate-500">
                                <span class="font-medium text-slate-700">{{ \Carbon\Carbon::parse($point->month.'-01')->format('M Y') }}</span>
                                <span>{{ number_format($point->volume, 2) }} ({{ number_format($point->count) }} txns)</span>
                            </div>
                            <div class="h-2.5 overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full bg-emerald-500" style="width: {{ round(($point->volume / $maxVolume) * 100) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-card>

        <x-card title="Top Agents by Volume">
            @if ($agents->isEmpty())
                <p class="py-6 text-sm text-slate-500">No agents yet.</p>
            @else
                <div class="-mx-5 overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-slate-100 text-left text-xs uppercase tracking-wide text-slate-500">
                                <th class="px-5 py-3 font-medium">Agent</th>
                                <th class="px-5 py-3 font-medium">Transactions</th>
                                <th class="px-5 py-3 font-medium">Volume</th>
                                <th class="px-5 py-3 font-medium">Commission</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($agents as $agent)
                                <tr class="border-b border-slate-50 last:border-0">
                                    <td class="px-5 py-3"><a href="{{ route('agents.show', $agent) }}" class="font-medium text-emerald-600 hover:underline">{{ $agent->name }}</a></td>
                                    <td class="px-5 py-3 text-slate-600">{{ number_format($agent->transactions_count) }}</td>
                                    <td class="px-5 py-3 font-medium text-slate-800">{{ number_format($agent->volume, 2) }}</td>
                                    <td class="px-5 py-3 text-slate-600">{{ number_format($agent->commission, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </x-card>
    </div>
@endsection
