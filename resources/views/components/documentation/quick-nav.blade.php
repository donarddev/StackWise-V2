@props([
    'filters' => ['search' => '', 'category' => 'all'],
])

@php
    $search = $filters['search'] ?? '';
    $active = $filters['category'] ?? 'all';

    $linkParams = [];
    if ($search !== '') {
        $linkParams['search'] = $search;
    }

    $tabs = [
        ['key' => 'all', 'label' => 'All topics'],
        ['key' => 'languages', 'label' => 'Languages'],
        ['key' => 'frameworks', 'label' => 'Frameworks'],
        ['key' => 'sdlc_models', 'label' => 'SDLC models'],
    ];
@endphp

<div class="flex flex-wrap gap-2">
    @foreach ($tabs as $tab)
        @php
            $params = $linkParams;
            $hash = '';

            if ($tab['key'] === 'all') {
                // preserve search only
            } elseif ($active === 'all') {
                $hash = match ($tab['key']) {
                    'languages' => '#doc-languages',
                    'frameworks' => '#doc-frameworks',
                    'sdlc_models' => '#doc-sdlc',
                    default => '',
                };
            } else {
                $params['category'] = $tab['key'];
            }

            $isActive = $active === $tab['key'];
        @endphp
        <a
            href="{{ route('documentation.index', $params) }}{{ $hash }}"
            class="ui-nav-link {{ $isActive ? 'ui-nav-link-active' : '' }}"
        >
            {{ $tab['label'] }}
        </a>
    @endforeach
</div>
