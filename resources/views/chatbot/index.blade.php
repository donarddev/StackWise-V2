@extends('layouts.app')

@section('title', 'StackWise Assistant | StackWise AI')

@section('content')
    @php
        $conversation = $conversation ?? [];
        $assistantGreeting = $assistantGreeting ?? '';
        $suggestedQuestions = $suggestedQuestions ?? [];
        $topicChips = $topicChips ?? [];
        $assistantCapabilities = $assistantCapabilities ?? [];
        $aiEnabled = $aiEnabled ?? false;
    @endphp

    <x-ui.palette-backdrop />

    <section class="relative z-10 mx-auto max-w-7xl space-y-5 px-4 sm:px-6 lg:px-8">
        <x-chatbot.page-hero
            title="Ask the StackWise Assistant"
            description="Get quick guidance about programming languages, frameworks, SDLC models, and project stack recommendations."
            note="{{ $aiEnabled ? 'This assistant is powered by Ollama via API. If the model is offline, you will see an error message instead of a reply.' : 'AI replies are currently disabled. Configure OLLAMA_API_URL and OLLAMA_MODEL to enable Ollama-powered responses.' }}"
        />

        <div class="grid items-start gap-4 xl:grid-cols-[minmax(0,1fr)_22rem]">
            <div class="ui-card flex min-h-0 flex-col">
                <div class="border-b border-slate-700 pb-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="text-lg font-semibold text-white">Conversation</h2>
                        <x-ui.badge :tone="$aiEnabled ? 'emerald' : 'amber'">{{ $aiEnabled ? 'AI enabled' : 'AI disabled' }}</x-ui.badge>
                    </div>
                    <p class="mt-1 text-sm text-slate-400">{{ $aiEnabled ? 'Ollama-powered StackWise Assistant' : 'Ollama not configured (AI disabled)' }}</p>
                </div>

                <div
                    id="chat-messages"
                    class="ui-inset mt-4 flex max-h-[min(24rem,60vh)] flex-col gap-3 overflow-y-auto overflow-x-hidden pr-3 scroll-smooth"
                    aria-live="polite"
                >
                    <x-chatbot.chat-bubble role="assistant" :content="$assistantGreeting" />

                    @foreach ($conversation as $line)
                        <x-chatbot.chat-bubble :role="$line['role']" :content="$line['content']" />
                    @endforeach

                    <div id="chat-bottom" aria-hidden="true"></div>
                </div>

                <form id="chat-form" method="POST" action="{{ route('chatbot.send') }}" class="mt-4 space-y-4 border-t border-slate-700 pt-4">
                    @csrf

                    <div>
                        <label for="chat-message" class="ui-label mb-2">Your message</label>
                        <textarea
                            id="chat-message"
                            name="message"
                            rows="3"
                            required
                            class="min-h-[5.5rem] ui-input min-w-0"
                            placeholder="Ask about stacks, SDLC, or StackWise AI recommendations…"
                        >{{ old('message') }}</textarea>
                        @error('message')
                            <div class="mt-3">
                                <x-ui.alert type="error" :message="$message" />
                            </div>
                        @enderror
                    </div>

                    <div>
                        <p class="mb-2 text-xs font-medium uppercase tracking-wider text-slate-500">Quick topics</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($topicChips as $chip)
                                <x-chatbot.topic-chip :label="$chip['label']" :question="$chip['question']" />
                            @endforeach
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-end gap-3">
                        <button
                            type="submit"
                            formaction="{{ route('chatbot.clear') }}"
                            formnovalidate
                            class="ui-button ui-button-secondary"
                        >
                            Clear chat
                        </button>
                        <button
                            type="submit"
                            class="ui-button ui-button-primary"
                        >
                            Send message
                        </button>
                    </div>
                </form>
            </div>

            <aside class="grid gap-4">
                <div class="ui-card">
                    <h2 class="text-base font-semibold text-white">Suggested questions</h2>
                    <div class="mt-3 grid gap-2">
                        @foreach ($suggestedQuestions as $question)
                            <x-chatbot.suggested-question-button :question="$question" />
                        @endforeach
                    </div>
                </div>

                <x-chatbot.capability-panel :items="$assistantCapabilities" />
            </aside>
        </div>
    </section>

    <script>
        (function () {
            const form = document.getElementById('chat-form');
            const input = document.getElementById('chat-message');
            const messages = document.getElementById('chat-messages');
            const scrollToBottom = function () {
                if (!messages) {
                    return;
                }

                requestAnimationFrame(function () {
                    messages.scrollTop = messages.scrollHeight;
                });
            };

            document.addEventListener('DOMContentLoaded', function () {
                scrollToBottom();
                setTimeout(scrollToBottom, 50);
            });

            if (!form || !input) {
                return;
            }

            window.stackwiseFillChat = function (q) {
                input.value = q;
                input.focus();
            };
            window.stackwiseSendChat = function (q) {
                input.value = q;
                scrollToBottom();
                if (typeof form.requestSubmit === 'function') {
                    form.requestSubmit();
                } else {
                    form.submit();
                }
            };
        })();
    </script>
@endsection
