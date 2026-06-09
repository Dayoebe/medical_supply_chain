<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex min-h-10 items-center justify-center rounded-md border border-zinc-300 bg-white px-4 py-2 text-xs font-extrabold uppercase tracking-widest text-zinc-800 shadow-sm transition hover:bg-stone-100 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2 disabled:opacity-25']) }}>
    {{ $slot }}
</button>
