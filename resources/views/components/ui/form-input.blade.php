@props([
    'name',
    'value' => '',
    'type' => 'text',
    'placeholder' => null,
    'min' => null,
])

<input
    id="{{ $name }}"
    name="{{ $name }}"
    type="{{ $type }}"
    value="{{ $value }}"
    @if (! is_null($min)) min="{{ $min }}" @endif
    @if ($placeholder) placeholder="{{ $placeholder }}" @endif
    {{ $attributes->merge(['class' => 'ui-input']) }}
>
