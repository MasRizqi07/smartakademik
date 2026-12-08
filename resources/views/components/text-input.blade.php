@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'min-h-[44px] border-border-default bg-surface-page text-text-primary placeholder:text-on-surface-variant focus:border-brand focus:ring-2 focus:ring-brand/20 rounded-lg shadow-xs']) }}>
