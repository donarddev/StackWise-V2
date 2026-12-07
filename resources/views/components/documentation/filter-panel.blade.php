@props([
    'filters' => ['search' => '', 'category' => 'all'],
])

@php
    $search = $filters['search'] ?? '';
    $category = $filters['category'] ?? 'all';
@endphp

<div class="ui-card sw-float sw-card-interactive">
    <form method="get" action="{{ route('documentation.index') }}" class="space-y-4">
        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-[1.2fr_1fr_auto] lg:items-end">
            <div class="min-w-0">
                <label class="ui-label mb-2" for="documentation-search">Search topics</label>
                <input
                    id="documentation-search"
                    name="search"
                    type="search"
                    value="{{ $search }}"
                    autocomplete="off"
                    placeholder="Try “API”, “mobile”, “Agile”, or “beginner”"
                    class="ui-input min-w-0"
                />
            </div>

            <div class="min-w-0">
                <label class="ui-label mb-2" for="documentation-category">Category</label>
                <select
                    id="documentation-category"
                    name="category"
                    class="ui-input min-w-0"
                >
                    <option value="all" @selected($category === 'all')>All topics</option>
                    <option value="languages" @selected($category === 'languages')>Programming languages</option>
                    <option value="frameworks" @selected($category === 'frameworks')>Frameworks</option>
                    <option value="sdlc_models" @selected($category === 'sdlc_models')>SDLC models</option>
                </select>
            </div>

            <div class="flex flex-col gap-2 sm:flex-row lg:flex-col xl:flex-row">
                <button
                    type="submit"
                    class="ui-button ui-button-primary"
                >
                    Apply filters
                </button>
            </div>
        </div>

        <p class="text-sm text-slate-400">
            Search by topic, use case, difficulty, or project type.
        </p>
    </form>
</div>
