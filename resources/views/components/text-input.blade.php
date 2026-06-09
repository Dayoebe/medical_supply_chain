@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'min-h-11 rounded-md border-zinc-300 bg-white text-base shadow-sm focus:border-cyan-500 focus:ring-cyan-500 sm:text-sm']) }}>
