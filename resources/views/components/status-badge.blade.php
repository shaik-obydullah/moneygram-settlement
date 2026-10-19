@props(['status'])

@php
    $map = [
        'received' => 'bg-slate-100 text-slate-700 ring-slate-200',
        'validated' => 'bg-blue-50 text-blue-700 ring-blue-200',
        'settled' => 'bg-amber-50 text-amber-700 ring-amber-200',
        'paid' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'draft' => 'bg-slate-100 text-slate-700 ring-slate-200',
        'pending' => 'bg-blue-50 text-blue-700 ring-blue-200',
        'approved' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'rejected' => 'bg-red-50 text-red-700 ring-red-200',
        'open' => 'bg-rose-50 text-rose-700 ring-rose-200',
        'in_review' => 'bg-amber-50 text-amber-700 ring-amber-200',
        'resolved' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'active' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'inactive' => 'bg-slate-100 text-slate-700 ring-slate-200',
        'matched' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'discrepancy' => 'bg-red-50 text-red-700 ring-red-200',
        'bronze' => 'bg-amber-50 text-amber-700 ring-amber-200',
        'silver' => 'bg-slate-100 text-slate-700 ring-slate-300',
        'gold' => 'bg-yellow-50 text-yellow-700 ring-yellow-200',
        'send' => 'bg-indigo-50 text-indigo-700 ring-indigo-200',
        'receive' => 'bg-teal-50 text-teal-700 ring-teal-200',
    ];
    $classes = $map[$status] ?? 'bg-slate-100 text-slate-700 ring-slate-200';
@endphp

<span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 {{ $classes }}">
    {{ ucwords(str_replace('_', ' ', $status)) }}
</span>
