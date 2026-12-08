<div class="space-y-6">
    <!-- Header Title & Actions -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="font-headline-lg text-2xl md:text-3xl font-bold text-primary">Manajemen Jadwal Pelajaran</h1>
            <p class="font-body-default text-body-default text-on-surface-variant mt-1">Susun dan pantau jadwal kegiatan belajar mengajar lintas kelas dan guru di MAN 4 Jombang.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <div class="inline-flex p-1 bg-surface-container-lowest rounded-xl border border-border-default gap-1" role="tablist" aria-label="Mode Tampilan Jadwal">
                <button
                    type="button"
                    role="tab"
                    aria-selected="{{ $viewMode === 'table' ? 'true' : 'false' }}"
                    wire:click="$set('viewMode', 'table')"
                    class="min-h-[44px] px-3.5 py-2 rounded-lg text-xs font-bold transition-all {{ $viewMode === 'table' ? 'bg-primary text-on-primary shadow-xs' : 'text-on-surface-variant hover:text-primary' }}"
                >
                    Tabel
                </button>
                <button
                    type="button"
                    role="tab"
                    aria-selected="{{ $viewMode === 'grid' ? 'true' : 'false' }}"
                    wire:click="$set('viewMode', 'grid')"
                    class="min-h-[44px] px-3.5 py-2 rounded-lg text-xs font-bold transition-all {{ $viewMode === 'grid' ? 'bg-primary text-on-primary shadow-xs' : 'text-on-surface-variant hover:text-primary' }}"
                >
                    Grid Mingguan
                </button>
            </div>
            @hasanyrole('admin_tu|waka_kurikulum')
            <button wire:click="create" wire:loading.attr="disabled" class="px-5 h-touch-target bg-primary hover:bg-primary-container text-on-primary font-label-md text-sm font-semibold rounded-xl shadow-sm transition-all flex items-center justify-center gap-2 active:scale-[0.98] disabled:opacity-60">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                <span>Tambah Jadwal Baru</span>
            </button>
            @endhasanyrole
        </div>
    </div>

    <!-- Alert Flash -->
    @if (session()->has('message'))
        <div role="status" aria-live="polite" class="bg-status-hadir/10 border border-status-hadir/30 text-status-hadir rounded-xl p-4 flex items-center gap-3 animate-fade-in shadow-xs">
            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
            <span class="font-label-md text-sm font-semibold">{{ session('message') }}</span>
        </div>
    @endif

    <!-- Filter Card & Day Selector Pills -->
    <div class="bg-surface-container-lowest p-6 rounded-2xl shadow-card border border-border-default space-y-4">
        <!-- Day Pills -->
        <div class="flex flex-wrap items-center gap-2">
            @php
                $days = ['' => 'Semua Hari', 'Senin' => 'Senin', 'Selasa' => 'Selasa', 'Rabu' => 'Rabu', 'Kamis' => 'Kamis', 'Jumat' => 'Jumat', 'Sabtu' => 'Sabtu'];
            @endphp
            @foreach($days as $key => $label)
                <button wire:click="$set('selectedHari', '{{ $key }}')" 
                        class="min-h-[44px] inline-flex items-center px-3.5 py-2 rounded-lg text-xs font-bold transition-all {{ $selectedHari === $key ? 'bg-primary text-on-primary shadow-xs' : 'bg-surface hover:bg-surface-container text-on-surface-variant' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2 border-t border-border-default/60">
            <div>
                <label for="jadwal-filter-search" class="block text-xs font-semibold text-on-surface-variant mb-1">Cari Guru / Mapel / Kelas</label>
                <div class="relative">
                    <svg class="w-5 h-5 text-outline absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                    <input id="jadwal-filter-search" type="text" wire:model.live.debounce.300ms="search" placeholder="Ketik nama guru atau mapel..." class="w-full pl-10 pr-4 min-h-[44px] rounded-lg border border-border-default bg-surface text-sm focus:ring-2 focus:ring-primary focus:border-transparent">
                </div>
            </div>
            <div>
                <label for="jadwal-filter-kelas" class="block text-xs font-semibold text-on-surface-variant mb-1">Filter Rombel Kelas</label>
                <select id="jadwal-filter-kelas" wire:model.live="selectedKelas" class="w-full min-h-[44px] rounded-lg border border-border-default bg-surface text-sm focus:ring-2 focus:ring-primary focus:border-transparent">
                    <option value="">Semua Rombel</option>
                    @foreach($kelases as $k)
                        <option value="{{ $k->id }}">{{ $k->tingkat }} - {{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <!-- Form Drawer / Modal Card -->
    @if($isFormOpen && auth()->user()->hasRole(['admin_tu', 'waka_kurikulum']))
        <div class="bg-surface-container-lowest p-6 rounded-2xl border border-border-default shadow-card flex flex-col gap-6 animate-fade-in">
            <div class="flex items-center justify-between pb-4 border-b border-border-default">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-primary-container text-on-primary-container flex items-center justify-center font-bold">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                    </div>
                    <h2 class="font-headline-md text-lg font-bold text-text-main">{{ $jadwalId ? 'Edit Jadwal Pelajaran' : 'Tambah Jadwal Baru' }}</h2>
                </div>
                <button type="button" wire:click="resetForm" aria-label="Tutup" class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center p-2 text-on-surface-variant hover:bg-surface-container rounded-full">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                </button>
            </div>
            
            <form wire:submit="store" class="flex flex-col gap-5">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="jadwal-hari" class="block text-xs font-semibold text-on-surface-variant mb-1">Hari</label>
                        <select id="jadwal-hari" wire:model="hari" class="w-full h-touch-target rounded-lg border border-border-default bg-surface text-sm">
                            <option value="Senin">Senin</option>
                            <option value="Selasa">Selasa</option>
                            <option value="Rabu">Rabu</option>
                            <option value="Kamis">Kamis</option>
                            <option value="Jumat">Jumat</option>
                            <option value="Sabtu">Sabtu</option>
                        </select>
                        @error('hari') <span class="text-error text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="jadwal-jam-ke" class="block text-xs font-semibold text-on-surface-variant mb-1">Jam Ke-</label>
                        <input id="jadwal-jam-ke" type="number" min="1" max="12" wire:model="jam_ke" class="w-full h-touch-target rounded-lg border border-border-default bg-surface text-sm">
                        @error('jam_ke') <span class="text-error text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="jadwal-waktu-mulai" class="block text-xs font-semibold text-on-surface-variant mb-1">Rentang Waktu</label>
                        <div class="flex items-center gap-2">
                            <input id="jadwal-waktu-mulai" type="text" wire:model="waktu_mulai" aria-label="Waktu mulai" placeholder="07:00" class="w-full h-touch-target rounded-lg border border-border-default bg-surface text-sm text-center font-mono">
                            <span class="text-on-surface-variant font-bold">-</span>
                            <input id="jadwal-waktu-selesai" type="text" wire:model="waktu_selesai" aria-label="Waktu selesai" placeholder="08:30" class="w-full h-touch-target rounded-lg border border-border-default bg-surface text-sm text-center font-mono">
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="jadwal-kelas" class="block text-xs font-semibold text-on-surface-variant mb-1">Rombel Kelas</label>
                        <select id="jadwal-kelas" wire:model="kelas_id" class="w-full h-touch-target rounded-lg border border-border-default bg-surface text-sm">
                            <option value="">-- Pilih Kelas --</option>
                            @foreach($kelases as $k)
                                <option value="{{ $k->id }}">{{ $k->tingkat }} - {{ $k->nama_kelas }}</option>
                            @endforeach
                        </select>
                        @error('kelas_id') <span class="text-error text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="jadwal-mapel" class="block text-xs font-semibold text-on-surface-variant mb-1">Mata Pelajaran</label>
                        <select id="jadwal-mapel" wire:model="mapel_id" class="w-full h-touch-target rounded-lg border border-border-default bg-surface text-sm">
                            <option value="">-- Pilih Mapel --</option>
                            @foreach($mapels as $m)
                                <option value="{{ $m->id }}">{{ $m->kode_mapel }} - {{ $m->nama_mapel }}</option>
                            @endforeach
                        </select>
                        @error('mapel_id') <span class="text-error text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="jadwal-guru" class="block text-xs font-semibold text-on-surface-variant mb-1">Guru Pengampu</label>
                        <select id="jadwal-guru" wire:model="guru_id" class="w-full h-touch-target rounded-lg border border-border-default bg-surface text-sm">
                            <option value="">-- Pilih Guru --</option>
                            @foreach($gurus as $g)
                                <option value="{{ $g->id }}">{{ $g->nama }}</option>
                            @endforeach
                        </select>
                        @error('guru_id') <span class="text-error text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-3 border-t border-border-default">
                    <button type="button" wire:click="resetForm" class="h-touch-target px-6 border border-border-default text-secondary font-label-md text-sm rounded-lg hover:bg-surface transition-all">Batal</button>
                    <button type="submit" wire:loading.attr="disabled" wire:target="store" class="h-touch-target px-6 bg-primary hover:bg-primary-container text-on-primary font-label-md text-sm font-semibold rounded-lg shadow-xs transition-all flex items-center gap-2 disabled:opacity-60">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                        <span>Simpan Jadwal</span>
                    </button>
                </div>
            </form>
        </div>
    @endif

    <!-- Data Table / Weekly Grid Container -->
    <div class="bg-surface-container-lowest rounded-2xl border border-border-default shadow-card flex flex-col overflow-hidden relative">
        <div wire:loading wire:target="search, selectedHari, selectedKelas, viewMode, previousPage, nextPage, gotoPage" role="status" aria-live="polite" class="absolute inset-0 z-20 bg-surface-container-lowest/85 flex items-center justify-center">
            <div class="flex items-center gap-2.5 px-4 py-2.5 rounded-xl bg-surface-container-lowest border border-border-default shadow-card text-xs font-semibold text-text-main">
                <svg class="w-5 h-5 animate-spin text-brand" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                <span>Memuat jadwal pelajaran...</span>
            </div>
        </div>

        @if($viewMode === 'grid')
            @php $todayHariGrid = \App\Models\JadwalPelajaran::hariSekarang(); @endphp
            @if($gridMaxJam === 0)
                <div class="p-6">
                    <x-empty-state title="Tidak ada jadwal pada grid" description="Tidak ada jadwal pelajaran yang cocok dengan filter kelas atau pencarian." />
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs min-w-[780px]">
                        <thead>
                            <tr class="bg-surface-container-low border-b border-border-default text-on-surface-variant uppercase">
                                <th class="py-3 px-4 font-bold w-20 border-r border-border-default">Jam</th>
                                @foreach($gridDays as $dayName)
                                    <th class="py-3 px-3 font-bold {{ $todayHariGrid === $dayName ? 'bg-brand-surface text-brand-dark' : '' }}">
                                        {{ $dayName }}
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border-default">
                            @for($jam = 1; $jam <= $gridMaxJam; $jam++)
                                <tr class="align-top">
                                    <td class="py-3 px-4 font-mono font-bold text-primary border-r border-border-default bg-surface tabular-nums">
                                        Jam {{ $jam }}
                                    </td>
                                    @foreach($gridDays as $dayName)
                                        @php $cellList = $gridCells[$jam][$dayName] ?? []; @endphp
                                        <td class="p-2 min-w-[125px] space-y-1.5 {{ $todayHariGrid === $dayName ? 'bg-brand-surface' : '' }}">
                                            @forelse($cellList as $c)
                                                <div class="p-2.5 rounded-xl border border-border-default bg-surface-container-lowest shadow-2xs space-y-1">
                                                    <div class="flex items-start justify-between gap-1">
                                                        <p class="font-bold text-text-main leading-tight">{{ $c->mapel->nama_mapel ?? 'Mapel' }}</p>
                                                        @hasanyrole('admin_tu|waka_kurikulum')
                                                        <button type="button" wire:click="edit({{ $c->id }})" title="Edit" class="text-primary hover:underline text-[10px] font-bold shrink-0">Edit</button>
                                                        @endhasanyrole
                                                    </div>
                                                    <p class="text-[11px] font-semibold text-brand">{{ $c->kelas->nama_kelas ?? '-' }}</p>
                                                    <p class="text-[10px] text-on-surface-variant truncate">{{ $c->guru->nama ?? '-' }}</p>
                                                    <p class="text-[10px] font-mono text-outline tabular-nums">{{ substr((string) $c->waktu_mulai, 0, 5) }}–{{ substr((string) $c->waktu_selesai, 0, 5) }}</p>
                                                </div>
                                            @empty
                                                <div class="h-10 rounded-lg border border-dashed border-border-default/50 flex items-center justify-center text-[10px] text-outline">-</div>
                                            @endforelse
                                        </td>
                                    @endforeach
                                </tr>
                            @endfor
                        </tbody>
                    </table>
                </div>
            @endif
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-surface-container-low border-b border-border-default font-label-sm text-on-surface-variant text-[12px] uppercase tracking-wider">
                            <th class="py-3.5 px-5 font-semibold">Hari / Jam</th>
                            <th class="py-3.5 px-5 font-semibold">Waktu KBM</th>
                            <th class="py-3.5 px-5 font-semibold">Kelas</th>
                            <th class="py-3.5 px-5 font-semibold">Mata Pelajaran</th>
                            <th class="py-3.5 px-5 font-semibold">Guru Pengampu</th>
                            @hasanyrole('admin_tu|waka_kurikulum')
                            <th class="py-3.5 px-5 font-semibold text-right">Aksi</th>
                            @endhasanyrole
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-default/60 font-body-default text-text-main">
                        @forelse ($jadwals as $j)
                            <tr wire:key="jadwal-{{ $j->id }}" class="hover:bg-surface-container-low/70 transition-colors">
                                <td class="py-3.5 px-5">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-xs font-bold bg-primary/10 text-primary uppercase">
                                        {{ $j->hari }} &bull; Jam {{ $j->jam_ke }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-5 font-mono text-xs text-on-surface-variant tabular-nums">
                                    {{ substr($j->waktu_mulai, 0, 5) }} - {{ substr($j->waktu_selesai, 0, 5) }}
                                </td>
                                <td class="py-3.5 px-5 font-semibold text-text-main">
                                    {{ $j->kelas->tingkat ?? '' }} {{ $j->kelas->nama_kelas ?? 'N/A' }}
                                </td>
                                <td class="py-3.5 px-5 font-medium text-text-main">
                                    {{ $j->mapel->nama_mapel ?? 'N/A' }}
                                </td>
                                <td class="py-3.5 px-5 text-on-surface-variant text-xs font-medium">
                                    {{ $j->guru->nama ?? 'N/A' }}
                                </td>
                                @hasanyrole('admin_tu|waka_kurikulum')
                                <td class="py-3.5 px-5 text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <button wire:click="edit({{ $j->id }})" class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center p-2 text-primary hover:bg-primary/10 rounded-lg transition-colors" title="Edit Jadwal" aria-label="Edit jadwal {{ $j->mapel->nama_mapel ?? '' }}">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" /></svg>
                                        </button>
                                        <button wire:click="delete({{ $j->id }})" wire:confirm="Yakin ingin menghapus jadwal ini?" class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center p-2 text-error hover:bg-error/10 rounded-lg transition-colors" title="Hapus Jadwal" aria-label="Hapus jadwal {{ $j->mapel->nama_mapel ?? '' }}">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" /></svg>
                                        </button>
                                    </div>
                                </td>
                                @endhasanyrole
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->hasRole(['admin_tu', 'waka_kurikulum']) ? 6 : 5 }}" class="p-6">
                                    <x-empty-state title="Tidak ada jadwal pelajaran" description="Tidak ada jadwal pelajaran ditemukan untuk filter yang dipilih." />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($jadwals->hasPages() || $jadwals->total() > 0)
                <div class="p-4 border-t border-border-default bg-surface flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <x-pagination-summary :paginator="$jadwals" />
                    @if($jadwals->hasPages())
                        <div>{{ $jadwals->links() }}</div>
                    @endif
                </div>
            @endif
        @endif
    </div>
</div>
