<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex min-h-10 items-center justify-center rounded-md border border-transparent bg-zinc-950 px-4 py-2 text-xs font-extrabold uppercase tracking-widest text-white transition hover:bg-zinc-800 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2 active:bg-zinc-900']) }}>
    {{ $slot }}
</button>
