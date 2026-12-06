@props(['paginator'])

@if($paginator && $paginator->total() > 0)
<div class="px-5 py-3.5 border-t border-border-default flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-surface-container-lowest">
    <p class="text-xs text-text-secondary font-medium">
        Menampilkan <span class="font-bold text-text-primary">{{ $paginator->firstItem() }}</span>&ndash;<span class="font-bold text-text-primary">{{ $paginator->lastItem() }}</span> dari <span class="font-bold text-text-primary">{{ $paginator->total() }}</span> hasil
    </p>
    @if($paginator->hasPages())
        <div>{{ $paginator->links() }}</div>
    @endif
</div>
@endif
