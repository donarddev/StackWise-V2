@props([
    'question',
])

<button
    type="button"
    class="ui-button ui-button-secondary h-auto w-full justify-start whitespace-normal py-3 text-left font-medium"
    onclick="window.stackwiseSendChat(@js($question))"
>
    {{ $question }}
</button>
