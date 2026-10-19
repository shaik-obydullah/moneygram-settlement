@extends('layouts.app')

@section('title', 'Create Settlement Batch')

@section('content')
    <div class="mx-auto max-w-xl">
        <x-card title="Create Settlement Batch">
            <x-slot:action><a href="{{ route('settlements.index') }}" class="text-xs font-medium text-slate-500 hover:text-slate-700">&larr; Back</a></x-slot:action>
            <p class="mb-4 text-sm text-slate-500">
                Creates a settlement batch for all unsettled transactions on the given date. The expected amount is computed automatically as the sum of transaction amounts.
            </p>
            <form method="POST" action="{{ route('settlements.store') }}" class="space-y-4">
                @csrf
                <x-form.input label="Batch Date" name="batch_date" type="date" value="{{ old('batch_date', now()->toDateString()) }}" required />
                <x-form.input label="Actual Amount from MoneyGram (optional)" name="actual_amount" type="number" step="0.01" min="0" placeholder="Leave blank to use expected amount" />
                <x-form.input label="Notes" name="notes" placeholder="Optional notes" />
                <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
                    <a href="{{ route('settlements.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Cancel</a>
                    <button class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Create Batch</button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
