@props([
    'items' => [],
])

<section class="ui-card">
    <h2 class="text-base font-semibold text-white">What this assistant can help with</h2>
    <ul class="mt-3 divide-y divide-slate-800">
        @foreach ($items as $item)
            <li class="group flex items-center gap-3 py-2.5 text-sm text-slate-300">
                <span class="sw-icon-tile h-8 w-8 rounded-lg">
                    <x-ui.icon :title="$item" />
                </span>
                <span class="leading-snug">{{ $item }}</span>
            </li>
        @endforeach
    </ul>
</section>
