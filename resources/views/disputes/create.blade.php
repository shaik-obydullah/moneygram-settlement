@extends('layouts.app')

@section('title', 'New Dispute')

@section('content')
    <div class="mx-auto max-w-2xl">
        <x-card title="Create Dispute">
            <x-slot:action><a href="{{ route('disputes.index') }}" class="text-xs font-medium text-slate-500 hover:text-slate-700">&larr; Back</a></x-slot:action>
            <form method="POST" action="{{ route('disputes.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label for="transaction_id" class="mb-1 block text-sm font-medium text-slate-700">Transaction <span class="text-red-500">*</span></label>
                    <select name="transaction_id" id="transaction_id" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                        <option value="">-- Select transaction --</option>
                        @foreach ($transactions as $transaction)
                            <option value="{{ $transaction->id }}" @selected(old('transaction_id') == $transaction->id)>
                                {{ $transaction->reference }} &middot; {{ $transaction->sender_name }} &rarr; {{ $transaction->receiver_name }} ({{ $transaction->agent?->name }})
                            </option>
                        @endforeach
                    </select>
                    @error('transaction_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <x-form.input label="Dispute Type" name="type" required placeholder="e.g. amount_mismatch, duplicate_payment, fraud" />
                <x-form.input label="Description" name="description" required placeholder="Describe the issue in detail" />
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Attachments</label>
                    <input type="file" name="attachments[]" multiple accept="image/*,.pdf"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-sm file:font-medium file:text-slate-700 hover:file:bg-slate-200">
                    @error('attachments.*')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
                    <a href="{{ route('disputes.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Cancel</a>
                    <button class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Create Dispute</button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
