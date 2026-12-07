@props(['type' => 'submit', 'variant' => 'primary', 'icon' => ''])

@php
$baseClasses = 'inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-xl font-semibold text-sm transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-offset-2 active:scale-[0.98] gap-2 disabled:opacity-60 disabled:cursor-not-allowed';

$variants = [
    'primary' => 'bg-brand text-on-primary hover:bg-brand-hover focus:ring-brand shadow-xs',
    'secondary' => 'bg-surface-container-lowest text-text-primary border border-border-default hover:bg-surface-container-low focus:ring-brand/20 shadow-2xs',
    'danger' => 'bg-danger text-on-primary hover:brightness-95 focus:ring-danger shadow-xs',
    'success' => 'bg-status-hadir text-on-primary hover:brightness-95 focus:ring-status-hadir shadow-xs',
    'ghost' => 'bg-transparent text-text-secondary hover:bg-surface-container-low hover:text-text-primary focus:ring-brand/20',
];

$classes = $baseClasses . ' ' . ($variants[$variant] ?? $variants['primary']);
$target = $attributes->get('wire:click') ?? $attributes->get('wire:submit');
@endphp

<button type="{{ $type }}" wire:loading.attr="disabled" {{ $attributes->merge(['class' => $classes]) }}>
    @if($icon)
        <span class="w-5 h-5 shrink-0">{!! $icon !!}</span>
    @endif

    <span @if($target) wire:loading.remove wire:target="{{ $target }}" @endif>
        {{ $slot }}
    </span>

    @if($target)
    <span wire:loading wire:target="{{ $target }}" class="inline-flex items-center gap-2">
        <svg class="animate-spin h-4 w-4 text-current" fill="none" viewBox="0 0 24 24" aria-hidden="true">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        <span>Memproses...</span>
    </span>
    @endif
</button>
