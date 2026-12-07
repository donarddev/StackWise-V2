@props(['status', 'variant' => null])

@if ($status)
    <div {{ $attributes->merge(['class' => 'ui-alert border-emerald-400/40 bg-emerald-400/10 text-emerald-100']) }} role="status">
        {{ $status }}
    </div>
@endif
