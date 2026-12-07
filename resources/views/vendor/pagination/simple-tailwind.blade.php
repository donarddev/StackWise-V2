@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex items-center justify-between gap-3">
        @if ($paginator->onFirstPage())
            <span class="ui-button ui-button-secondary" aria-disabled="true">
                {!! __('pagination.previous') !!}
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="ui-button ui-button-secondary">
                {!! __('pagination.previous') !!}
            </a>
        @endif

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="ui-button ui-button-secondary">
                {!! __('pagination.next') !!}
            </a>
        @else
            <span class="ui-button ui-button-secondary" aria-disabled="true">
                {!! __('pagination.next') !!}
            </span>
        @endif
    </nav>
@endif
