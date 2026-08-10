@extends('layouts.app')

@section('title', 'Transactions')

@section('content')
    <div class="mb-4 flex flex-wrap items-center gap-3">
        <form method="GET" class="flex flex-1 flex-wrap items-center gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search reference, sender, receiver..."
                   class="min-w-0 flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
            <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                <option value="">All statuses</option>
                @foreach (['received', 'validated', 'settled', 'paid'] as $status)
                    <option value="{{ $status }}" @selected(request('status') == $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <select name="agent_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                <option value="">All agents</option>
                @foreach ($agents as $agent)
                    <option value="{{ $agent->id }}" @selected(request('agent_id') == $agent->id)>{{ $agent->name }}</option>
                @endforeach
            </select>
            <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900">Filter</button>
            @if (request()->hasAny(['search', 'status', 'agent_id']))
                <a href="{{ route('transactions.index') }}" class="text-sm text-slate-500 hover:text-slate-700">Clear</a>
            @endif
        </form>
        <div class="flex gap-2">
            <form method="POST" action="{{ route('transactions.import') }}" enctype="multipart/form-data" class="flex items-center gap-2">
                @csrf
                <input type="file" name="file" accept=".csv" required class="text-sm text-slate-500">
                <button class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Import CSV</button>
            </form>
            <a href="{{ route('transactions.create') }}" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">+ New Transaction</a>
        </div>
    </div>

    <x-card>
        <div class="-mx-5 overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-100 text-left text-xs uppercase tracking-wide text-slate-500">
                        <th class="px-5 py-3 font-medium">Reference</th>
                        <th class="px-5 py-3 font-medium">Agent</th>
                        <th class="px-5 py-3 font-medium">Sender</th>
                        <th class="px-5 py-3 font-medium">Receiver</th>
                        <th class="px-5 py-3 font-medium">Amount</th>
                        <th class="px-5 py-3 font-medium">Commission</th>
                        <th class="px-5 py-3 font-medium">Type</th>
                        <th class="px-5 py-3 font-medium">Status</th>
                        <th class="px-5 py-3 font-medium">Date</th>
                        <th class="px-5 py-3 font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $transaction)
                        <tr class="border-b border-slate-50 transition hover:bg-slate-50/60 last:border-0">
                            <td class="px-5 py-3">
                                <a href="{{ route('transactions.show', $transaction) }}" class="font-medium text-emerald-600 hover:underline">{{ $transaction->reference }}</a>
                            </td>
                            <td class="px-5 py-3 text-slate-600">{{ $transaction->agent?->name }}</td>
                            <td class="px-5 py-3 text-slate-600">{{ $transaction->sender_name }}<span class="block text-xs text-slate-400">{{ $transaction->sender_country }}</span></td>
                            <td class="px-5 py-3 text-slate-600">{{ $transaction->receiver_name }}<span class="block text-xs text-slate-400">{{ $transaction->receiver_phone }}</span></td>
                            <td class="px-5 py-3 font-medium text-slate-800">{{ number_format($transaction->amount, 2) }} <span class="text-xs text-slate-400">{{ $transaction->currency }}</span></td>
                            <td class="px-5 py-3 text-slate-600">{{ number_format($transaction->commission, 2) }}</td>
                            <td class="px-5 py-3"><x-status-badge :status="$transaction->type" /></td>
                            <td class="px-5 py-3"><x-status-badge :status="$transaction->status" /></td>
                            <td class="px-5 py-3 text-slate-500">{{ $transaction->transaction_date?->toDateString() }}</td>
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-1.5">
                                    <a href="{{ route('transactions.edit', $transaction) }}" class="rounded-md border border-slate-300 px-2 py-1 text-xs font-medium text-slate-600 hover:bg-slate-50">Edit</a>
                                    <form method="POST" action="{{ route('transactions.destroy', $transaction) }}"
                                          onsubmit="return confirm('Delete transaction {{ $transaction->reference }}? This cannot be undone.')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="rounded-md border border-red-200 px-2 py-1 text-xs font-medium text-red-600 hover:bg-red-50">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="10" class="px-5 py-10 text-center text-slate-400">No transactions found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $transactions->links() }}
        </div>
    </x-card>
@endsection
