@extends('layouts.app')

@section('title', 'Recommendation Details | StackWise AI')

@section('content')
    @php
        $report = $recommendationReport;
        $summary = $report['project_summary'];
        $mainRecommendation = $report['main_recommendation'];
        $explanation = $report['explanation'];
        $sections = [
            ['href' => '#overview', 'label' => 'Project brief'],
            ['href' => '#decision', 'label' => 'Decision'],
            ['href' => '#alternatives', 'label' => 'Alternatives'],
            ['href' => '#tradeoffs', 'label' => 'Trade-offs'],
            ['href' => '#skills', 'label' => 'Skills'],
            ['href' => '#roadmap', 'label' => 'Roadmap'],
            ['href' => '#research-support', 'label' => 'Research'],
            ['href' => '#feedback', 'label' => 'Feedback'],
        ];
    @endphp

    <x-ui.palette-backdrop />

    <section
        class="relative z-10 mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8"
        x-data="{
            current: window.location.hash || '#decision',
            show(id) {
                this.current = id;

                if (window.location.hash !== id) {
                    history.replaceState(null, '', id);
                }

                this.$nextTick(() => {
                    const panel = document.getElementById('record-panel');

                    if (panel) {
                        panel.scrollTop = 0;
                    }
                });
            },
        }"
        @hashchange.window="current = window.location.hash || '#decision'"
    >
        <div class="ui-card">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">
                <div class="min-w-0 space-y-3">
                    <p class="text-sm font-medium text-slate-400">Recommendation Details</p>
                    <div class="flex flex-wrap items-center gap-3">
                        <h1 class="break-words text-3xl font-bold tracking-tight text-white sm:text-4xl">{{ $summary['project_name'] ?: 'Untitled project' }}</h1>
                        <x-recommendation.confidence-badge :score="$mainRecommendation['confidence_score']" />
                    </div>
                    <ul class="flex flex-wrap gap-2">
                        @foreach ([$mainRecommendation['language'], $mainRecommendation['framework'], $mainRecommendation['sdlc_model']] as $choice)
                            <li class="rounded-full border border-emerald-400/30 bg-emerald-400/10 px-3 py-1 text-sm font-medium text-emerald-100">{{ $choice ?: '—' }}</li>
                        @endforeach
                    </ul>
                    <p class="max-w-3xl text-sm leading-6 text-slate-400">
                        A full breakdown of the saved recommendation record for presentation, review, and class discussion.
                    </p>
                </div>

                <dl class="flex flex-wrap gap-x-8 gap-y-3 text-sm lg:justify-end">
                    <div>
                        <dt class="text-xs uppercase tracking-wider text-slate-400">Record ID</dt>
                        <dd class="mt-1 text-base font-semibold text-white">#{{ $recommendation->id }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-wider text-slate-400">Generated</dt>
                        <dd class="mt-1 text-base font-semibold text-white">{{ $recommendation->created_at?->format('M d, Y') ?? '—' }}</dd>
                    </div>
                </dl>
            </div>

            <div class="mt-5 flex flex-col gap-3 border-t border-slate-800 pt-5 sm:flex-row sm:flex-wrap">
                <x-ui.button-link href="#decision" variant="primary" class="w-full justify-center sm:w-auto" @click.prevent="show('#decision')">
                    Review decision
                </x-ui.button-link>
                <x-ui.button-link href="#feedback" variant="secondary" class="w-full justify-center sm:w-auto" @click.prevent="show('#feedback')">
                    Submit feedback
                </x-ui.button-link>
                <x-ui.button-link :href="route('recommendation.history')" variant="secondary" class="w-full justify-center sm:w-auto">
                    View history
                </x-ui.button-link>
            </div>
        </div>

        @if (session('success'))
            <x-ui.alert type="success" :message="session('success')" />
        @endif

        @if (session('warning'))
            <x-ui.alert type="warning" :message="session('warning')" />
        @endif

        <nav
            aria-label="On this record"
            class="sticky top-4 z-20 flex gap-2 overflow-x-auto rounded-2xl border border-slate-700/90 bg-slate-950/95 p-2 shadow-lg shadow-slate-950/40 backdrop-blur"
        >
            @foreach ($sections as $section)
                <a
                    href="{{ $section['href'] }}"
                    role="tab"
                    :aria-selected="current === '{{ $section['href'] }}'"
                    @click.prevent="show('{{ $section['href'] }}')"
                    :class="current === '{{ $section['href'] }}' ? 'bg-emerald-400 text-slate-950' : 'text-slate-300 hover:bg-slate-800 hover:text-white'"
                    class="inline-flex shrink-0 items-center rounded-xl px-3 py-2 text-sm font-medium"
                >
                    {{ $section['label'] }}
                </a>
            @endforeach
        </nav>

        <div id="record-panel" class="max-h-[calc(100vh-12rem)] min-h-64 min-w-0 overflow-y-auto overscroll-contain scroll-mt-28 pr-1">
            <div id="overview" x-show="current === '#overview'" x-cloak class="space-y-3">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-emerald-200">Project inputs</p>
                <x-recommendation.summary-card :summary="$summary" />
            </div>

            <div id="decision" x-show="current === '#decision'" x-cloak class="space-y-3">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-emerald-200">The recommendation</p>
                <x-recommendation.main-result-card :main-recommendation="$mainRecommendation" :explanation="$explanation" title="Saved Recommendation" />
            </div>

            <div id="alternatives" x-show="current === '#alternatives'" x-cloak class="space-y-3">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-emerald-200">Compare options</p>
                <x-recommendation.alternative-stacks-table :alternative-stacks="$report['alternative_stacks']" />
            </div>

            <div id="tradeoffs" x-show="current === '#tradeoffs'" x-cloak class="grid gap-6 lg:grid-cols-2">
                <div class="min-w-0">
                    <x-recommendation.why-not-card :items="$report['why_not_this']" />
                </div>
                <div class="min-w-0">
                    <x-recommendation.risk-analysis-card :risks="$report['risk_analysis']" />
                </div>
            </div>

            <div id="skills" x-show="current === '#skills'" x-cloak>
                <x-recommendation.skill-gap-table :skills="$report['skill_gap_analysis']" />
            </div>

            <div id="roadmap" x-show="current === '#roadmap'" x-cloak class="space-y-3">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-emerald-200">Plan the build</p>
                <x-recommendation.roadmap-section :roadmap="$report['project_roadmap']" />
            </div>

            <div x-show="current === '#research-support'" x-cloak class="space-y-3">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-emerald-200">Research and feedback</p>
                <x-research-support.section
                    :recommendation="$recommendation"
                    :research-support-view-data="$researchSupportViewData"
                />
            </div>

            <div id="feedback" x-show="current === '#feedback'" x-cloak class="space-y-8">
                <x-recommendation.feedback-section :feedbacks="$report['feedback']" />

                <x-feedback.form :recommendation-id="$recommendation->id" :success-message="session('feedback_success')" />
            </div>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap">
            <x-ui.button-link :href="route('recommendation.index')" variant="secondary" class="w-full justify-center sm:w-auto">
                Generate another
            </x-ui.button-link>
            <x-ui.button-link :href="route('dashboard')" variant="secondary" class="w-full justify-center sm:w-auto">
                View dashboard
            </x-ui.button-link>
            <x-ui.button-link :href="route('recommendation.history')" variant="secondary" class="w-full justify-center sm:w-auto">
                View history
            </x-ui.button-link>
        </div>
    </section>
@endsection
