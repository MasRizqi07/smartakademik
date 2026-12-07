@props(['paginator'])

@if($paginator && $paginator->total() > 0)
    <p class="text-xs text-text-secondary font-medium tabular-nums">
        Menampilkan <span class="font-bold text-text-primary">{{ $paginator->firstItem() }}</span>&ndash;<span class="font-bold text-text-primary">{{ $paginator->lastItem() }}</span> dari <span class="font-bold text-text-primary">{{ $paginator->total() }}</span> hasil
    </p>
@endif
