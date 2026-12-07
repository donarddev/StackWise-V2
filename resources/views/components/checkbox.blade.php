@props(['checked' => false, 'disabled' => false])

<input @checked($checked) @disabled($disabled) {{ $attributes->merge(['type' => 'checkbox', 'class' => 'h-5 w-5 rounded border-slate-500 bg-slate-950 text-emerald-400 shadow-sm focus:ring-2 focus:ring-emerald-400/50 focus:ring-offset-0 focus:ring-offset-slate-950']) }}>
