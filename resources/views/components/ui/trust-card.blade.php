@props([
    'title',
    'description',
])

<article {{ $attributes->merge(['class' => 'ui-card ui-card-interactive sw-float sw-card-interactive']) }}>
    <div class="space-y-3">
        <span class="sw-icon-tile">
            <x-ui.icon :title="$title" />
        </span>

        <div class="space-y-2">
            <h3 class="text-base font-semibold text-white">{{ $title }}</h3>
            <p class="text-sm leading-6 text-slate-300">{{ $description }}</p>
        </div>
    </div>
</article>
