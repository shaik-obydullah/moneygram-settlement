@props(['label' => null, 'type' => 'text', 'name', 'value' => null, 'required' => false, 'placeholder' => null, 'options' => null, 'step' => null, 'min' => null, 'max' => null])

<div>
    @if ($label)
        <label for="{{ $name }}" class="mb-1 block text-sm font-medium text-slate-700">{{ $label }} @if($required)<span class="text-red-500">*</span>@endif</label>
    @endif

    @if ($options)
        <select name="{{ $name }}" id="{{ $name }}" {{ $required ? 'required' : '' }}
                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
            <option value="">-- Select --</option>
            @foreach ($options as $value => $optionLabel)
                <option value="{{ $value }}" @selected((string) old($name, $value ?? '') === (string) $value)>{{ $optionLabel }}</option>
            @endforeach
        </select>
    @else
        <input type="{{ $type }}" name="{{ $name }}" id="{{ $name }}" value="{{ old($name, $value) }}"
               {{ $required ? 'required' : '' }} placeholder="{{ $placeholder }}"
               {{ $step ? 'step='.$step : '' }} {{ $min !== null ? 'min='.$min : '' }} {{ $max !== null ? 'max='.$max : '' }}
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
    @endif

    @error($name)
        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
    @enderror
</div>
