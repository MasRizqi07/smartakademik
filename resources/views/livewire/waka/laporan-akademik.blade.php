<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-text-main tracking-tight font-display">Laporan &amp; Analitik Akademik</h1>
            <p class="text-sm text-on-surface-variant mt-1">Monitoring performa kehadiran siswa, tren mingguan, ketuntasan KKM, dan capaian mata pelajaran.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5 print:hidden">
            <button wire:click="exportCsv" wire:loading.attr="disabled" class="inline-flex items-center gap-2 px-4 min-h-[44px] py-2 bg-brand text-white font-bold text-xs rounded-xl shadow-xs hover:bg-brand-hover transition-all active:scale-[0.98] disabled:opacity-60">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
                <span>Unduh CSV / Excel</span>
            </button>
            <button onclick="window.print()" type="button" class="inline-flex items-center gap-2 px-4 min-h-[44px] py-2 bg-surface-container-lowest border border-border-default text-text-main font-bold text-xs rounded-xl hover:bg-surface-container transition-all active:scale-[0.98]">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" /></svg>
                <span>Cetak Laporan</span>
            </button>
        </div>
    </div>

    <!-- 4 KPI Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-surface-container-lowest rounded-2xl p-5 border border-border-default shadow-card flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-on-surface-variant uppercase tracking-wider">Total Siswa Aktif</span>
                <div class="w-9 h-9 rounded-xl bg-brand-surface text-brand-dark flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-3xl font-extrabold text-text-main font-display tabular-nums">{{ $totalSiswa }}</div>
                <div class="text-xs text-brand font-semibold mt-1 tabular-nums">Tersebar di {{ $totalKelas }} Rombel Kelas</div>
            </div>
        </div>

        <div class="bg-surface-container-lowest rounded-2xl p-5 border border-border-default shadow-card flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-on-surface-variant uppercase tracking-wider">Rata-rata Presensi</span>
                <div class="w-9 h-9 rounded-xl bg-status-hadir/15 text-status-hadir flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-3xl font-extrabold text-text-main font-display tabular-nums">{{ $overallAttendanceRate !== null ? $overallAttendanceRate . '%' : '-' }}</div>
                <div class="text-xs font-semibold mt-1 {{ $overallAttendanceRate !== null ? ($overallAttendanceRate >= 95 ? 'text-status-hadir' : 'text-status-izin') : 'text-on-surface-variant' }}">
                    @if($overallAttendanceRate === null)
                        Belum Ada Data Presensi
                    @elseif($overallAttendanceRate >= 95)
                        Status Sangat Baik (Target &ge;95%)
                    @else
                        Perlu Perhatian (Target &ge;95%)
                    @endif
                </div>
            </div>
        </div>

        <div class="bg-surface-container-lowest rounded-2xl p-5 border border-border-default shadow-card flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-on-surface-variant uppercase tracking-wider">Rata-rata Formatif</span>
                <div class="w-9 h-9 rounded-xl bg-status-sakit/15 text-status-sakit flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" /></svg>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-3xl font-extrabold text-text-main font-display tabular-nums">{{ $overallAvgGrade !== null ? $overallAvgGrade : '-' }}</div>
                <div class="text-xs text-on-surface-variant font-medium mt-1 tabular-nums">
                    {{ $overallAvgGrade !== null ? "Standar KKM Madrasah: {$kkmDefault}" : 'Belum Ada Data Nilai' }}
                </div>
            </div>
        </div>

        <div class="bg-surface-container-lowest rounded-2xl p-5 border border-border-default shadow-card flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-on-surface-variant uppercase tracking-wider">Mapel Aktif</span>
                <div class="w-9 h-9 rounded-xl bg-status-izin/15 text-status-izin flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" /></svg>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-3xl font-extrabold text-text-main font-display tabular-nums">{{ $totalMapel }}</div>
                <div class="text-xs text-on-surface-variant font-medium mt-1 tabular-nums">Tahun Ajaran {{ $tahunAjaran }}</div>
            </div>
        </div>
    </div>

    <!-- Filter Control Bar -->
    <div class="bg-surface-container-lowest p-4 rounded-2xl border border-border-default shadow-xs flex flex-wrap items-center justify-between gap-4 print:hidden">
        <div class="flex items-center gap-2">
            <span class="text-xs font-bold text-on-surface-variant">Tingkat:</span>
            <div class="flex items-center gap-1 bg-surface-page p-1 rounded-xl border border-border-default">
                @foreach(['Semua', 'X', 'XI', 'XII'] as $tkt)
                    <button type="button" wire:key="tkt-{{ $tkt }}" aria-pressed="{{ $selectedTingkat === $tkt ? 'true' : 'false' }}" wire:click="$set('selectedTingkat', '{{ $tkt }}')" class="min-h-[44px] px-3.5 py-2 rounded-lg text-xs font-semibold transition-colors {{ $selectedTingkat === $tkt ? 'bg-brand text-white shadow-xs' : 'text-on-surface-variant hover:text-brand' }}">
                        {{ $tkt }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <div class="flex items-center gap-2">
                <label for="laporan-kelas" class="text-xs font-semibold text-on-surface-variant">Kelas:</label>
                <select id="laporan-kelas" wire:model.live="selectedKelasId" class="min-h-[44px] text-xs font-medium py-1.5 pl-3 pr-9 rounded-xl border border-border-default bg-surface-page focus:ring-2 focus:ring-brand/20 focus:border-brand outline-none">
                    <option value="Semua">Semua Kelas</option>
                    @foreach($allKelasOptions as $klsOpt)
                        <option value="{{ $klsOpt->id }}">{{ $klsOpt->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2">
                <label for="laporan-mapel" class="text-xs font-semibold text-on-surface-variant">Mapel:</label>
                <select id="laporan-mapel" wire:model.live="selectedMapelId" class="min-h-[44px] text-xs font-medium py-1.5 pl-3 pr-9 rounded-xl border border-border-default bg-surface-page focus:ring-2 focus:ring-brand/20 focus:border-brand outline-none">
                    <option value="Semua">Semua Mapel</option>
                    @foreach($mapels as $mpl)
                        <option value="{{ $mpl->id }}">{{ $mpl->nama_mapel }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2">
                <label for="laporan-semester" class="text-xs font-semibold text-on-surface-variant">Semester:</label>
                <select id="laporan-semester" wire:model.live="selectedSemester" class="min-h-[44px] text-xs font-medium py-1.5 pl-3 pr-9 rounded-xl border border-border-default bg-surface-page focus:ring-2 focus:ring-brand/20 focus:border-brand outline-none">
                    <option value="Ganjil">Semester Ganjil</option>
                    <option value="Genap">Semester Genap</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <label for="laporan-start" class="text-xs font-semibold text-on-surface-variant">Rentang:</label>
                <input id="laporan-start" type="date" wire:model.live="startDate" class="min-h-[44px] text-xs font-medium py-1.5 px-2.5 rounded-xl border border-border-default bg-surface-page focus:ring-2 focus:ring-brand/20 focus:border-brand outline-none">
                <span class="text-xs text-on-surface-variant">-</span>
                <input id="laporan-end" type="date" wire:model.live="endDate" aria-label="Tanggal Akhir" class="min-h-[44px] text-xs font-medium py-1.5 px-2.5 rounded-xl border border-border-default bg-surface-page focus:ring-2 focus:ring-brand/20 focus:border-brand outline-none">
            </div>
        </div>
    </div>

    <!-- 6-Week Stacked Attendance Trend & Attention Required Widget -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- 6-Week Stacked Chart (8 Cols) -->
        <section class="lg:col-span-8 bg-surface-container-lowest rounded-2xl border border-border-default shadow-card p-5 sm:p-6 space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold text-text-main font-display">Tren Kehadiran 6 Minggu Terakhir</h2>
                    <p class="text-xs text-on-surface-variant">Komposisi status Hadir, Izin, Sakit, dan Alfa berbasis data historis mingguan.</p>
                </div>
                <div class="flex flex-wrap items-center gap-3 text-[11px] font-bold">
                    <span class="inline-flex items-center gap-1.5 text-status-hadir"><span class="w-2.5 h-2.5 rounded-sm bg-status-hadir"></span>Hadir</span>
                    <span class="inline-flex items-center gap-1.5 text-status-izin"><span class="w-2.5 h-2.5 rounded-sm bg-status-izin"></span>Izin</span>
                    <span class="inline-flex items-center gap-1.5 text-status-sakit"><span class="w-2.5 h-2.5 rounded-sm bg-status-sakit"></span>Sakit</span>
                    <span class="inline-flex items-center gap-1.5 text-status-alfa"><span class="w-2.5 h-2.5 rounded-sm bg-status-alfa"></span>Alfa</span>
                </div>
            </div>

            @if($hasTrendData)
                <div class="grid grid-cols-6 gap-2 sm:gap-4 items-end h-48 pt-4 border-b border-border-default pb-2">
                    @foreach($weeklyTrend as $wBucket)
                        <div class="flex flex-col items-center gap-2 h-full justify-end">
                            <span class="text-[11px] font-bold tabular-nums {{ $wBucket['total'] > 0 ? 'text-text-main' : 'text-outline' }}">
                                {{ $wBucket['total'] > 0 ? $wBucket['hadir_pct'].'%' : '-' }}
                            </span>
                            <div class="w-full max-w-[44px] h-32 bg-surface-container rounded-lg overflow-hidden flex flex-col justify-end border border-border-default">
                                @if($wBucket['total'] > 0)
                                    @if($wBucket['alfa_pct'] > 0)
                                        <div class="bg-status-alfa chart-bar-fill" style="height: {{ $wBucket['alfa_pct'] }}%" title="Alfa: {{ $wBucket['alfa'] }}"></div>
                                    @endif
                                    @if($wBucket['sakit_pct'] > 0)
                                        <div class="bg-status-sakit chart-bar-fill" style="height: {{ $wBucket['sakit_pct'] }}%" title="Sakit: {{ $wBucket['sakit'] }}"></div>
                                    @endif
                                    @if($wBucket['izin_pct'] > 0)
                                        <div class="bg-status-izin chart-bar-fill" style="height: {{ $wBucket['izin_pct'] }}%" title="Izin: {{ $wBucket['izin'] }}"></div>
                                    @endif
                                    @if($wBucket['hadir_pct'] > 0)
                                        <div class="bg-status-hadir chart-bar-fill" style="height: {{ $wBucket['hadir_pct'] }}%" title="Hadir: {{ $wBucket['hadir'] }}"></div>
                                    @endif
                                @endif
                            </div>
                            <span class="text-[10px] font-semibold text-on-surface-variant tabular-nums text-center">{{ $wBucket['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <x-empty-state title="Belum ada tren 6 minggu" description="Catatan presensi dalam 6 minggu terakhir belum tersedia untuk divisualisasikan." />
            @endif
        </section>

        <!-- Attention Required Highlight Widget (4 Cols) -->
        <section class="lg:col-span-4 bg-surface-container-lowest rounded-2xl border border-border-default shadow-card p-5 sm:p-6 flex flex-col justify-between gap-4">
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-bold text-text-main font-display">Perlu Perhatian</h2>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-status-alfa/15 text-status-alfa tabular-nums">
                        {{ count($attentionClasses) }} Rombel
                    </span>
                </div>

                @forelse($attentionClasses as $att)
                    <div class="p-3.5 rounded-xl bg-surface-page border border-border-default flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-text-main truncate">{{ $att['nama_kelas'] }}</p>
                            <p class="text-[11px] text-on-surface-variant tabular-nums">
                                Kehadiran: <strong>{{ $att['rate_hadir'] !== null ? $att['rate_hadir'].'%' : '-' }}</strong>
                                &bull; Rerata: <strong>{{ $att['avg_nilai'] ?? '-' }}</strong>
                            </p>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase shrink-0 {{ $att['status_ketuntasan'] === 'Perlu Remedial' ? 'bg-status-alfa/15 text-status-alfa' : 'bg-status-izin/15 text-status-izin' }}">
                            {{ $att['status_ketuntasan'] === 'Perlu Remedial' ? 'Remedial' : 'Kehadiran <90%' }}
                        </span>
                    </div>
                @empty
                    <div class="p-5 rounded-xl bg-brand-surface border border-brand/20 text-center space-y-1">
                        <p class="text-xs font-bold text-brand-dark">Semua Rombel Terkendali</p>
                        <p class="text-[11px] text-on-surface-variant">Belum ditemukan kelas dengan tingkat kehadiran &lt;90% atau rerata di bawah KKM {{ $kkmDefault }}.</p>
                    </div>
                @endforelse
            </div>

            <a href="{{ route('waka.rekap-absensi') }}" wire:navigate class="min-h-[44px] px-4 py-2 rounded-xl border border-border-default bg-surface text-xs font-bold text-brand hover:bg-brand-surface transition-colors flex items-center justify-center">
                Lihat Detail Presensi Rombel
            </a>
        </section>
    </div>

    <!-- Per-Subject (Mapel) Breakdown -->
    @if(count($subjectBreakdown) > 0)
        <section class="bg-surface-container-lowest rounded-2xl border border-border-default shadow-card p-5 sm:p-6 space-y-4">
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-base font-bold text-text-main font-display">Capaian Rata-rata &amp; Ketuntasan per Mata Pelajaran (KKM {{ $kkmDefault }})</h2>
                <span class="text-xs text-on-surface-variant tabular-nums">{{ count($subjectBreakdown) }} Mapel</span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($subjectBreakdown as $sb)
                    <div class="p-4 rounded-xl bg-surface-page border border-border-default space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <span class="text-[10px] font-mono font-bold text-brand uppercase">{{ $sb['kode'] }}</span>
                                <p class="text-sm font-bold text-text-main truncate">{{ $sb['nama'] }}</p>
                            </div>
                            <span class="text-base font-extrabold font-display tabular-nums {{ $sb['avg'] >= $kkmDefault ? 'text-status-hadir' : 'text-status-alfa' }}">{{ $sb['avg'] }}</span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-surface-container overflow-hidden">
                            <div class="h-full rounded-full chart-bar-fill {{ $sb['tuntas_pct'] >= 75 ? 'bg-status-hadir' : 'bg-status-izin' }}" style="width: {{ min(100, $sb['tuntas_pct']) }}%"></div>
                        </div>
                        <div class="flex justify-between text-[11px] text-on-surface-variant tabular-nums">
                            <span>Ketuntasan: <strong class="text-text-main">{{ $sb['tuntas_pct'] }}%</strong></span>
                            <span>{{ $sb['total'] }} Nilai</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Main Table: Analisis Performa Kelas -->
    <div class="bg-surface-container-lowest rounded-2xl border border-border-default shadow-card overflow-hidden">
        <div class="p-5 border-b border-border-default bg-surface flex items-center justify-between">
            <h2 class="text-base font-bold text-text-main font-display">Matriks Capaian Akademik &amp; Presensi per Rombel</h2>
            <span class="text-xs text-on-surface-variant tabular-nums">Menampilkan {{ count($classReports) }} Kelas</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead>
                    <tr class="bg-surface-container-low border-b border-border-default text-[11px] font-bold text-on-surface-variant uppercase tracking-wider">
                        <th class="py-3 px-5">Rombel Kelas</th>
                        <th class="py-3 px-4">Tingkat</th>
                        <th class="py-3 px-4">Jumlah Siswa</th>
                        <th class="py-3 px-5">Tingkat Kehadiran (%)</th>
                        <th class="py-3 px-5">Rerata Formatif TP</th>
                        <th class="py-3 px-5 text-center">Status Ketuntasan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-default text-text-main">
                    @forelse($classReports as $report)
                        <tr class="hover:bg-surface-container-low transition-colors">
                            <td class="py-3.5 px-5 font-bold text-text-main">
                                {{ $report['nama_kelas'] }}
                            </td>
                            <td class="py-3.5 px-4 text-xs font-semibold text-on-surface-variant">
                                Kelas {{ $report['tingkat'] }}
                            </td>
                            <td class="py-3.5 px-4 text-xs text-on-surface-variant tabular-nums">
                                {{ $report['siswa_count'] }} Siswa
                            </td>
                            <td class="py-3.5 px-5 tabular-nums">
                                @if($report['rate_hadir'] !== null)
                                    <div class="flex items-center gap-3">
                                        <div class="w-24 bg-surface-container rounded-full h-2 overflow-hidden">
                                            <div class="bg-status-hadir h-full" style="width: {{ min(100, $report['rate_hadir']) }}%"></div>
                                        </div>
                                        <span class="text-xs font-bold text-text-main">{{ $report['rate_hadir'] }}%</span>
                                    </div>
                                @else
                                    <span class="text-xs text-on-surface-variant italic">Belum ada presensi</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-5 font-bold tabular-nums">
                                @if($report['avg_nilai'] !== null)
                                    <span class="{{ $report['avg_nilai'] >= $kkmDefault ? 'text-brand' : 'text-status-izin' }}">
                                        {{ $report['avg_nilai'] }}
                                    </span>
                                @else
                                    <span class="text-xs text-on-surface-variant italic font-normal">-</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-5 text-center">
                                @if($report['status_ketuntasan'] === 'Tuntas')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-status-hadir/15 text-status-hadir border border-status-hadir/20">
                                        <span>Tuntas &ge; KKM</span>
                                    </span>
                                @elseif($report['status_ketuntasan'] === 'Perlu Remedial')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-status-izin/15 text-status-izin border border-status-izin/20">
                                        <span>Perlu Remedial</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium text-on-surface-variant bg-surface-container border border-border-default">
                                        <span>Belum Ada Data</span>
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-6">
                                <x-empty-state title="Tidak ada data kelas" description="Tidak ada data kelas yang cocok dengan filter yang dipilih." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
