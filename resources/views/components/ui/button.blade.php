@props([
    'variant' => 'primary',
    'type' => 'submit',
])

@php
    $variantClasses = [
        'primary' => 'ui-button ui-button-primary sw-lift',
        'secondary' => 'ui-button ui-button-secondary sw-lift',
        'danger' => 'ui-button ui-button-danger sw-lift',
    ];

    $buttonClasses = $variantClasses[$variant] ?? $variantClasses['primary'];
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => $buttonClasses]) }}>
    {{ $slot }}
</button>
