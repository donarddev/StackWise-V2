@props([
    'name',
    'placeholder' => null,
    'options' => [],
])

<select
    id="{{ $name }}"
    name="{{ $name }}"
    {{ $attributes->merge(['class' => 'ui-input']) }}
>
    @if ($placeholder)
        <option value="">{{ $placeholder }}</option>
    @endif

    @foreach ($options as $option)
        <option value="{{ $option['value'] }}" @selected(old($name) === $option['value'])>
            {{ $option['label'] }}
        </option>
    @endforeach
</select>
