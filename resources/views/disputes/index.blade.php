@extends('layouts.app')

@section('title', 'Disputes')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" class="flex flex-wrap items-center gap-2">
            <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                <option value="">All statuses</option>
                @foreach (['open', 'in_review', 'resolved', 'rejected'] as $status)
                    <option value="{{ $status }}" @selected(request('status') == $status)>{{ ucwords(str_replace('_', ' ', $status)) }}</option>
                @endforeach
            </select>
            <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900">Filter</button>
        </form>
        <a href="{{ route('disputes.create') }}" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">+ New Dispute</a>
    </div>

    <x-card>
        <div class="-mx-5 overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-100 text-left text-xs uppercase tracking-wide text-slate-500">
                        <th class="px-5 py-3 font-medium">Transaction</th>
                        <th class="px-5 py-3 font-medium">Agent</th>
                        <th class="px-5 py-3 font-medium">Type</th>
                        <th class="px-5 py-3 font-medium">Description</th>
                        <th class="px-5 py-3 font-medium">Status</th>
                        <th class="px-5 py-3 font-medium">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($disputes as $dispute)
                        <tr class="border-b border-slate-50 transition hover:bg-slate-50/60 last:border-0">
                            <td class="px-5 py-3">
                                <a href="{{ route('disputes.show', $dispute) }}" class="font-medium text-emerald-600 hover:underline">{{ $dispute->transaction?->reference }}</a>
                            </td>
                            <td class="px-5 py-3 text-slate-600">{{ $dispute->agent?->name }}</td>
                            <td class="px-5 py-3 text-slate-600">{{ $dispute->type }}</td>
                            <td class="max-w-xs truncate px-5 py-3 text-slate-600">{{ $dispute->description }}</td>
                            <td class="px-5 py-3"><x-status-badge :status="$dispute->status" /></td>
                            <td class="px-5 py-3 text-slate-500">{{ $dispute->created_at?->toDateString() }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-10 text-center text-slate-400">No disputes found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $disputes->links() }}
        </div>
    </x-card>
@endsection
