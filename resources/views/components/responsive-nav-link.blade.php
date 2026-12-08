@props(['active'])

@php
$classes = ($active ?? false)
            ? 'flex items-center w-full min-h-[44px] ps-3 pe-4 py-2 border-l-4 border-brand text-start text-base font-semibold text-brand-dark bg-brand-surface focus-visible:ring-2 focus-visible:ring-brand transition duration-150 ease-in-out'
            : 'flex items-center w-full min-h-[44px] ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-text-secondary hover:text-text-primary hover:bg-surface-container-low hover:border-border-default focus-visible:ring-2 focus-visible:ring-brand transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
