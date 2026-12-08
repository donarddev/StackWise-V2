@props(['summary', 'title' => 'Project Summary'])

@php
    $format = function (mixed $value): string {
        if (is_array($value)) {
            return collect($value)
                ->filter(fn (mixed $item): bool => filled($item))
                ->map(fn (mixed $item): string => str_replace('_', ' ', trim((string) $item)))
                ->implode(', ');
        }

        if (! filled($value)) {
            return '';
        }

        return str_replace('_', ' ', trim((string) $value));
    };

    $profile = [
        'project_name' => 'Project name',
        'project_type' => 'Project type',
        'preferred_platform' => 'Platform',
        'team_size' => 'Team size',
        'complexity' => 'Complexity',
        'development_experience' => 'Experience',
        'timeline' => 'Timeline',
    ];

    $constraints = [
        'scalability_needs' => 'Scalability',
        'security_requirements' => 'Security',
        'performance_requirements' => 'Performance',
        'budget_constraints' => 'Budget',
        'maintenance_expectations' => 'Maintenance',
        'deployment_preference' => 'Deployment',
    ];

    $features = collect($summary['selected_features'] ?? [])
        ->filter(fn (mixed $feature): bool => filled($feature))
        ->map(fn (mixed $feature): string => ucfirst($format($feature)))
        ->values();

    $goal = $format($summary['project_goal'] ?? null);
    $goalIntro = $goal;
    $goalItems = [];

    if (preg_match('/\d+[\.\)]\s+/', $goal) === 1) {
        $parts = preg_split('/\s*(?=\d+[\.\)]\s+)/', $goal, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $intro = [];
        $items = [];

        foreach ($parts as $part) {
            $part = trim($part);

            if (preg_match('/^\d+[\.\)]\s+(.+)$/s', $part, $matches) === 1) {
                $items[] = trim($matches[1]);
            } elseif ($part !== '') {
                $intro[] = $part;
            }
        }

        if (count($items) >= 2) {
            $goalIntro = trim(implode(' ', $intro));
            $goalItems = $items;
        }
    }

    $usedKeys = array_merge(array_keys($profile), array_keys($constraints), ['project_goal', 'selected_features']);
    $extras = collect($summary)
        ->except($usedKeys)
        ->filter(fn (mixed $value): bool => $format($value) !== '');
@endphp

<article class="ui-card sw-float sw-card-interactive min-w-0">
    <div class="flex items-start gap-3">
        <span class="sw-icon-tile">
            <x-ui.icon name="clipboard" />
        </span>
        <div class="min-w-0">
            <h2 class="text-lg font-semibold text-white">{{ $title }}</h2>
            <p class="mt-1 text-sm leading-6 text-slate-400">Core project information saved with the recommendation.</p>
        </div>
    </div>

    @if ($goal !== '')
        <div class="ui-inset mt-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Project goal</p>
            @if ($goalItems !== [])
                @if ($goalIntro !== '')
                    <p class="mt-2 text-sm leading-6 text-white">{{ $goalIntro }}</p>
                @endif
                <ol class="mt-3 list-decimal space-y-2 pl-5 text-sm leading-6 text-slate-100">
                    @foreach ($goalItems as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ol>
            @else
                <p class="mt-2 text-sm leading-6 text-white">{{ $goal }}</p>
            @endif
        </div>
    @endif

    @if ($features->isNotEmpty())
        <div class="mt-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Selected features</p>
            <ul class="mt-3 flex flex-wrap gap-2">
                @foreach ($features as $feature)
                    <li class="rounded-full border border-slate-700 bg-slate-950/70 px-3 py-1 text-sm text-slate-100">{{ $feature }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mt-5 grid gap-5 lg:grid-cols-2">
        @if (collect($profile)->contains(fn (string $label, string $key): bool => $format($summary[$key] ?? null) !== ''))
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Project profile</p>
                <dl class="mt-3 divide-y divide-slate-800 overflow-hidden rounded-xl border border-slate-700">
                    @foreach ($profile as $key => $label)
                        @continue($format($summary[$key] ?? null) === '')
                        <div class="flex items-start justify-between gap-4 bg-slate-950/40 px-4 py-3">
                            <dt class="text-sm text-slate-400">{{ $label }}</dt>
                            <dd class="max-w-[60%] break-words text-right text-sm font-medium text-white">{{ ucfirst($format($summary[$key])) }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        @endif

        @if (collect($constraints)->contains(fn (string $label, string $key): bool => $format($summary[$key] ?? null) !== ''))
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Constraints</p>
                <dl class="mt-3 divide-y divide-slate-800 overflow-hidden rounded-xl border border-slate-700">
                    @foreach ($constraints as $key => $label)
                        @continue($format($summary[$key] ?? null) === '')
                        <div class="flex items-start justify-between gap-4 bg-slate-950/40 px-4 py-3">
                            <dt class="text-sm text-slate-400">{{ $label }}</dt>
                            <dd class="max-w-[60%] break-words text-right text-sm font-medium text-white">{{ ucfirst($format($summary[$key])) }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        @endif
    </div>

    @if ($extras->isNotEmpty())
        <dl class="mt-5 grid gap-3 sm:grid-cols-2">
            @foreach ($extras as $key => $value)
                <div class="ui-inset min-w-0">
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">{{ str_replace('_', ' ', ucwords((string) $key, '_')) }}</dt>
                    <dd class="mt-2 break-words text-sm font-medium text-white">{{ ucfirst($format($value)) }}</dd>
                </div>
            @endforeach
        </dl>
    @endif
</article>
