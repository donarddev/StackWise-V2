@props(['label', 'value', 'helper' => null])

<article {{ $attributes->merge(['class' => 'ui-card ui-card-interactive sw-float sw-card-interactive flex h-full flex-col px-4 py-3.5']) }}>
    <div class="flex min-h-8 items-center gap-2.5">
        <span class="sw-icon-tile h-8 w-8 shrink-0 rounded-lg">
            <x-ui.icon :title="$label" />
        </span>
        <p class="text-[11px] font-semibold uppercase leading-4 tracking-wide text-slate-400">{{ $label }}</p>
    </div>
    <p class="mt-3 text-2xl font-semibold leading-none tracking-tight text-white">{{ $value }}</p>
    @if ($helper)
        <p class="mt-2 min-h-8 text-xs leading-4 text-slate-500">{{ $helper }}</p>
    @endif
</article>
