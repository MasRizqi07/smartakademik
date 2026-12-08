<div class="flex flex-col gap-6">
    <!-- Header Title & Action Bar -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="font-headline-lg text-headline-lg font-bold text-text-main">Manajemen Data Rombel Kelas</h1>
            <p class="font-body-default text-body-default text-on-surface-variant">Pengaturan rombongan belajar, tingkat kelas, dan penugasan wali kelas.</p>
        </div>
        <div class="flex items-center gap-3 w-full sm:w-auto">
            <div class="relative w-full sm:w-64">
                <label for="kelas-search" class="sr-only">Cari Nama Kelas</label>
                <svg class="w-4 h-4 text-outline absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                <input id="kelas-search" wire:model.live.debounce.300ms="search" type="text" placeholder="Cari Nama Kelas..."
                       class="w-full pl-10 pr-4 h-touch-target rounded-xl border border-border-default bg-surface-container-lowest font-input-text text-sm text-text-main placeholder:text-outline focus:ring-2 focus:ring-brand/20 focus:border-brand outline-none transition-colors">
            </div>
            <button type="button" wire:click="create" class="h-touch-target px-5 bg-primary hover:bg-primary-container text-on-primary font-label-md rounded-DEFAULT shadow-xs hover:shadow-md transition-all flex items-center justify-center gap-2 shrink-0 active:scale-95">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                <span>Tambah Kelas</span>
            </button>
        </div>
    </div>

    <!-- Alert Flash Message -->
    @if (session()->has('message'))
        <div role="status" aria-live="polite" class="bg-status-hadir/10 border border-status-hadir/30 text-status-hadir rounded-lg p-4 flex items-center gap-3 animate-fade-in">
            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
            <span class="font-label-md">{{ session('message') }}</span>
        </div>
    @endif

    <!-- Form Drawer / Modal Card -->
    @if($isFormOpen)
        <div class="bg-surface-container-lowest p-6 rounded-xl border border-border-default shadow-card flex flex-col gap-6 animate-fade-in">
            <div class="flex items-center justify-between pb-4 border-b border-border-default">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-status-izin/10 text-status-izin flex items-center justify-center font-bold">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" /></svg>
                    </div>
                    <h2 class="font-headline-md text-headline-md font-bold text-text-main">{{ $kelasId ? 'Edit Kelas' : 'Tambah Kelas Baru' }}</h2>
                </div>
                <button type="button" wire:click="resetForm" aria-label="Tutup" class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center p-2 text-on-surface-variant hover:bg-surface-container rounded-full">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                </button>
            </div>
            
            <form wire:submit="store" class="flex flex-col gap-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="kelas-tingkat" class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Tingkat</label>
                        <select id="kelas-tingkat" wire:model="tingkat" class="block w-full h-touch-target rounded-DEFAULT border border-border-default bg-surface-bright font-input-text text-input-text focus-ring transition-colors">
                            <option value="">-- Pilih Tingkat --</option>
                            <option value="X">X</option>
                            <option value="XI">XI</option>
                            <option value="XII">XII</option>
                        </select>
                        @error('tingkat') <span class="text-error text-label-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="kelas-nama" class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Nama Kelas</label>
                        <input id="kelas-nama" type="text" wire:model="nama_kelas" placeholder="Misal: X-A, XI-IPA-1" class="block w-full h-touch-target rounded-DEFAULT border border-border-default bg-surface-bright font-input-text text-input-text focus-ring transition-colors">
                        @error('nama_kelas') <span class="text-error text-label-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="kelas-wali" class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Wali Kelas (Opsional)</label>
                        <select id="kelas-wali" wire:model="wali_kelas_id" class="block w-full h-touch-target rounded-DEFAULT border border-border-default bg-surface-bright font-input-text text-input-text focus-ring transition-colors">
                            <option value="">-- Tidak Ada Wali Kelas --</option>
                            @foreach($gurus as $guru)
                                <option value="{{ $guru->id }}">{{ $guru->nama }}</option>
                            @endforeach
                        </select>
                        @error('wali_kelas_id') <span class="text-error text-label-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-border-default">
                    <button type="button" wire:click="resetForm" class="h-touch-target px-6 border border-border-default text-secondary font-label-md rounded-DEFAULT hover:bg-surface-container transition-all">Batal</button>
                    <button type="submit" wire:loading.attr="disabled" wire:target="store" class="h-touch-target px-6 bg-primary hover:bg-primary-container text-on-primary font-label-md rounded-DEFAULT shadow-xs transition-all flex items-center gap-2 disabled:opacity-60">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                        <span>Simpan Data Kelas</span>
                    </button>
                </div>
            </form>
        </div>
    @endif

    <!-- Data Table Container -->
    <div class="bg-surface-container-lowest rounded-xl border border-border-default shadow-card flex flex-col overflow-hidden relative">
        <div wire:loading wire:target="search, previousPage, nextPage, gotoPage" role="status" aria-live="polite" class="absolute inset-0 z-20 bg-surface-container-lowest/85 flex items-center justify-center">
            <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-lg bg-surface border border-border-default shadow-sm text-xs font-semibold text-text-main">
                <svg class="w-4 h-4 animate-spin text-primary" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                <span>Memuat data kelas...</span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low border-b border-border-default font-label-sm text-on-surface-variant text-[12px] uppercase tracking-wider">
                        <th class="py-3.5 px-4 font-semibold">Tingkat</th>
                        <th class="py-3.5 px-4 font-semibold">Nama Rombel Kelas</th>
                        <th class="py-3.5 px-4 font-semibold">Wali Kelas</th>
                        <th class="py-3.5 px-4 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-default/60 font-body-default text-body-default text-text-main">
                    @forelse ($kelases as $kelas)
                        <tr wire:key="kelas-{{ $kelas->id }}" class="hover:bg-surface-container-low/60 transition-colors">
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-primary-container/20 text-primary font-bold text-xs">
                                    {{ $kelas->tingkat }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-text-main">{{ $kelas->nama_kelas }}</td>
                            <td class="py-3.5 px-4">
                                @if($kelas->waliKelas)
                                    <span class="font-medium text-text-main">{{ $kelas->waliKelas->nama }}</span>
                                @else
                                    <span class="text-outline text-xs italic">Belum Ditentukan</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <button type="button" wire:click="edit({{ $kelas->id }})" class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center p-2 text-primary hover:bg-primary/10 rounded-lg transition-colors" title="Edit Data" aria-label="Edit kelas {{ $kelas->nama_kelas }}">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" /></svg>
                                    </button>
                                    <button type="button" wire:click="delete({{ $kelas->id }})" wire:confirm="Yakin ingin menghapus kelas ini? Data siswa di kelas ini bisa terpengaruh." class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center p-2 text-error hover:bg-error/10 rounded-lg transition-colors" title="Hapus Data" aria-label="Hapus kelas {{ $kelas->nama_kelas }}">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" /></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-6">
                                <x-empty-state title="Tidak ada data kelas" description="Belum ada rombel kelas yang cocok dengan kata kunci pencarian." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($kelases->hasPages() || $kelases->total() > 0)
            <div class="p-4 border-t border-border-default bg-surface flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <x-pagination-summary :paginator="$kelases" />
                @if($kelases->hasPages())
                    <div>{{ $kelases->links() }}</div>
                @endif
            </div>
        @endif
    </div>
</div>
