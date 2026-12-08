<x-app-layout>
    <x-ui.palette-backdrop />

    <div class="relative z-10">
        <section class="mx-auto max-w-7xl px-4 pb-16 pt-8 sm:px-6 lg:px-8 lg:pb-24 lg:pt-12">
            <div class="grid items-start gap-10 lg:grid-cols-[1.05fr_0.95fr] lg:gap-12">
                <div class="space-y-8">
                    <span class="inline-flex items-center rounded-full border border-teal-400/20 bg-teal-400/10 px-3 py-1 text-xs font-medium tracking-wide text-teal-200">
                        {{ $hero['badge'] }}
                    </span>

                    <div class="space-y-5">
                        <h1 class="text-4xl font-semibold tracking-tight text-white sm:text-5xl lg:text-[2.85rem] lg:leading-[1.15]">
                            {{ $hero['headline'] }}
                        </h1>

                        <p class="text-base leading-7 text-slate-300 sm:text-lg">
                            {{ $hero['description'] }}
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('recommendation.index') }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-emerald-400 px-5 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-emerald-950/25 transition hover:bg-emerald-300">
                            <x-ui.icon name="sparkles" class="h-4 w-4" />
                            Start Recommendation
                        </a>

                        <a href="{{ route('documentation.index') }}" class="inline-flex items-center justify-center rounded-full border border-white/10 bg-white/5 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-slate-950/20 transition hover:border-emerald-400/30 hover:bg-white/10">
                            Explore Documentation
                        </a>
                    </div>

                    <p class="text-sm text-slate-400">
                        {{ $hero['supportingText'] }}
                    </p>

                    <div class="flex flex-wrap gap-2">
                        @foreach ($hero['highlights'] as $highlight)
                            <span class="inline-flex items-center rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs font-medium text-slate-200">
                                {{ $highlight }}
                            </span>
                        @endforeach
                    </div>
                </div>

                <div class="rounded-[2rem] border border-white/10 bg-slate-900/70 p-6 shadow-2xl shadow-slate-950/40 ring-1 ring-inset ring-white/5 backdrop-blur-xl sm:p-8">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.22em] text-emerald-300">
                                <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg border border-emerald-400/25 bg-emerald-400/10 text-emerald-300">
                                    <x-ui.icon name="cpu" class="h-3.5 w-3.5" />
                                </span>
                                Intelligence Overview
                            </p>
                            <h2 class="mt-3 text-2xl font-semibold text-white">
                                {{ $decisionPanel['title'] }}
                            </h2>
                        </div>

                        <span class="inline-flex shrink-0 items-center rounded-full border border-emerald-400/30 bg-emerald-400/10 px-3 py-1 text-xs font-medium text-emerald-100">
                            Live rules
                        </span>
                    </div>

                    <p class="mt-4 max-w-xl text-sm leading-7 text-slate-300">
                        {{ $decisionPanel['description'] }}
                    </p>

                    <div class="mt-6 grid gap-4 sm:grid-cols-2">
                        @foreach ($decisionPanel['items'] as $item)
                            <article class="rounded-2xl border border-white/10 bg-slate-950/45 p-4 ring-1 ring-inset ring-white/5">
                                <div class="flex items-start justify-between gap-3">
                                    <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-emerald-400/25 bg-emerald-400/10 text-emerald-300">
                                        <x-ui.icon :title="$item['title']" class="h-5 w-5" />
                                    </span>

                                    <span @class([
                                        'inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium',
                                        'border-emerald-400/30 bg-emerald-400/10 text-emerald-100' => $item['badgeTone'] === 'emerald',
                                        'border-teal-300/30 bg-teal-400/10 text-teal-100' => $item['badgeTone'] === 'teal',
                                        'border-slate-500/50 bg-slate-800/70 text-slate-300' => $item['badgeTone'] === 'slate',
                                        'border-amber-300/30 bg-amber-400/10 text-amber-100' => $item['badgeTone'] === 'amber',
                                    ])>{{ $item['badge'] }}</span>
                                </div>

                                <h3 class="mt-4 text-base font-semibold text-white">{{ $item['title'] }}</h3>
                                <p class="mt-2 text-sm leading-6 text-slate-400">{{ $item['description'] }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
            <x-ui.section-heading
                :eyebrow="$process['eyebrow']"
                :title="$process['title']"
                :description="$process['description']"
            />

            <div class="mt-10 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                @foreach ($process['steps'] as $step)
                    <x-ui.process-step
                        :step="$step['step']"
                        :title="$step['title']"
                        :description="$step['description']"
                    />
                @endforeach
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
            <x-ui.section-heading
                :eyebrow="$modules['eyebrow']"
                :title="$modules['title']"
                :description="$modules['description']"
            />

            <div class="mt-10 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($modules['items'] as $module)
                    <x-ui.feature-card
                        :title="$module['title']"
                        :description="$module['description']"
                        :badge="$module['badge']"
                        :badge-tone="$module['badgeTone']"
                    />
                @endforeach
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
            <x-ui.section-heading
                :eyebrow="$benefits['eyebrow']"
                :title="$benefits['title']"
                :description="$benefits['description']"
            />

            <div class="mt-10 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($benefits['items'] as $benefit)
                    <x-ui.feature-card
                        :title="$benefit['title']"
                        :description="$benefit['description']"
                        :badge="$benefit['badge']"
                        :badge-tone="$benefit['badgeTone']"
                    />
                @endforeach
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-4 py-12 pb-20 sm:px-6 lg:px-8 lg:py-16 lg:pb-24">
            <div class="rounded-[2rem] border border-white/10 bg-gradient-to-br from-slate-900/80 to-slate-900/50 p-6 shadow-2xl shadow-slate-950/35 ring-1 ring-inset ring-white/5 sm:p-8 lg:p-10">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                    <div class="max-w-2xl space-y-4">
                        <x-ui.badge tone="teal">Final step</x-ui.badge>
                        <h2 class="text-3xl font-semibold tracking-tight text-white sm:text-4xl">
                            {{ $cta['title'] }}
                        </h2>
                        <p class="text-base leading-7 text-slate-300 sm:text-lg">
                            {{ $cta['description'] }}
                        </p>
                    </div>

                    <a href="{{ route('recommendation.index') }}" class="inline-flex w-full items-center justify-center rounded-full bg-emerald-400 px-5 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-emerald-950/20 transition hover:bg-emerald-300 lg:w-auto">
                        {{ $cta['button'] }}
                    </a>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>