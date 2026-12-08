<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="font-headline-lg text-2xl md:text-3xl font-bold text-primary">Manajemen Event Ujian &amp; Asesmen</h1>
            <p class="font-body-default text-body-default text-on-surface-variant mt-1">Kelola agenda PTS, PAS, pembagian ruang ujian, dan penugasan pengawas madrasah.</p>
        </div>
        <button type="button" wire:click="openAddModal" wire:loading.attr="disabled" class="h-touch-target px-6 bg-primary hover:bg-primary-container text-on-primary rounded-xl font-label-md text-sm font-semibold shadow-sm transition-all flex items-center gap-2 active:scale-[0.98] disabled:opacity-60">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
            <span>Tambah Jadwal Asesmen</span>
        </button>
    </div>

    <!-- Alert Flash -->
    @if (session()->has('message'))
        <div role="status" aria-live="polite" class="bg-status-hadir/10 border border-status-hadir/30 text-status-hadir rounded-xl p-4 flex items-center gap-3 animate-fade-in shadow-xs">
            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
            <span class="font-label-md text-sm font-semibold">{{ session('message') }}</span>
        </div>
    @endif

    <!-- Dashboard Stats Bento -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-surface-container-lowest p-5 rounded-2xl border border-border-default shadow-card flex flex-col justify-between transition-shadow hover:shadow-md">
            <div class="flex justify-between items-start mb-3">
                <span class="p-2.5 bg-secondary-container text-on-secondary-container rounded-xl">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                </span>
                <span class="text-[10px] font-bold uppercase tracking-wider text-primary px-2.5 py-1 bg-primary/10 rounded-full">Aktif Semester</span>
            </div>
            <div>
                <h2 class="font-body-default text-xs text-on-surface-variant">Total Event Asesmen</h2>
                <p class="font-headline-lg text-2xl font-bold text-text-main mt-1 tabular-nums">{{ $eventList->total() }} Ujian</p>
            </div>
        </div>

        <div class="bg-surface-container-lowest p-5 rounded-2xl border border-border-default shadow-card flex flex-col justify-between transition-shadow hover:shadow-md">
            <div class="flex justify-between items-start mb-3">
                <span class="p-2.5 bg-primary/10 text-primary rounded-xl">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>
                </span>
                <span class="text-[10px] font-bold uppercase tracking-wider text-status-hadir px-2.5 py-1 bg-status-hadir/15 rounded-full">Halaman Ini</span>
            </div>
            <div>
                <h2 class="font-body-default text-xs text-on-surface-variant">Pengawas Terploting</h2>
                <p class="font-headline-lg text-2xl font-bold text-text-main mt-1 tabular-nums">{{ $eventList->whereNotNull('pengawas_nama')->count() }} <span class="text-xs font-normal text-on-surface-variant">/ Sesi</span></p>
            </div>
        </div>

        <div class="bg-surface-container-lowest p-5 rounded-2xl border border-border-default shadow-card flex flex-col justify-between transition-shadow hover:shadow-md">
            <div class="flex justify-between items-start mb-3">
                <span class="p-2.5 bg-status-izin/15 text-status-izin rounded-xl">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" /></svg>
                </span>
                <span class="text-[10px] font-bold uppercase tracking-wider text-status-izin px-2.5 py-1 bg-status-izin/15 rounded-full">Siap Pakai</span>
            </div>
            <div>
                <h2 class="font-body-default text-xs text-on-surface-variant">Ruang &amp; Lab Digunakan</h2>
                <p class="font-headline-lg text-2xl font-bold text-text-main mt-1 tabular-nums">{{ $eventList->pluck('ruangan')->filter()->unique()->count() }} Ruang</p>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-surface-container-lowest p-4 rounded-2xl shadow-card border border-border-default flex flex-col md:flex-row gap-4 items-center justify-between">
        <div class="relative w-full md:w-80">
            <label for="event-search" class="sr-only">Cari nama ujian, ruang, atau pengawas</label>
            <svg class="w-4 h-4 text-outline absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
            <input id="event-search" wire:model.live.debounce.300ms="search" type="text" placeholder="Cari nama ujian, ruang, pengawas..."
                   class="w-full pl-10 pr-4 min-h-[44px] rounded-xl border border-border-default bg-surface-page font-input-text text-sm focus:ring-2 focus:ring-brand/20 focus:border-brand transition-colors outline-none">
        </div>

        <div class="w-full md:w-64">
            <label for="event-filter-jenis" class="sr-only">Filter Jenis Asesmen</label>
            <select id="event-filter-jenis" wire:model.live="filterJenis" class="w-full min-h-[44px] rounded-xl border border-border-default bg-surface-page text-sm px-3 focus:ring-2 focus:ring-brand/20 focus:border-brand outline-none">
                <option value="">Semua Jenis Asesmen</option>
                <option value="PTS Ganjil">PTS Ganjil</option>
                <option value="PAS Ganjil">PAS Ganjil</option>
                <option value="PTS Genap">PTS Genap</option>
                <option value="PAT/AAT">PAT / AAT</option>
                <option value="Asesmen Madrasah">Asesmen Madrasah</option>
            </select>
        </div>
    </div>

    <!-- Data Table Container -->
    <div class="bg-surface-container-lowest rounded-2xl border border-border-default shadow-card flex flex-col overflow-hidden relative">
        <div wire:loading wire:target="search, filterJenis, previousPage, nextPage, gotoPage" role="status" aria-live="polite" class="absolute inset-0 z-20 bg-surface-container-lowest/85 flex items-center justify-center">
            <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-lg bg-surface border border-border-default shadow-sm text-xs font-semibold text-text-main">
                <svg class="w-4 h-4 animate-spin text-primary" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                <span>Memuat jadwal asesmen...</span>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-surface-container-low border-b border-border-default font-label-sm text-on-surface-variant text-[12px] uppercase tracking-wider">
                        <th class="py-3.5 px-5 font-semibold">Nama Asesmen / Mata Uji</th>
                        <th class="py-3.5 px-5 font-semibold">Tanggal &amp; Waktu</th>
                        <th class="py-3.5 px-5 font-semibold">Ruang Ujian</th>
                        <th class="py-3.5 px-5 font-semibold">Guru Pengawas</th>
                        <th class="py-3.5 px-5 font-semibold">Status &amp; Peserta</th>
                        <th class="py-3.5 px-5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-default font-body-default text-text-main">
                    @forelse ($eventList as $e)
                        <tr wire:key="event-{{ $e->id }}" class="hover:bg-surface-container-low transition-colors">
                            <td class="py-3.5 px-5">
                                <div>
                                    <p class="font-bold text-text-main text-sm">{{ $e->nama }}</p>
                                    <span class="text-[11px] font-semibold text-primary uppercase">{{ $e->jenis }}</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-5 tabular-nums">
                                <p class="font-semibold text-xs text-text-main">{{ $e->tanggal ? $e->tanggal->translatedFormat('d M Y') : '-' }}</p>
                                <p class="text-[11px] text-on-surface-variant font-mono">{{ $e->waktu }}</p>
                            </td>
                            <td class="py-3.5 px-5">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-xs font-semibold bg-surface-container text-text-main border border-border-default">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" /></svg>
                                    {{ $e->ruangan }}
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-xs text-on-surface-variant font-medium">
                                {{ $e->pengawas_nama }}
                            </td>
                            <td class="py-3.5 px-5 text-xs tabular-nums">
                                <div class="flex flex-col items-start gap-1">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ ($e->status ?? 'Terjadwal') === 'Terjadwal' ? 'bg-status-hadir/15 text-status-hadir' : 'bg-status-izin/15 text-status-izin' }}">
                                        {{ $e->status ?? 'Terjadwal' }}
                                    </span>
                                    <span class="text-[11px] font-semibold text-on-surface-variant">{{ $e->peserta ? $e->peserta . ' Siswa' : '-' }}</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-5 text-right">
                                <div class="inline-flex items-center gap-1">
                                    <button type="button" wire:click="openEditModal({{ $e->id }})" class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center p-2 text-primary hover:bg-brand-surface rounded-lg transition-colors" title="Edit Ujian" aria-label="Edit {{ $e->nama }}">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" /></svg>
                                    </button>
                                    <button type="button" wire:click="deleteEvent({{ $e->id }})" wire:confirm="Hapus jadwal ujian ini?" class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center p-2 text-error hover:bg-error/10 rounded-lg transition-colors" title="Hapus Ujian" aria-label="Hapus {{ $e->nama }}">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" /></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-6">
                                <x-empty-state title="Tidak ada event ujian" description="Belum ada event ujian atau asesmen terdaftar untuk kriteria ini." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($eventList->hasPages() || $eventList->total() > 0)
            <div class="p-4 border-t border-border-default bg-surface flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <x-pagination-summary :paginator="$eventList" />
                @if ($eventList->hasPages())
                    <div>{{ $eventList->links() }}</div>
                @endif
            </div>
        @endif
    </div>

    <!-- Add / Edit Modal Dialog -->
    @if($isAddOpen)
        <div
            x-data
            @keydown.escape.window="$wire.set('isAddOpen', false)"
            @click.self="$wire.set('isAddOpen', false)"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 animate-fade-in"
            role="dialog"
            aria-modal="true"
            aria-labelledby="event-modal-title"
        >
            <div class="bg-surface-container-lowest rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-border-default flex flex-col gap-4 max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center border-b border-border-default pb-3">
                    <h2 id="event-modal-title" class="font-headline-md text-lg font-bold text-text-main">
                        {{ $eventId ? 'Edit Jadwal Event Ujian' : 'Tambah Jadwal Event Ujian' }}
                    </h2>
                    <button type="button" wire:click="$set('isAddOpen', false)" aria-label="Tutup modal" class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-on-surface-variant hover:bg-surface-container rounded-full">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <form wire:submit.prevent="saveEvent" class="space-y-4 text-sm">
                    <div>
                        <label for="ev-nama" class="block text-xs font-semibold text-on-surface-variant mb-1">Nama Asesmen / Mata Ujian</label>
                        <input id="ev-nama" wire:model="namaUjian" type="text" required class="w-full min-h-[44px] px-3 py-2 rounded-xl border border-border-default bg-surface-page focus:ring-2 focus:ring-brand/20 focus:border-brand outline-none text-sm" placeholder="Contoh: PTS Ganjil - Matematika Wajib">
                        @error('namaUjian') <span class="text-error text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="ev-jenis" class="block text-xs font-semibold text-on-surface-variant mb-1">Jenis Asesmen</label>
                            <select id="ev-jenis" wire:model="jenisUjian" class="w-full min-h-[44px] px-3 py-2 rounded-xl border border-border-default bg-surface-page text-sm focus:ring-2 focus:ring-brand/20 focus:border-brand outline-none">
                                <option value="PTS Ganjil">PTS Ganjil</option>
                                <option value="PAS Ganjil">PAS Ganjil</option>
                                <option value="PTS Genap">PTS Genap</option>
                                <option value="PAT/AAT">PAT / Asesmen Akhir Tahun</option>
                                <option value="Asesmen Madrasah">Asesmen Madrasah</option>
                            </select>
                            @error('jenisUjian') <span class="text-error text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label for="ev-tanggal" class="block text-xs font-semibold text-on-surface-variant mb-1">Tanggal Ujian</label>
                            <input id="ev-tanggal" wire:model="tanggalUjian" type="date" required class="w-full min-h-[44px] px-3 py-2 rounded-xl border border-border-default bg-surface-page text-sm focus:ring-2 focus:ring-brand/20 focus:border-brand outline-none">
                            @error('tanggalUjian') <span class="text-error text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="ev-ruangan" class="block text-xs font-semibold text-on-surface-variant mb-1">Ruangan / Lab</label>
                            <input id="ev-ruangan" wire:model="ruangan" type="text" required class="w-full min-h-[44px] px-3 py-2 rounded-xl border border-border-default bg-surface-page text-sm focus:ring-2 focus:ring-brand/20 focus:border-brand outline-none" placeholder="Contoh: Ruang 01 (Lab IPA)">
                            @error('ruangan') <span class="text-error text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label for="ev-waktu" class="block text-xs font-semibold text-on-surface-variant mb-1">Waktu Pelaksanaan</label>
                            <input id="ev-waktu" wire:model="waktuUjian" type="text" required class="w-full min-h-[44px] px-3 py-2 rounded-xl border border-border-default bg-surface-page text-sm focus:ring-2 focus:ring-brand/20 focus:border-brand outline-none" placeholder="07:30 - 09:30">
                            @error('waktuUjian') <span class="text-error text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="ev-pengawas" class="block text-xs font-semibold text-on-surface-variant mb-1">Guru Pengawas</label>
                            <select id="ev-pengawas" wire:model="pengawasNama" class="w-full min-h-[44px] px-3 py-2 rounded-xl border border-border-default bg-surface-page text-sm focus:ring-2 focus:ring-brand/20 focus:border-brand outline-none">
                                @if($pengawasNama && !$gurus->contains('nama', $pengawasNama))
                                    <option value="{{ $pengawasNama }}">{{ $pengawasNama }}</option>
                                @endif
                                @foreach($gurus as $g)
                                    <option value="{{ $g->nama }}">{{ $g->nama }}</option>
                                @endforeach
                            </select>
                            @error('pengawasNama') <span class="text-error text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label for="ev-peserta" class="block text-xs font-semibold text-on-surface-variant mb-1">Peserta</label>
                                <input id="ev-peserta" wire:model="peserta" type="number" min="1" max="500" class="w-full min-h-[44px] px-3 py-2 rounded-xl border border-border-default bg-surface-page text-sm focus:ring-2 focus:ring-brand/20 focus:border-brand outline-none" placeholder="Opsional">
                            </div>
                            <div>
                                <label for="ev-status" class="block text-xs font-semibold text-on-surface-variant mb-1">Status</label>
                                <select id="ev-status" wire:model="status" class="w-full min-h-[44px] px-2.5 py-2 rounded-xl border border-border-default bg-surface-page text-sm focus:ring-2 focus:ring-brand/20 focus:border-brand outline-none">
                                    <option value="Terjadwal">Terjadwal</option>
                                    <option value="Persiapan">Persiapan</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 pt-3 border-t border-border-default">
                        <button type="button" wire:click="$set('isAddOpen', false)" class="min-h-[44px] px-4 py-2 bg-surface text-on-surface-variant rounded-xl font-label-md hover:bg-surface-container">
                            Batal
                        </button>
                        <button type="submit" wire:loading.attr="disabled" wire:target="saveEvent" class="min-h-[44px] px-5 py-2 bg-primary text-on-primary rounded-xl font-label-md font-bold hover:bg-primary-container disabled:opacity-60">
                            <span wire:loading.remove wire:target="saveEvent">{{ $eventId ? 'Perbarui Event' : 'Simpan Jadwal Ujian' }}</span>
                            <span wire:loading wire:target="saveEvent">Menyimpan...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
