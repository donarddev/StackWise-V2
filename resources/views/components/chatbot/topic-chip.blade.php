@props([
    'label',
    'question',
])

<button
    type="button"
    class="ui-button ui-button-secondary px-4 text-xs"
    onclick="window.stackwiseFillChat(@js($question))"
>
    {{ $label }}
</button>
