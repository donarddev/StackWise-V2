@props(['disabled' => false, 'variant' => null])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'ui-input']) }}>
