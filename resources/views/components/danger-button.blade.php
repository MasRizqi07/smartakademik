<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center min-h-[44px] px-4 py-2 bg-danger border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-wider hover:brightness-95 active:opacity-90 focus-visible:ring-2 focus-visible:ring-danger focus-visible:ring-offset-2 disabled:opacity-60 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
