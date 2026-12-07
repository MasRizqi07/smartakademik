@props(['title' => 'Belum ada data', 'description' => 'Data yang sesuai filter atau periode belum tersedia.'])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center text-center py-10 px-4 gap-3']) }}>
    <div class="w-12 h-12 rounded-2xl bg-surface-container-low border border-border-default text-on-surface-variant/70 flex items-center justify-center">
        @if(isset($icon))
            {{ $icon }}
        @else
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 9.776c.112-.017.227-.026.344-.026h15.812c.117 0 .232.009.344.026m-16.5 0a2.25 2.25 0 0 0-1.883 2.542l.857 6a2.25 2.25 0 0 0 2.227 1.932H19.05a2.25 2.25 0 0 0 2.227-1.932l.857-6a2.25 2.25 0 0 0-1.883-2.542m-16.5 0V6A2.25 2.25 0 0 1 6 3.75h3.879a1.5 1.5 0 0 1 1.06.44l2.122 2.12a1.5 1.5 0 0 0 1.06.44H18A2.25 2.25 0 0 1 20.25 9v.776" />
            </svg>
        @endif
    </div>
    <div class="space-y-1 max-w-sm">
        <p class="font-display font-bold text-sm text-text-primary">{{ $title }}</p>
        @if($description !== '')
            <p class="text-xs text-text-secondary leading-relaxed">{{ $description }}</p>
        @endif
    </div>
    @if(isset($action))
        <div class="pt-1">{{ $action }}</div>
    @endif
</div>
