@props([
    'name',
    'options' => [],
    'placeholder' => null,
])

@php
    $selected = old($name, []);
    if (is_string($selected)) {
        $selected = array_filter(array_map('trim', explode(',', $selected)));
    }
    if (! is_array($selected)) {
        $selected = [];
    }
@endphp

<select
    id="{{ $name }}"
    name="{{ $name }}[]"
    multiple
    {{ $attributes->merge(['class' => 'ui-input']) }}
>
    @if ($placeholder)
        <option disabled value="">{{ $placeholder }}</option>
    @endif

    @foreach ($options as $option)
        <option value="{{ $option['value'] }}" @selected(in_array($option['value'], $selected, true))>
            {{ $option['label'] }}
        </option>
    @endforeach
</select>