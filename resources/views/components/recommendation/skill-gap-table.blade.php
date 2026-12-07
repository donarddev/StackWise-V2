@props(['skills', 'title' => 'Skill Gap Analysis'])

<article class="ui-card sw-float sw-card-interactive">
    <div class="flex items-center gap-3">
        <span class="sw-icon-tile">
            <x-ui.icon name="academic" />
        </span>
        <h2 class="text-lg font-semibold text-white">{{ $title }}</h2>
    </div>
    <div class="ui-table-shell mt-4">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-700 text-left text-sm text-slate-300">
                <thead class="bg-slate-900/80 text-slate-200">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Skill</th>
                        <th class="px-4 py-3 font-semibold">Required Level</th>
                        <th class="px-4 py-3 font-semibold">User Level</th>
                        <th class="px-4 py-3 font-semibold">Gap Level</th>
                        <th class="px-4 py-3 font-semibold">Suggestion</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700 bg-slate-950/40">
                    @forelse ($skills as $skillGap)
                        <tr>
                            <td class="px-4 py-3 text-white">{{ $skillGap['skill'] }}</td>
                            <td class="px-4 py-3">{{ $skillGap['required_level'] }}</td>
                            <td class="px-4 py-3">{{ $skillGap['user_level'] }}</td>
                            <td class="px-4 py-3">{{ $skillGap['gap_level'] }}</td>
                            <td class="px-4 py-3">{{ $skillGap['suggestion'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-400">No skill gap items were generated for this recommendation.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</article>