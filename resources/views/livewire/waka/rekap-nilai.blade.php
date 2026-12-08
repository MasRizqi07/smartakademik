<div class="space-y-6">
    <!-- Header Title & Action Bar -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="font-headline-lg text-2xl md:text-3xl font-bold text-primary">Laporan Akademik &amp; Rekapitulasi Nilai</h1>
            <p class="font-body-default text-body-default text-on-surface-variant mt-1">Evaluasi capaian hasil belajar siswa madrasah lintas rombel, mapel, dan analisis KKM.</p>
        </div>
        <div class="flex items-center gap-3">
            <button onclick="window.print()" class="px-5 h-touch-target border border-border-default bg-surface hover:bg-surface-container text-text-main rounded-lg font-label-md text-sm font-semibold shadow-xs transition-all flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" /></svg>
                <span>Cetak Laporan</span>
            </button>
        </div>
    </div>

    <!-- Summary KPI Bento -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-surface-container-lowest p-5 rounded-2xl shadow-card border border-border-default flex items-center justify-between transition-shadow hover:shadow-md">
            <div>
                <p class="text-xs text-on-surface-variant uppercase font-semibold">Rata-rata Madrasah</p>
                <p class="font-headline-lg text-2xl font-bold text-primary mt-0.5">{{ $kpiRataRata }}</p>
                <p class="text-[11px] {{ $kpiRataRata !== '-' ? 'text-status-hadir' : 'text-outline' }} font-semibold">
                    {{ $kpiAvgSubtext }}
                </p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-primary/10 text-primary flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" /></svg>
            </div>
        </div>

        <div class="bg-surface-container-lowest p-5 rounded-2xl shadow-card border border-border-default flex items-center justify-between transition-shadow hover:shadow-md">
            <div>
                <p class="text-xs text-on-surface-variant uppercase font-semibold">Ketuntasan Klasikal</p>
                <p class="font-headline-lg text-2xl font-bold text-status-hadir mt-0.5">{{ $kpiKetuntasan }}</p>
                <p class="text-[11px] {{ $kpiKetuntasan !== '-' ? 'text-status-hadir' : 'text-outline' }} font-medium">
                    {{ $kpiKetuntasan !== '-' ? "Nilai \u{2265} {$kkm}" : 'Belum ada data' }}
                </p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-status-hadir/15 text-status-hadir flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
            </div>
        </div>

        <div class="bg-surface-container-lowest p-5 rounded-2xl shadow-card border border-border-default flex items-center justify-between transition-shadow hover:shadow-md">
            <div>
                <p class="text-xs text-on-surface-variant uppercase font-semibold">Perlu Remedial</p>
                <p class="font-headline-lg text-2xl font-bold text-status-alfa mt-0.5">{{ $kpiRemedial }}</p>
                <p class="text-[11px] text-on-surface-variant">
                    {{ $kpiRemedial !== '-' ? "Nilai < {$kkm}" : 'Belum ada data' }}
                </p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-status-alfa/15 text-status-alfa flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" /></svg>
            </div>
        </div>

        <div class="bg-surface-container-lowest p-5 rounded-2xl shadow-card border border-border-default flex items-center justify-between transition-shadow hover:shadow-md">
            <div>
                <p class="text-xs text-on-surface-variant uppercase font-semibold">Total Nilai Terekam</p>
                <p class="font-headline-lg text-2xl font-bold text-text-main mt-0.5">{{ $kpiTotal }}</p>
                <p class="text-[11px] text-on-surface-variant">Penilaian Formatif</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-secondary-container text-on-secondary-container flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>
            </div>
        </div>
    </div>

    <!-- Filters Bar -->
    <div class="bg-surface-container-lowest p-5 rounded-2xl shadow-card border border-border-default grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <div>
            <label for="rekap-nilai-search" class="block text-xs font-semibold text-on-surface-variant mb-1">Cari Siswa</label>
            <div class="relative">
                <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                <input id="rekap-nilai-search" type="text" wire:model.live.debounce.300ms="search" placeholder="Nama atau NISN..." class="w-full pl-9 pr-4 min-h-[44px] rounded-lg border border-border-default bg-surface text-sm focus:ring-2 focus:ring-primary focus:border-transparent">
            </div>
        </div>
        <div>
            <label for="rekap-nilai-kelas" class="block text-xs font-semibold text-on-surface-variant mb-1">Filter Kelas</label>
            <select id="rekap-nilai-kelas" wire:model.live="selectedKelas" class="w-full min-h-[44px] rounded-lg border border-border-default bg-surface text-sm focus:ring-2 focus:ring-primary focus:border-transparent">
                <option value="">Semua Rombel</option>
                @foreach($kelases as $k)
                    <option value="{{ $k->id }}">{{ $k->tingkat }} - {{ $k->nama_kelas }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="rekap-nilai-mapel" class="block text-xs font-semibold text-on-surface-variant mb-1">Mata Pelajaran</label>
            <select id="rekap-nilai-mapel" wire:model.live="selectedMapel" class="w-full min-h-[44px] rounded-lg border border-border-default bg-surface text-sm focus:ring-2 focus:ring-primary focus:border-transparent">
                <option value="">Semua Mapel</option>
                @foreach($mapels as $m)
                    <option value="{{ $m->id }}">{{ $m->kode_mapel }} - {{ $m->nama_mapel }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="rekap-nilai-start" class="block text-xs font-semibold text-on-surface-variant mb-1">Tanggal Mulai</label>
            <input id="rekap-nilai-start" type="date" wire:model.live="startDate" class="w-full px-3 min-h-[44px] rounded-lg border border-border-default bg-surface text-sm focus:ring-2 focus:ring-primary focus:border-transparent">
        </div>
        <div>
            <label for="rekap-nilai-end" class="block text-xs font-semibold text-on-surface-variant mb-1">Tanggal Akhir</label>
            <input id="rekap-nilai-end" type="date" wire:model.live="endDate" class="w-full px-3 min-h-[44px] rounded-lg border border-border-default bg-surface text-sm focus:ring-2 focus:ring-primary focus:border-transparent">
        </div>
    </div>

    <!-- Data Table Container -->
    <div class="bg-surface-container-lowest rounded-xl border border-border-default shadow-card flex flex-col overflow-hidden relative">
        <div wire:loading wire:target="search, selectedKelas, selectedMapel, startDate, endDate, previousPage, nextPage, gotoPage" role="status" aria-live="polite" class="absolute inset-0 z-20 bg-surface-container-lowest/85 flex items-center justify-center">
            <div class="flex items-center gap-2.5 px-4 py-2.5 rounded-xl bg-surface-container-lowest border border-border-default shadow-card text-xs font-semibold text-text-main">
                <svg class="w-5 h-5 animate-spin text-brand" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                <span>Memuat rekap nilai...</span>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-surface-container-low border-b border-border-default font-label-sm text-on-surface-variant text-[12px] uppercase tracking-wider">
                        <th class="py-3.5 px-5 font-semibold">Nama Siswa &amp; NISN</th>
                        <th class="py-3.5 px-5 font-semibold">Kelas</th>
                        <th class="py-3.5 px-4 font-semibold text-center">Rata-rata Tugas</th>
                        <th class="py-3.5 px-4 font-semibold text-center">Rata-rata UH</th>
                        <th class="py-3.5 px-4 font-semibold text-center">Nilai PTS</th>
                        <th class="py-3.5 px-4 font-semibold text-center">Nilai PAS</th>
                        <th class="py-3.5 px-5 font-semibold text-right">Rata-rata Akhir</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-default/60 font-body-default text-text-main">
                    @forelse($siswas as $s)
                        @php $n = $rekapNilai[$s->id] ?? ['tugas'=>'-','uh'=>'-','pts'=>'-','pas'=>'-','rata_rata'=>'-']; @endphp
                        <tr wire:key="rekap-nilai-{{ $s->id }}" class="hover:bg-surface-container-low transition-colors">
                            <td class="py-3.5 px-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-secondary-container text-on-secondary-container flex items-center justify-center font-bold text-xs shrink-0">
                                        {{ substr($s->nama, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-text-main text-sm">{{ $s->nama }}</p>
                                        <p class="text-xs text-on-surface-variant font-mono">NISN: {{ $s->nisn }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-5 font-medium text-xs">
                                {{ $s->kelas->tingkat ?? '' }} {{ $s->kelas->nama_kelas ?? '-' }}
                            </td>
                            <td class="py-3.5 px-4 text-center font-mono font-bold text-xs text-on-surface-variant">{{ $n['tugas'] }}</td>
                            <td class="py-3.5 px-4 text-center font-mono font-bold text-xs text-on-surface-variant">{{ $n['uh'] }}</td>
                            <td class="py-3.5 px-4 text-center font-mono font-bold text-xs text-on-surface-variant">{{ $n['pts'] }}</td>
                            <td class="py-3.5 px-4 text-center font-mono font-bold text-xs text-on-surface-variant">{{ $n['pas'] }}</td>
                            <td class="py-3.5 px-5 text-right">
                                @php
                                    $isNumeric = is_numeric($n['rata_rata']);
                                    $val = $isNumeric ? (float)$n['rata_rata'] : null;
                                @endphp
                                    @if($isNumeric)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold tabular-nums {{ $val >= $kkmDefault ? 'bg-status-hadir/15 text-status-hadir border border-status-hadir/30' : 'bg-status-alfa/15 text-status-alfa border border-status-alfa/30' }}">
                                            <span>{{ $val }}</span>
                                            <span>&bull;</span>
                                            <span class="text-[10px] uppercase">{{ $val >= $kkmDefault ? 'Tuntas' : 'Remedi' }}</span>
                                        </span>
                                    @else
                                        <span class="text-xs text-outline italic">Belum Ada</span>
                                    @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-6">
                                <x-empty-state title="Tidak ada data rekap nilai" description="Tidak ada data rekap nilai formatif ditemukan untuk filter yang dipilih." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($siswas->hasPages() || $siswas->total() > 0)
            <div class="p-4 border-t border-border-default bg-surface flex flex-col sm:flex-row sm:items-center justify-between gap-3 print:hidden">
                <x-pagination-summary :paginator="$siswas" />
                @if($siswas->hasPages())
                    <div>{{ $siswas->links() }}</div>
                @endif
            </div>
        @endif
    </div>
</div>
