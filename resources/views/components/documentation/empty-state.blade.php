<div class="ui-card sw-float sw-card-interactive text-center sm:p-10">
    <span class="sw-icon-tile mx-auto">
        <x-ui.icon name="search" />
    </span>
    <h2 class="mt-4 text-xl font-semibold text-white">No documentation topics found</h2>
    <p class="mx-auto mt-3 max-w-md text-sm leading-6 text-slate-400">
        Try another keyword or reset the category filter.
    </p>
    <div class="mt-6">
        <x-ui.button-link :href="route('documentation.index')" variant="secondary">
            Clear filters
        </x-ui.button-link>
    </div>
</div>
