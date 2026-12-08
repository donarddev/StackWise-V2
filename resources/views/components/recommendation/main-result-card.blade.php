@props(['mainRecommendation', 'explanation', 'title' => 'Main Recommendation'])

@php
    $stack = [
        ['label' => 'Programming language', 'value' => $mainRecommendation['language'] ?? '-'],
        ['label' => 'Framework', 'value' => $mainRecommendation['framework'] ?? '-'],
        ['label' => 'SDLC model', 'value' => $mainRecommendation['sdlc_model'] ?? '-'],
    ];

    $reasons = [
        ['label' => 'Language reason', 'value' => $explanation['language_reason'] ?? '-'],
        ['label' => 'Framework reason', 'value' => $explanation['framework_reason'] ?? '-'],
        ['label' => 'SDLC reason', 'value' => $explanation['sdlc_reason'] ?? '-'],
    ];
@endphp

<article class="ui-card sw-float sw-card-interactive min-w-0">
    <div class="flex flex-col items-start gap-4 sm:flex-row sm:justify-between">
        <div class="flex min-w-0 items-start gap-3">
            <span class="sw-icon-tile">
                <x-ui.icon name="cpu" />
            </span>
            <div class="min-w-0">
                <h2 class="text-lg font-semibold text-white">{{ $title }}</h2>
                <p class="mt-1 text-sm leading-6 text-slate-400">The strongest stack match based on the project details.</p>
            </div>
        </div>

        <x-recommendation.confidence-badge :score="$mainRecommendation['confidence_score'] ?? 0" />
    </div>

    <dl class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($stack as $item)
            <div class="ui-inset min-w-0">
                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">{{ $item['label'] }}</dt>
                <dd class="mt-2 break-words text-lg font-semibold text-white">{{ $item['value'] }}</dd>
            </div>
        @endforeach
        <div class="ui-inset min-w-0 border-emerald-400/30 bg-emerald-400/10">
            <dt class="text-xs font-semibold uppercase tracking-wider text-emerald-200">Confidence score</dt>
            <dd class="mt-2 text-3xl font-bold text-white">{{ $mainRecommendation['confidence_score'] ?? 0 }}%</dd>
        </div>
    </dl>

    <div class="mt-5">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Why this match</p>
        <div class="mt-3 grid gap-3 lg:grid-cols-3">
        @foreach ($reasons as $reason)
            <div class="ui-inset min-w-0 border-emerald-400/30 bg-emerald-400/10 text-sm leading-6 text-emerald-100">
                <p class="font-semibold text-white">{{ $reason['label'] }}</p>
                <p class="mt-2 break-words">{{ filled($reason['value']) ? $reason['value'] : '-' }}</p>
            </div>
        @endforeach
    </div>
    </div>
</article>
