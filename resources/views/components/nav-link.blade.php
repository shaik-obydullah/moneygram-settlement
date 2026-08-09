@props(['href', 'active' => false, 'icon' => null])

@php
    $classes = $active
        ? 'flex items-center gap-3 rounded-lg bg-slate-800 px-3 py-2 text-sm font-medium text-white'
        : 'flex items-center gap-3 rounded-lg px-3 py-2 text-sm text-slate-400 hover:bg-slate-800 hover:text-white';
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
    @if ($icon)
        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"/></svg>
    @endif
    <span>{{ $slot }}</span>
</a>
