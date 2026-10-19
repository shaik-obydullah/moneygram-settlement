@extends('layouts.app')

@section('title', 'Dispute #'.$dispute->id)

@section('content')
    <div class="mb-4">
        <a href="{{ route('disputes.index') }}" class="text-sm text-slate-500 hover:text-slate-700">&larr; Back to disputes</a>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <x-card title="Dispute Details">
                <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Transaction</dt>
                        <dd class="mt-1">
                            <a href="{{ route('transactions.show', $dispute->transaction) }}" class="font-medium text-emerald-600 hover:underline">{{ $dispute->transaction->reference }}</a>
                        </dd>
                    </div>
                    <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Status</dt><dd class="mt-1"><x-status-badge :status="$dispute->status" /></dd></div>
                    <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Type</dt><dd class="mt-1 text-slate-700">{{ $dispute->type }}</dd></div>
                    <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Agent</dt><dd class="mt-1 text-slate-700">{{ $dispute->agent?->name }}</dd></div>
                </dl>
                <div class="mt-4 border-t border-slate-100 pt-4">
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Description</dt>
                    <dd class="mt-1 whitespace-pre-wrap text-sm text-slate-700">{{ $dispute->description }}</dd>
                </div>
                @if ($dispute->resolution)
                    <div class="mt-4 rounded-lg bg-slate-50 p-4">
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Resolution</dt>
                        <dd class="mt-1 whitespace-pre-wrap text-sm text-slate-700">{{ $dispute->resolution }}</dd>
                        @if ($dispute->resolver)
                            <p class="mt-2 text-xs text-slate-500">Resolved by {{ $dispute->resolver->name }} on {{ $dispute->updated_at?->toDateString() }}</p>
                        @endif
                    </div>
                @endif
            </x-card>

            <x-card title="Attachments">
                @if ($dispute->attachments->isEmpty())
                    <p class="text-sm text-slate-500">No attachments.</p>
                @else
                    <ul class="space-y-2">
                        @foreach ($dispute->attachments as $attachment)
                            <li class="flex items-center gap-2 text-sm">
                                <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7.586l-6.293 6.293a1 1 0 001.414 1.414l6.293-6.293a3 3 0 00-4.243-4.243l-6.293 6.293a5 5 0 007.071 7.071l6.293-6.293"/></svg>
                                <a href="{{ Storage::disk('public')->url($attachment->file_path) }}" target="_blank" class="text-emerald-600 hover:underline">{{ basename($attachment->file_path) }}</a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-card>
        </div>

        <div class="space-y-6">
            <x-card title="Transaction Context">
                @if ($dispute->transaction)
                    <dl class="space-y-2 text-sm">
                        <div class="flex justify-between"><dt class="text-slate-500">Amount</dt><dd class="font-semibold text-slate-800">{{ number_format($dispute->transaction->amount, 2) }} {{ $dispute->transaction->currency }}</dd></div>
                        <div class="flex justify-between"><dt class="text-slate-500">Sender</dt><dd class="text-slate-800">{{ $dispute->transaction->sender_name }}</dd></div>
                        <div class="flex justify-between"><dt class="text-slate-500">Receiver</dt><dd class="text-slate-800">{{ $dispute->transaction->receiver_name }}</dd></div>
                        <div class="flex justify-between"><dt class="text-slate-500">Status</dt><dd><x-status-badge :status="$dispute->transaction->status" /></dd></div>
                    </dl>
                @endif
            </x-card>

            @if (in_array($dispute->status, ['open', 'in_review']))
                <x-card title="Resolve Dispute">
                    <form method="POST" action="{{ route('disputes.resolve', $dispute) }}" class="space-y-3">
                        @csrf
                        <textarea name="resolution" rows="4" required placeholder="Resolution notes"
                                  class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500"></textarea>
                        <div class="flex gap-2">
                            <button name="status" value="resolved" class="flex-1 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Resolve</button>
                            <button name="status" value="rejected" class="flex-1 rounded-lg border border-red-300 px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-50">Reject</button>
                        </div>
                    </form>
                </x-card>
            @endif
        </div>
    </div>
@endsection
