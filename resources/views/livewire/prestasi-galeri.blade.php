<div class="space-y-8">
    <!-- Header Section -->
    <div>
        <h1 class="font-headline-lg text-2xl md:text-3xl font-bold text-text-main font-display">Galeri Prestasi Siswa</h1>
        <p class="font-body-default text-sm text-on-surface-variant mt-1">Arsip capaian akademik, sains, olahraga, seni, dan keagamaan siswa MAN 4 Jombang.</p>
    </div>

    <!-- Filters & KPI Bento -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-surface-container-lowest rounded-2xl p-5 shadow-card border border-border-default flex flex-col justify-center">
            <div class="text-on-surface-variant font-label-sm text-xs font-bold uppercase tracking-wider mb-1">Total Prestasi</div>
            <div class="font-headline-lg text-2xl font-bold text-brand tabular-nums">{{ $totalCount }}</div>
            <div class="text-xs text-on-surface-variant mt-1">Arsip Terpublikasi</div>
        </div>

        <div class="bg-surface-container-lowest rounded-2xl p-5 shadow-card border border-border-default flex flex-col justify-center">
            <div class="text-on-surface-variant font-label-sm text-xs font-bold uppercase tracking-wider mb-1">Tingkat Nasional</div>
            <div class="font-headline-lg text-2xl font-bold text-text-main tabular-nums">{{ $nationalCount }}</div>
            <div class="text-xs text-on-surface-variant mt-1">Sains &amp; Kejuaraan</div>
        </div>

        <div class="bg-surface-container-lowest rounded-2xl p-5 shadow-card border border-border-default flex flex-col justify-center">
            <div class="text-on-surface-variant font-label-sm text-xs font-bold uppercase tracking-wider mb-1">Tingkat Provinsi</div>
            <div class="font-headline-lg text-2xl font-bold text-text-main tabular-nums">{{ $provincialCount }}</div>
            <div class="text-xs text-on-surface-variant mt-1">Jawa Timur &amp; Wilayah</div>
        </div>

        <div class="bg-surface-container-lowest rounded-2xl p-4 shadow-card border border-border-default flex flex-col justify-center gap-2">
            <span class="text-on-surface-variant text-xs font-bold uppercase tracking-wider">Filter Kategori</span>
            <div class="flex flex-wrap gap-1.5">
                @foreach(['Semua', 'Akademik', 'Olahraga', 'Seni', 'Keagamaan'] as $cat)
                    <button type="button" wire:key="cat-{{ $cat }}" wire:click="$set('category', '{{ $cat }}')" aria-pressed="{{ $category === $cat ? 'true' : 'false' }}" class="min-h-[44px] px-3 py-2 text-xs rounded-lg transition-colors {{ $category === $cat ? 'bg-brand text-white font-bold' : 'bg-surface-page text-on-surface-variant hover:bg-surface-container' }}">
                        {{ $cat }}
                    </button>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="bg-surface-container-lowest px-4 py-1 rounded-2xl border border-border-default shadow-card flex items-center gap-3 min-h-[48px]">
        <label for="prestasi-search" class="sr-only">Cari prestasi siswa</label>
        <svg class="w-4 h-4 text-outline shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
        <input id="prestasi-search" wire:model.live.debounce.300ms="search" class="w-full bg-transparent border-none focus:ring-0 text-text-main placeholder:text-outline text-sm" placeholder="Cari nama siswa, judul perlombaan, cabang kejuaraan..." type="text">
    </div>

    <!-- Achievement Grid -->
    @if($items->isEmpty())
        <x-empty-state title="Belum ada data prestasi dipublikasikan" description="Belum ada arsip prestasi siswa yang cocok dengan filter pencarian Anda." />
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($items as $item)
                <button type="button" wire:key="prestasi-{{ $item->id }}" wire:click="openDetail({{ $item->id }})" class="text-left bg-surface-container-lowest rounded-2xl shadow-card border border-border-default hover:border-brand/40 p-6 flex flex-col justify-between group transition-colors duration-150">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wide border {{ $item->tingkat === 'Nasional' ? 'bg-brand-surface text-brand-dark border-brand/20' : ($item->tingkat === 'Provinsi' ? 'bg-status-izin/15 text-status-izin border-status-izin/30' : 'bg-surface-container text-text-main border-border-default') }}">
                                {{ $item->tingkat }}
                            </span>
                            <span class="text-xs text-on-surface-variant tabular-nums">{{ $item->tanggal ? $item->tanggal->translatedFormat('d M Y') : '-' }}</span>
                        </div>
                        <h3 class="font-headline-md text-lg font-bold text-text-main mb-2 group-hover:text-brand transition-colors font-display">
                            {{ $item->judul }}
                        </h3>
                        <p class="text-on-surface-variant text-sm line-clamp-3 mb-4 leading-relaxed">
                            {{ $item->deskripsi }}
                        </p>
                    </div>

                    <div class="pt-4 border-t border-border-default flex items-center justify-between w-full">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-full bg-secondary-container text-on-secondary-container flex items-center justify-center font-bold text-xs shrink-0">
                                {{ substr($item->nama_siswa, 0, 1) }}
                            </div>
                            <div>
                                <div class="text-sm font-semibold text-text-main">{{ $item->nama_siswa }}</div>
                                <div class="text-xs text-on-surface-variant">{{ $item->kelas_nama }}</div>
                            </div>
                        </div>
                        <svg class="w-4 h-4 text-on-surface-variant group-hover:text-brand" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                    </div>
                </button>
            @endforeach
        </div>
    @endif

    <!-- Detail Modal Dialog -->
    @if($isModalOpen)
        <div
            @keydown.escape.window="$wire.set('isModalOpen', false)"
            @click.self="$wire.set('isModalOpen', false)"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 animate-fade-in"
            role="dialog"
            aria-modal="true"
            aria-labelledby="prestasi-modal-title"
        >
            <div class="bg-surface-container-lowest rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-border-default flex flex-col gap-4">
                <div class="flex justify-between items-start">
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-brand-surface text-brand-dark border border-brand/20 uppercase">
                            {{ $modalLevel }}
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-surface-container text-text-main uppercase">
                            {{ $modalCategory }}
                        </span>
                    </div>
                    <button type="button" wire:click="$set('isModalOpen', false)" aria-label="Tutup detail prestasi" class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-on-surface-variant hover:bg-surface-container rounded-full">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <div>
                    <h3 id="prestasi-modal-title" class="font-headline-lg text-xl font-bold text-text-main mb-1 font-display">{{ $modalTitle }}</h3>
                    <p class="text-sm text-brand font-semibold">{{ $modalStudent }}</p>
                    <p class="text-xs text-on-surface-variant mt-0.5 tabular-nums">{{ $modalDate }}</p>
                </div>

                <div class="p-4 bg-surface-page rounded-xl border border-border-default text-sm text-on-surface-variant leading-relaxed">
                    {{ $modalDesc }}
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="$set('isModalOpen', false)" class="min-h-[44px] px-5 py-2 bg-brand text-white rounded-xl font-bold text-xs hover:bg-brand-hover transition-colors">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
