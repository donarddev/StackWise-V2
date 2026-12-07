@props(['items', 'title' => 'Why Not This?'])

<article class="ui-card sw-float sw-card-interactive">
    <div class="flex items-center gap-3">
        <span class="sw-icon-tile">
            <x-ui.icon name="ban" />
        </span>
        <h2 class="text-lg font-semibold text-white">{{ $title }}</h2>
    </div>
    <ul class="mt-4 space-y-3 text-sm text-slate-300">
        @forelse ($items as $item)
            <li class="ui-inset">{{ $item }}</li>
        @empty
            <li class="ui-inset text-slate-400">No exclusion notes were generated for this recommendation.</li>
        @endforelse
    </ul>
</article>