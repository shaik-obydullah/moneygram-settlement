@props(['title' => null])

<div {{ $attributes->merge(['class' => 'rounded-xl border border-slate-200 bg-white shadow-sm']) }}>
    @if ($title || !empty($action))
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            @if ($title)
                <h2 class="text-sm font-semibold text-slate-800">{{ $title }}</h2>
            @endif
            @if (!empty($action))
                <div class="flex items-center gap-2">{{ $action }}</div>
            @endif
        </div>
    @endif
    <div class="px-5 py-4">
        {{ $slot }}
    </div>
</div>
