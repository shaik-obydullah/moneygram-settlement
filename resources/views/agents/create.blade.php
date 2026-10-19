@extends('layouts.app')

@section('title', 'New Agent')

@section('content')
    <div class="mx-auto max-w-xl">
        <x-card title="Create Agent">
            <x-slot:action><a href="{{ route('agents.index') }}" class="text-xs font-medium text-slate-500 hover:text-slate-700">&larr; Back</a></x-slot:action>
            <form method="POST" action="{{ route('agents.store') }}" class="space-y-4">
                @csrf
                <x-form.input label="Name" name="name" required />
                <x-form.input label="Code" name="code" required placeholder="e.g. MG-DHK-001" />
                <x-form.input label="Tier" name="tier" :options="['bronze' => 'Bronze (1%)', 'silver' => 'Silver (1.5%)', 'gold' => 'Gold (2%)']" required />
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <x-form.input label="Phone" name="phone" />
                    <x-form.input label="Email" name="email" type="email" />
                </div>
                <x-form.input label="Address" name="address" />
                <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
                    <a href="{{ route('agents.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Cancel</a>
                    <button class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Create Agent</button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
