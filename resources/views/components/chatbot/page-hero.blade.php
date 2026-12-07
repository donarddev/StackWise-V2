@props([
    'badge' => 'Rule-Based Assistant Preview',
    'title',
    'description',
    'note',
])

<header class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
    <div class="max-w-3xl space-y-3">
        <div class="flex flex-wrap items-center gap-3">
            <span class="sw-icon-tile h-8 w-8 rounded-lg">
                <x-ui.icon name="message" />
            </span>
            <x-ui.badge tone="teal">{{ $badge }}</x-ui.badge>
        </div>

        <div class="space-y-2">
            <h1 class="text-3xl font-semibold tracking-tight text-white">
                {{ $title }}
            </h1>
            <p class="text-base leading-7 text-slate-300">
                {{ $description }}
            </p>
        </div>
    </div>

    <p class="ui-inset max-w-md text-sm leading-6 text-slate-300 lg:shrink-0">
        {{ $note }}
    </p>
</header>
