@props([
    'hasActiveFilters' => false,
])

<div class="ui-card sw-float sw-card-interactive px-6 py-14 text-center">
    <span class="sw-icon-tile mx-auto">
        <x-ui.icon name="inbox" />
    </span>
    <h2 class="mt-4 text-xl font-semibold text-white">No recommendation records found</h2>
    <p class="mx-auto mt-3 max-w-md text-sm leading-6 text-slate-400">
        Generate a new recommendation or adjust your filters to view saved project decisions.
    </p>
    <div class="mt-8 flex flex-wrap justify-center gap-3">
        <x-ui.button-link :href="route('recommendation.index')" variant="primary">
            Generate recommendation
        </x-ui.button-link>
        @if ($hasActiveFilters)
            <x-ui.button-link :href="route('recommendation.history')" variant="secondary">
                Clear filters
            </x-ui.button-link>
        @endif
    </div>
</div>
