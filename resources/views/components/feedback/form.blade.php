@props(['recommendationId' => null, 'successMessage' => null, 'action' => null])

<article class="ui-card sw-float sw-card-interactive">
    <div class="flex items-center justify-between gap-4">
        <div class="flex items-start gap-3">
            <span class="sw-icon-tile">
                <x-ui.icon name="star" />
            </span>
            <div>
            <h2 class="text-lg font-semibold text-white">Feedback</h2>
            <p class="mt-1 text-sm text-slate-400">Share how helpful this recommendation was.</p>
            </div>
        </div>
        <span class="rounded-full border border-slate-700 bg-slate-900/70 px-3 py-1 text-xs text-slate-300">Optional comment</span>
    </div>

    @if ($successMessage)
        <div class="mt-4">
            <x-ui.alert type="success" :message="$successMessage" />
        </div>
    @endif

    <form method="POST" action="{{ $action ?? route('feedback.store') }}" class="mt-5 space-y-4">
        @csrf

        @if ($recommendationId)
            <input type="hidden" name="recommendation_id" value="{{ $recommendationId }}">
        @else
            <input type="hidden" name="recommendation_id" value="">
        @endif

        <div>
            <label for="rating" class="ui-label mb-2">Rating</label>
            <select id="rating" name="rating" class="ui-input">
                <option value="">Select a rating</option>
                @for ($rating = 1; $rating <= 5; $rating++)
                    <option value="{{ $rating }}" @selected((string) old('rating') === (string) $rating)>
                        {{ $rating }}
                    </option>
                @endfor
            </select>
            @error('rating')<p class="mt-2 text-sm text-rose-300">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="comment" class="ui-label mb-2">Comment</label>
            <textarea id="comment" name="comment" rows="4" class="ui-input" placeholder="Share a short comment about the recommendation.">{{ old('comment') }}</textarea>
            @error('comment')<p class="mt-2 text-sm text-rose-300">{{ $message }}</p>@enderror
        </div>

        <div class="flex flex-wrap gap-3">
            <button type="submit" class="ui-button ui-button-primary">
                Submit Feedback
            </button>
        </div>
    </form>
</article>
