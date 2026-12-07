@props([
    'step',
    'title',
    'description',
])

<article {{ $attributes->merge(['class' => 'ui-card ui-card-interactive sw-float sw-card-interactive h-full']) }}>

    <div class="flex items-center justify-between gap-3">
        <x-ui.badge tone="teal">Step {{ $step }}</x-ui.badge>
        <span class="sw-icon-tile">
            <x-ui.icon :title="$title" />
        </span>
    </div>

    <div class="mt-5 space-y-3">
        <h3 class="text-lg font-semibold text-white">
            {{ $title }}
        </h3>

        <p class="text-sm leading-7 text-slate-300">
            {{ $description }}
        </p>
    </div>
</article>