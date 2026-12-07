@props([
    'name',
    'value' => '',
    'placeholder' => null,
    'rows' => 5,
])

<textarea
    id="{{ $name }}"
    name="{{ $name }}"
    rows="{{ $rows }}"
    @if ($placeholder) placeholder="{{ $placeholder }}" @endif
    {{ $attributes->merge(['class' => 'ui-input']) }}
>{{ $value }}</textarea>
