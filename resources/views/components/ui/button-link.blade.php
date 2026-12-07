@props([
    'href',
    'variant' => 'primary',
])

@php
    $variantClasses = [
        'primary' => 'ui-button ui-button-primary sw-lift',
        'secondary' => 'ui-button ui-button-secondary sw-lift',
        'danger' => 'ui-button ui-button-danger sw-lift',
    ];

    $buttonClasses = $variantClasses[$variant] ?? $variantClasses['primary'];
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => $buttonClasses]) }}>
    {{ $slot }}
</a>
