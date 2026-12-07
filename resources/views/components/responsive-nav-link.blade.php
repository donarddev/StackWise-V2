@props(['active'])

@php
$classes = ($active ?? false)
            ? 'ui-nav-link ui-nav-link-active w-full justify-start'
            : 'ui-nav-link w-full justify-start';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
