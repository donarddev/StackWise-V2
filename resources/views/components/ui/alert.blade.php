@props(['type' => 'success', 'message'])

@php
    $styles = match ($type) {
        'error' => 'border-rose-400/40 bg-rose-400/10 text-rose-100',
        'warning' => 'border-amber-300/40 bg-amber-400/10 text-amber-100',
        'info' => 'border-sky-300/40 bg-sky-400/10 text-sky-100',
        default => 'border-emerald-400/40 bg-emerald-400/10 text-emerald-100',
    };
@endphp

<div {{ $attributes->merge(['class' => 'ui-alert '.$styles]) }} role="status">
    {{ $message }}
</div>
