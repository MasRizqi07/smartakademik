<div class="space-y-6">
    <!-- Header Title & Action Bar -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-brand font-display">Rekapitulasi Presensi Bulanan</h1>
            <p class="text-sm text-on-surface-variant mt-1">Laporan tingkat kehadiran siswa per kelas dan matriks harian bulanan.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5 print:hidden">
            <button wire:click="exportCsv" wire:loading.attr="disabled" class="px-4 min-h-[44px] border border-brand/20 bg-brand-surface hover:bg-brand/20 text-brand-dark rounded-xl text-xs font-bold transition-all active:scale-[0.98] flex items-center gap-2 disabled:opacity-60">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
                <span>Export CSV</span>
            </button>
            <button onclick="window.print()" type="button" class="px-4 min-h-[44px] border border-border-default bg-surface-container-lowest hover:bg-surface-container text-text-main rounded-xl text-xs font-bold transition-all active:scale-[0.98] flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" /></svg>
                <span>Cetak Rekap</span>
            </button>
        </div>
    </div>

    <!-- Summary KPI Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-surface-container-lowest p-5 rounded-2xl shadow-card border border-border-default flex items-center justify-between">
            <div>
                <p class="text-xs text-on-surface-variant uppercase font-semibold">Tingkat Hadir</p>
                <p class="text-2xl font-bold text-status-hadir mt-0.5 font-display tabular-nums">{{ $summaryStats['tingkatHadir'] }}</p>
                <p class="text-[11px] {{ $summaryStats['total'] > 0 ? 'text-status-hadir' : 'text-outline' }} font-medium">
                    {{ $summaryStats['total'] > 0 ? 'Berdasarkan data absensi' : 'Belum ada data' }}
                </p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-status-hadir/15 text-status-hadir flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
            </div>
        </div>

        <div class="bg-surface-container-lowest p-5 rounded-2xl shadow-card border border-border-default flex items-center justify-between">
            <div>
                <p class="text-xs text-on-surface-variant uppercase font-semibold">Total Izin</p>
                <p class="text-2xl font-bold text-status-izin mt-0.5 font-display tabular-nums">{{ $summaryStats['izin'] }}</p>
                <p class="text-[11px] text-on-surface-variant">Surat Tercatat</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-status-izin/15 text-status-izin flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>
            </div>
        </div>

        <div class="bg-surface-container-lowest p-5 rounded-2xl shadow-card border border-border-default flex items-center justify-between">
            <div>
                <p class="text-xs text-on-surface-variant uppercase font-semibold">Total Sakit</p>
                <p class="text-2xl font-bold text-status-sakit mt-0.5 font-display tabular-nums">{{ $summaryStats['sakit'] }}</p>
                <p class="text-[11px] text-on-surface-variant">Keterangan Medis</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-status-sakit/15 text-status-sakit flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" /></svg>
            </div>
        </div>

        <div class="bg-surface-container-lowest p-5 rounded-2xl shadow-card border border-border-default flex items-center justify-between">
            <div>
                <p class="text-xs text-on-surface-variant uppercase font-semibold">Tanpa Ket (Alfa)</p>
                <p class="text-2xl font-bold text-status-alfa mt-0.5 font-display tabular-nums">{{ $summaryStats['alfa'] }}</p>
                <p class="text-[11px] text-status-alfa font-medium">Perlu Tindak Lanjut</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-status-alfa/15 text-status-alfa flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" /></svg>
            </div>
        </div>
    </div>

    <!-- Filters & View Mode Switcher -->
    <div class="bg-surface-container-lowest p-5 rounded-2xl shadow-card border border-border-default space-y-4 print:hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-border-default">
            <div class="inline-flex p-1 bg-surface-page rounded-xl border border-border-default gap-1" role="tablist" aria-label="Mode Tampilan Rekap">
                <button
                    type="button"
                    role="tab"
                    aria-selected="{{ $viewMode === 'summary' ? 'true' : 'false' }}"
                    wire:click="$set('viewMode', 'summary')"
                    class="min-h-[44px] px-4 py-2 rounded-lg text-xs font-bold transition-all {{ $viewMode === 'summary' ? 'bg-brand text-white shadow-xs' : 'text-on-surface-variant hover:text-brand' }}"
                >
                    Ringkasan Periode
                </button>
                <button
                    type="button"
                    role="tab"
                    aria-selected="{{ $viewMode === 'matrix' ? 'true' : 'false' }}"
                    wire:click="$set('viewMode', 'matrix')"
                    class="min-h-[44px] px-4 py-2 rounded-lg text-xs font-bold transition-all {{ $viewMode === 'matrix' ? 'bg-brand text-white shadow-xs' : 'text-on-surface-variant hover:text-brand' }}"
                >
                    Matriks Harian (1–31)
                </button>
            </div>

            @if($viewMode === 'matrix')
                <div class="flex items-center gap-2 text-[11px] font-bold">
                    <span class="px-2 py-0.5 rounded bg-status-hadir/15 text-status-hadir">H: Hadir</span>
                    <span class="px-2 py-0.5 rounded bg-status-izin/15 text-status-izin">I: Izin</span>
                    <span class="px-2 py-0.5 rounded bg-status-sakit/15 text-status-sakit">S: Sakit</span>
                    <span class="px-2 py-0.5 rounded bg-status-alfa/15 text-status-alfa">A: Alfa</span>
                </div>
            @endif
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label for="rekap-absensi-search" class="block text-xs font-semibold text-on-surface-variant mb-1">Cari Siswa</label>
                <div class="relative">
                    <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                    <input id="rekap-absensi-search" type="text" wire:model.live.debounce.300ms="search" placeholder="Nama atau NISN..." class="w-full pl-9 pr-4 min-h-[44px] rounded-xl border border-border-default bg-surface-page text-sm focus:ring-2 focus:ring-brand/20 focus:border-brand outline-none">
                </div>
            </div>
            <div>
                <label for="rekap-absensi-kelas" class="block text-xs font-semibold text-on-surface-variant mb-1">Filter Rombel Kelas</label>
                <select id="rekap-absensi-kelas" wire:model.live="selectedKelas" class="w-full min-h-[44px] rounded-xl border border-border-default bg-surface-page px-3 text-sm focus:ring-2 focus:ring-brand/20 focus:border-brand outline-none">
                    <option value="">Semua Kelas</option>
                    @foreach($kelases as $k)
                        <option value="{{ $k->id }}">{{ $k->tingkat }} - {{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
            @if($viewMode === 'matrix')
                <div class="sm:col-span-2">
                    <label for="rekap-absensi-month" class="block text-xs font-semibold text-on-surface-variant mb-1">Bulan Matriks ({{ $matrixMonthLabel }})</label>
                    <input id="rekap-absensi-month" type="month" wire:model.live="matrixMonth" class="w-full min-h-[44px] rounded-xl border border-border-default bg-surface-page px-3 text-sm focus:ring-2 focus:ring-brand/20 focus:border-brand outline-none">
                </div>
            @else
                <div>
                    <label for="rekap-absensi-start" class="block text-xs font-semibold text-on-surface-variant mb-1">Dari Tanggal</label>
                    <input id="rekap-absensi-start" type="date" wire:model.live="startDate" class="w-full min-h-[44px] rounded-xl border border-border-default bg-surface-page px-3 text-sm focus:ring-2 focus:ring-brand/20 focus:border-brand outline-none">
                </div>
                <div>
                    <label for="rekap-absensi-end" class="block text-xs font-semibold text-on-surface-variant mb-1">Sampai Tanggal</label>
                    <input id="rekap-absensi-end" type="date" wire:model.live="endDate" class="w-full min-h-[44px] rounded-xl border border-border-default bg-surface-page px-3 text-sm focus:ring-2 focus:ring-brand/20 focus:border-brand outline-none">
                </div>
            @endif
        </div>
    </div>

    <!-- Data Table / Monthly Matrix Container -->
    <div class="bg-surface-container-lowest rounded-2xl border border-border-default shadow-card flex flex-col overflow-hidden relative">
        <div wire:loading wire:target="search, selectedKelas, startDate, endDate, matrixMonth, viewMode, previousPage, nextPage, gotoPage" role="status" aria-live="polite" class="absolute inset-0 z-20 bg-surface-container-lowest/85 flex items-center justify-center">
            <div class="flex items-center gap-2.5 px-4 py-2.5 rounded-xl bg-surface-container-lowest border border-border-default shadow-card text-xs font-semibold text-text-main">
                <svg class="w-5 h-5 animate-spin text-brand" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                <span>Memuat rekap presensi...</span>
            </div>
        </div>
        @if($viewMode === 'matrix')
            <div class="px-5 py-3.5 bg-surface border-b border-border-default flex items-center justify-between gap-2">
                <h2 class="text-sm font-bold text-text-main font-display">Matriks Kehadiran Harian: {{ $matrixMonthLabel }}</h2>
                <span class="text-xs text-on-surface-variant tabular-nums">{{ $matrixDays }} Hari</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-surface-container-low border-b border-border-default text-on-surface-variant uppercase">
                            <th class="py-2.5 px-4 font-bold sticky left-0 z-10 bg-surface-container-low min-w-[190px] border-r border-border-default">Nama Siswa</th>
                            @for($d = 1; $d <= $matrixDays; $d++)
                                <th class="py-2.5 px-1.5 font-semibold text-center min-w-[28px] tabular-nums">{{ $d }}</th>
                            @endfor
                            <th class="py-2.5 px-4 font-bold text-right border-l border-border-default">% Hadir</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-default text-text-main">
                        @forelse($siswas as $s)
                            @php
                                $stat = $rekapData[$s->id] ?? ['persentase' => 0];
                                $studentDays = $dailyMatrix[$s->id] ?? [];
                            @endphp
                            <tr wire:key="rekap-abs-row-{{ $s->id }}" class="hover:bg-surface-container-low transition-colors">
                                <td class="py-2.5 px-4 sticky left-0 z-10 bg-surface-container-lowest border-r border-border-default">
                                    <p class="font-bold text-text-main truncate max-w-[170px]">{{ $s->nama }}</p>
                                    <p class="text-[10px] text-on-surface-variant font-mono">{{ $s->kelas->nama_kelas ?? '-' }}</p>
                                </td>
                                @for($d = 1; $d <= $matrixDays; $d++)
                                    @php
                                        $cell = $studentDays[$d] ?? null;
                                        $cellCode = match($cell) {
                                            'hadir' => ['H', 'bg-status-hadir/15 text-status-hadir'],
                                            'izin' => ['I', 'bg-status-izin/15 text-status-izin'],
                                            'sakit' => ['S', 'bg-status-sakit/15 text-status-sakit'],
                                            'alfa' => ['A', 'bg-status-alfa/15 text-status-alfa'],
                                            default => ['·', 'text-outline'],
                                        };
                                    @endphp
                                    <td class="py-2 px-1 text-center">
                                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-md text-[10px] font-bold {{ $cellCode[1] }}">{{ $cellCode[0] }}</span>
                                    </td>
                                @endfor
                                <td class="py-2.5 px-4 text-right font-bold tabular-nums border-l border-border-default">{{ $stat['persentase'] }}%</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $matrixDays + 2 }}" class="p-6">
                                    <x-empty-state title="Tidak ada data siswa" description="Tidak ada data rekap presensi ditemukan untuk filter ini." />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-surface-container-low border-b border-border-default text-on-surface-variant text-[12px] uppercase tracking-wider">
                            <th class="py-3 px-5 font-semibold">Nama Siswa &amp; NISN</th>
                            <th class="py-3 px-5 font-semibold">Kelas</th>
                            <th class="py-3 px-4 font-semibold text-center text-status-hadir">Hadir (H)</th>
                            <th class="py-3 px-4 font-semibold text-center text-status-izin">Izin (I)</th>
                            <th class="py-3 px-4 font-semibold text-center text-status-sakit">Sakit (S)</th>
                            <th class="py-3 px-4 font-semibold text-center text-status-alfa">Alfa (A)</th>
                            <th class="py-3 px-5 font-semibold text-right">Persentase Kehadiran</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-default text-text-main">
                        @forelse($siswas as $s)
                            @php
                                $stat = $rekapData[$s->id] ?? ['hadir'=>0,'izin'=>0,'sakit'=>0,'alfa'=>0,'total'=>0,'persentase'=>0];
                                $pct = $stat['persentase'];
                            @endphp
                            <tr wire:key="rekap-abs-row-{{ $s->id }}" class="hover:bg-surface-container-low transition-colors">
                                <td class="py-2.5 px-5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-brand-surface text-brand-dark flex items-center justify-center font-bold text-xs shrink-0">
                                            {{ substr($s->nama, 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-text-main text-sm">{{ $s->nama }}</p>
                                            <p class="text-xs text-on-surface-variant font-mono tabular-nums">NISN: {{ $s->nisn }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-2.5 px-5 font-medium text-xs text-on-surface-variant">
                                    {{ $s->kelas->tingkat ?? '' }} {{ $s->kelas->nama_kelas ?? '-' }}
                                </td>
                                <td class="py-2.5 px-4 text-center font-bold text-status-hadir tabular-nums">{{ $stat['hadir'] }}</td>
                                <td class="py-2.5 px-4 text-center font-bold text-status-izin tabular-nums">{{ $stat['izin'] }}</td>
                                <td class="py-2.5 px-4 text-center font-bold text-status-sakit tabular-nums">{{ $stat['sakit'] }}</td>
                                <td class="py-2.5 px-4 text-center font-bold text-status-alfa tabular-nums">{{ $stat['alfa'] }}</td>
                                <td class="py-2.5 px-5 text-right tabular-nums">
                                    <div class="inline-flex items-center gap-2">
                                        <div class="w-16 bg-surface-container rounded-full h-2 hidden sm:block overflow-hidden">
                                            <div class="h-2 rounded-full {{ $pct >= 85 ? 'bg-status-hadir' : ($pct >= 70 ? 'bg-status-izin' : 'bg-status-alfa') }}" style="width: {{ min(100, $pct) }}%"></div>
                                        </div>
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $pct >= 85 ? 'bg-status-hadir/15 text-status-hadir' : ($pct >= 70 ? 'bg-status-izin/15 text-status-izin' : 'bg-status-alfa/15 text-status-alfa') }}">
                                            {{ $pct }}%
                                        </span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-6">
                                    <x-empty-state title="Tidak ada data rekap presensi" description="Tidak ada data rekap presensi ditemukan untuk filter yang dipilih." />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif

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
