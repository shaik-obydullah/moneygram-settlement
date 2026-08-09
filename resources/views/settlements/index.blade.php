@extends('layouts.app')

@section('title', 'Settlements')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" class="flex flex-wrap items-center gap-2">
            <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                <option value="">All statuses</option>
                @foreach (['draft', 'pending', 'approved', 'rejected'] as $status)
                    <option value="{{ $status }}" @selected(request('status') == $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
            <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900">Filter</button>
        </form>
        <a href="{{ route('settlements.create') }}" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">+ Create Batch</a>
    </div>

    <x-card>
        <div class="-mx-5 overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-100 text-left text-xs uppercase tracking-wide text-slate-500">
                        <th class="px-5 py-3 font-medium">Batch Date</th>
                        <th class="px-5 py-3 font-medium">Transactions</th>
                        <th class="px-5 py-3 font-medium">Expected</th>
                        <th class="px-5 py-3 font-medium">Actual</th>
                        <th class="px-5 py-3 font-medium">Difference</th>
                        <th class="px-5 py-3 font-medium">Status</th>
                        <th class="px-5 py-3 font-medium">Approved By</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($settlements as $settlement)
                        <tr class="border-b border-slate-50 transition hover:bg-slate-50/60 last:border-0">
                            <td class="px-5 py-3">
                                <a href="{{ route('settlements.show', $settlement) }}" class="font-medium text-emerald-600 hover:underline">{{ $settlement->batch_date->toDateString() }}</a>
                            </td>
                            <td class="px-5 py-3 text-slate-600">{{ $settlement->total_transactions }}</td>
                            <td class="px-5 py-3 font-medium text-slate-800">{{ number_format($settlement->expected_amount, 2) }}</td>
                            <td class="px-5 py-3 text-slate-600">{{ number_format($settlement->actual_amount, 2) }}</td>
                            <td class="px-5 py-3 {{ $settlement->difference < 0 ? 'text-red-600' : ($settlement->difference > 0 ? 'text-amber-600' : 'text-slate-400') }}">
                                {{ $settlement->difference == 0 ? '—' : number_format($settlement->difference, 2) }}
                            </td>
                            <td class="px-5 py-3"><x-status-badge :status="$settlement->status" /></td>
                            <td class="px-5 py-3 text-slate-600">{{ $settlement->approver?->name ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-10 text-center text-slate-400">No settlements found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $settlements->links() }}
        </div>
    </x-card>
@endsection
