@props([
    'badge' => 'Learning Hub',
    'title',
    'description',
    'ctaLabel' => 'Start Recommendation',
    'ctaHref',
])

<div class="ui-card sw-float sw-card-interactive sm:p-10">
    <div class="flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
        <div class="max-w-3xl space-y-5">
            <div class="flex items-center gap-3">
                <span class="sw-icon-tile">
                    <x-ui.icon name="book" />
                </span>
                <x-ui.badge tone="teal">{{ $badge }}</x-ui.badge>
            </div>

            <div class="space-y-3">
                <h1 class="text-3xl font-semibold tracking-tight text-white sm:text-4xl">
                    {{ $title }}
                </h1>
                <p class="text-base leading-7 text-slate-300 sm:text-lg">
                    {{ $description }}
                </p>
            </div>
        </div>

        <div class="shrink-0">
            <x-ui.button-link :href="$ctaHref" variant="primary">
                {{ $ctaLabel }}
            </x-ui.button-link>
        </div>
    </div>
</div>
