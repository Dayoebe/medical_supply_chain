<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex min-h-10 items-center justify-center rounded-md border border-transparent bg-rose-700 px-4 py-2 text-xs font-extrabold uppercase tracking-widest text-white transition hover:bg-rose-600 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2 active:bg-rose-800']) }}>
    {{ $slot }}
</button>
