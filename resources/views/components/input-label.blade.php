@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-sm font-extrabold text-zinc-700']) }}>
    {{ $value ?? $slot }}
</label>
