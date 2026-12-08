<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center min-h-[44px] px-4 py-2 bg-surface-container-lowest border border-border-default rounded-lg font-semibold text-xs text-text-primary uppercase tracking-wider shadow-xs hover:bg-surface-container-low focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2 disabled:opacity-50 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
