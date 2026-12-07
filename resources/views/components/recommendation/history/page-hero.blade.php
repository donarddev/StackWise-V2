@props([
    'title',
    'description',
])

<div class="ui-card sw-float sw-card-interactive sm:p-10">
    <div class="max-w-4xl space-y-5">
        <div class="flex items-center gap-3">
            <span class="sw-icon-tile">
                <x-ui.icon name="clock" />
            </span>
            <x-ui.badge tone="teal">Decision Archive</x-ui.badge>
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
</div>
