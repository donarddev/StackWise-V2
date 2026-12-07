@props([
    'title',
    'description',
    'badge' => null,
    'badgeTone' => 'emerald',
    'compact' => false,
])

<article {{ $attributes->merge(['class' => 'ui-card ui-card-interactive sw-float sw-card-interactive h-full']) }}>

    <div class="flex items-start justify-between gap-3">
        <span class="sw-icon-tile">
            <x-ui.icon :title="$title" />
        </span>

        @if ($badge)
            <x-ui.badge :tone="$badgeTone">{{ $badge }}</x-ui.badge>
        @endif
    </div>

    <div class="mt-5 space-y-3">
        <h3 class="{{ $compact ? 'text-base' : 'text-lg' }} font-semibold text-white">
            {{ $title }}
        </h3>

        <p class="{{ $compact ? 'text-sm leading-6' : 'text-sm leading-7' }} text-slate-300">
            {{ $description }}
        </p>
    </div>
</article>