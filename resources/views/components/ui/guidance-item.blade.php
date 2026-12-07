@props([
    'title',
    'description',
])

<div {{ $attributes->merge(['class' => 'ui-card ui-card-interactive sw-float sw-card-interactive']) }}>
    <div class="flex items-start gap-3">
        <span class="sw-icon-tile">
            <x-ui.icon :title="$title" />
        </span>
        <div class="space-y-1">
            <h3 class="text-sm font-semibold text-white">{{ $title }}</h3>
            <p class="text-sm leading-6 text-slate-300">{{ $description }}</p>
        </div>
    </div>
</div>
