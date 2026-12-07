@props(['title' => '', 'icon' => ''])

<div {{ $attributes->merge(['class' => 'bg-surface-container-lowest rounded-2xl shadow-card border border-border-default overflow-hidden transition-shadow duration-200 hover:shadow-md']) }}>
    @if($title || $icon)
    <div class="px-6 py-4 border-b border-border-default flex items-center justify-between bg-surface-container-low/60">
        <h3 class="text-base font-bold text-text-primary font-display flex items-center gap-2">
            @if($icon)
                <span class="text-brand">{!! $icon !!}</span>
            @endif
            <span>{{ $title }}</span>
        </h3>
        @if(isset($action))
            <div>{{ $action }}</div>
        @endif
    </div>
    @endif

    <div class="p-6">
        {{ $slot }}
    </div>

    @if(isset($footer))
    <div class="px-6 py-4 bg-surface-container-low/50 border-t border-border-default">
        {{ $footer }}
    </div>
    @endif
</div>
