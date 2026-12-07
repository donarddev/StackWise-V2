@props([
    'tone' => 'emerald',
])

@php
    $toneClasses = [
        'emerald' => 'border-emerald-400/40 bg-emerald-400/10 text-emerald-100',
        'teal' => 'border-teal-300/40 bg-teal-400/10 text-teal-100',
        'slate' => 'border-slate-600 bg-slate-800/80 text-slate-200',
        'amber' => 'border-amber-300/40 bg-amber-400/10 text-amber-100',
    ];

    $badgeClasses = $toneClasses[$tone] ?? $toneClasses['emerald'];
@endphp

<span {{ $attributes->merge(['class' => 'ui-badge '.$badgeClasses]) }}>
    {{ $slot }}
</span>
