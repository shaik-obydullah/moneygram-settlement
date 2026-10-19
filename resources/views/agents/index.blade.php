@extends('layouts.app')

@section('title', 'Agents')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" class="flex flex-wrap items-center gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or code..."
                   class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
            <select name="tier" class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                <option value="">All tiers</option>
                @foreach (['bronze', 'silver', 'gold'] as $tier)
                    <option value="{{ $tier }}" @selected(request('tier') == $tier)>{{ ucfirst($tier) }}</option>
                @endforeach
            </select>
            <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900">Filter</button>
            @if (request()->hasAny(['search', 'tier']))
                <a href="{{ route('agents.index') }}" class="text-sm text-slate-500 hover:text-slate-700">Clear</a>
            @endif
        </form>
        <a href="{{ route('agents.create') }}" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">+ New Agent</a>
    </div>

    <x-card>
        <div class="-mx-5 overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-100 text-left text-xs uppercase tracking-wide text-slate-500">
                        <th class="px-5 py-3 font-medium">Agent</th>
                        <th class="px-5 py-3 font-medium">Code</th>
                        <th class="px-5 py-3 font-medium">Tier</th>
                        <th class="px-5 py-3 font-medium">Contact</th>
                        <th class="px-5 py-3 font-medium">Transactions</th>
                        <th class="px-5 py-3 font-medium">Volume</th>
                        <th class="px-5 py-3 font-medium">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($agents as $agent)
                        <tr class="border-b border-slate-50 transition hover:bg-slate-50/60 last:border-0">
                            <td class="px-5 py-3">
                                <a href="{{ route('agents.show', $agent) }}" class="font-medium text-emerald-600 hover:underline">{{ $agent->name }}</a>
                            </td>
                            <td class="px-5 py-3 font-mono text-xs text-slate-500">{{ $agent->code }}</td>
                            <td class="px-5 py-3"><x-status-badge :status="$agent->tier" /></td>
                            <td class="px-5 py-3 text-slate-600">{{ $agent->phone ?? '—' }}<span class="block text-xs text-slate-400">{{ $agent->email }}</span></td>
                            <td class="px-5 py-3 text-slate-600">{{ number_format($agent->transactions_count) }}</td>
                            <td class="px-5 py-3 font-medium text-slate-800">{{ number_format($agent->volume, 2) }}</td>
                            <td class="px-5 py-3"><x-status-badge :status="$agent->status" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-10 text-center text-slate-400">No agents found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $agents->links() }}
        </div>
    </x-card>
@endsection
