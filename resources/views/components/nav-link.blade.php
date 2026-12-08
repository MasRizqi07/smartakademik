@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center min-h-[44px] px-2 pt-1 border-b-2 border-brand text-sm font-semibold leading-5 text-text-primary focus-visible:ring-2 focus-visible:ring-brand transition duration-150 ease-in-out'
            : 'inline-flex items-center min-h-[44px] px-2 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-text-secondary hover:text-text-primary hover:border-border-default focus-visible:ring-2 focus-visible:ring-brand transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
