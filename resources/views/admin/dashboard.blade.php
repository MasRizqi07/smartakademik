<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full gap-2 min-w-0">
            <div class="flex items-center gap-3 min-w-0">
                <span class="font-headline-md text-headline-md text-primary font-extrabold truncate">Portal Akademik Admin</span>
                <span class="text-border-default hidden sm:inline">&bull;</span>
                <span class="text-xs font-semibold bg-primary/10 text-primary px-3 py-1 rounded-full hidden sm:inline">Admin TU</span>
            </div>
            <div class="flex items-center gap-2 shrink-0 hidden sm:flex">
                <span class="text-xs text-on-surface-variant font-medium">{{ now()->translatedFormat('l, d F Y') }}</span>
            </div>
        </div>
    </x-slot>

    <!-- Welcome Header -->
    <section class="flex flex-col gap-1">
        <h1 class="font-headline-lg text-2xl md:text-3xl font-bold text-text-main">
            Selamat Datang, {{ auth()->user()->name }}
        </h1>
        <p class="font-body-default text-body-default text-on-surface-variant">
            Berikut adalah ringkasan operasional dan aktivitas akademik madrasah hari ini.
        </p>
    </section>

    <!-- Bento Grid Stats -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Active Classes -->
        <div class="bg-surface-container-lowest p-5 rounded-xl shadow-card border border-border-default flex flex-col gap-2 transition-shadow hover:shadow-md">
            <div class="flex items-center gap-2 text-primary">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" /></svg>
                <span class="font-label-sm uppercase tracking-wider text-on-surface-variant">Kelas Aktif</span>
            </div>
            <div class="font-headline-lg text-3xl font-bold text-text-main mt-1 tabular-nums">
                {{ \App\Models\Kelas::count() }}
            </div>
            <span class="text-[11px] text-on-surface-variant">Tingkat X, XI, dan XII</span>
        </div>

        <!-- Total Students -->
        <div class="bg-surface-container-lowest p-5 rounded-xl shadow-card border border-border-default flex flex-col gap-2 transition-shadow hover:shadow-md">
            <div class="flex items-center gap-2 text-secondary">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>
                <span class="font-label-sm uppercase tracking-wider text-on-surface-variant">Total Siswa</span>
            </div>
            <div class="font-headline-lg text-3xl font-bold text-text-main mt-1 tabular-nums">
                {{ \App\Models\Siswa::count() }}
            </div>
            <span class="text-[11px] text-status-hadir font-medium">Terdaftar pada Basis Data</span>
        </div>

        <!-- Attendance Rate -->
        <div class="bg-surface-container-lowest p-5 rounded-xl shadow-card border border-border-default flex flex-col gap-2 transition-shadow hover:shadow-md">
            <div class="flex items-center gap-2 text-status-hadir">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                <span class="font-label-sm uppercase tracking-wider text-on-surface-variant">Rata-rata Kehadiran</span>
            </div>
            @php
                [$semStart, $semEnd] = \App\Models\PengaturanAkademik::activeSemesterWindow();
                $adminAbsBase = \App\Models\Absensi::query()
                    ->when($semStart, fn ($q) => $q->whereDate('tanggal', '>=', $semStart))
                    ->when($semEnd, fn ($q) => $q->whereDate('tanggal', '<=', $semEnd));
                $adminTotalAbs = (clone $adminAbsBase)->count();
                $adminHadirAbs = $adminTotalAbs > 0 ? (clone $adminAbsBase)->where('status', 'hadir')->count() : 0;
                $adminRateKehadiran = $adminTotalAbs > 0 ? number_format(($adminHadirAbs / $adminTotalAbs) * 100, 1) . '%' : '-';
            @endphp
            <div class="font-headline-lg text-3xl font-bold text-text-main mt-1 tabular-nums">
                {{ $adminRateKehadiran }}
            </div>
            <span class="text-[11px] {{ $adminTotalAbs > 0 ? 'text-status-hadir' : 'text-outline' }} font-medium">
                {{ $adminTotalAbs > 0 ? 'Berdasarkan data presensi madrasah' : 'Belum ada data' }}
            </span>
        </div>

        <!-- Mapel Count -->
        <div class="bg-surface-container-lowest p-5 rounded-xl shadow-card border border-border-default flex flex-col gap-2 transition-shadow hover:shadow-md">
            <div class="flex items-center gap-2 text-status-izin">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" /></svg>
                <span class="font-label-sm uppercase tracking-wider text-on-surface-variant">Mata Pelajaran</span>
            </div>
            <div class="font-headline-lg text-3xl font-bold text-text-main mt-1 tabular-nums">
                {{ \App\Models\Mapel::count() }} Mapel
            </div>
            <span class="text-[11px] text-on-surface-variant">Mata Pelajaran Aktif</span>
        </div>
    </section>

    <!-- Main Layout: Today's Schedule Table + Recent Audit Activity Panel -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Schedule Table (2 Cols) -->
        <section class="lg:col-span-2 bg-surface-container-lowest rounded-xl shadow-card border border-border-default flex flex-col overflow-hidden">
            <div class="p-5 border-b border-border-default bg-surface flex justify-between items-center">
                <h3 class="font-headline-md text-base font-bold text-text-main flex items-center gap-2">
                    <svg class="w-5 h-5 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                    <span>Jadwal Mengajar Hari Ini</span>
                </h3>
                <a href="{{ route('admin.jadwal') }}" wire:navigate class="text-primary font-label-md text-xs font-semibold hover:underline flex items-center gap-1 min-h-[44px]">
                    <span>Lihat Semua</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-surface-container-low text-on-surface-variant font-label-sm text-xs uppercase border-b border-border-default">
                            <th class="py-3 px-5 font-semibold">Waktu</th>
                            <th class="py-3 px-5 font-semibold">Mata Pelajaran</th>
                            <th class="py-3 px-5 font-semibold">Kelas</th>
                            <th class="py-3 px-5 font-semibold">Pengajar</th>
                            <th class="py-3 px-5 font-semibold text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-default">
                        @php
                            $schedules = $schedules ?? \App\Models\JadwalPelajaran::with(['kelas', 'mapel', 'guru'])->hariIni()->orderBy('jam_ke')->take(5)->get();
                        @endphp

        @forelse($schedules as $j)
                            @php
                                $sess = $j->sessionStatus();
                                $sessBadge = match($sess['key']) {
                                    'berlangsung' => 'bg-status-hadir/15 text-status-hadir border border-status-hadir/30',
                                    'selesai' => 'bg-surface-container text-on-surface-variant border border-border-default',
                                    default => 'bg-primary/10 text-primary border border-primary/20',
                                };
                            @endphp
                            <tr class="hover:bg-surface-container-low transition-colors">
                                <td class="py-3 px-5 text-on-surface-variant font-mono text-xs tabular-nums">{{ substr((string) ($j->waktu_mulai ?? '-'), 0, 5) }} - {{ substr((string) ($j->waktu_selesai ?? '-'), 0, 5) }}</td>
                                <td class="py-3 px-5 font-semibold text-text-main">{{ $j->mapel->nama_mapel ?? '-' }}</td>
                                <td class="py-3 px-5 text-text-main">{{ $j->kelas->nama_kelas ?? '-' }}</td>
                                <td class="py-3 px-5 text-on-surface-variant text-xs">{{ $j->guru->nama ?? '-' }}</td>
                                <td class="py-3 px-5 text-right">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $sessBadge }}">
                                        @if($sess['key'] === 'berlangsung')
                                            <span class="w-1.5 h-1.5 rounded-full bg-status-hadir"></span>
                                        @endif
                                        <span>{{ $sess['label'] }}</span>
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 px-5 text-center text-on-surface-variant text-sm">
                                    Belum ada jadwal pelajaran hari ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Recent Activity Feed (Real AuditLog) -->
        <section class="bg-surface-container-lowest rounded-xl shadow-card border border-border-default flex flex-col h-full overflow-hidden">
            <div class="p-5 border-b border-border-default bg-surface">
                <h3 class="font-headline-md text-base font-bold text-text-main flex items-center gap-2">
                    <svg class="w-5 h-5 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                    <span>Aktivitas Audit Terkini</span>
                </h3>
            </div>
            <div class="p-5 flex-1 overflow-y-auto">
                @php
                    $recentLogs = \App\Models\AuditLog::latest('created_at')->take(5)->get();
                @endphp
                <ul class="flex flex-col gap-4 relative">
                    @forelse($recentLogs as $log)
                        <li class="flex gap-3 text-xs">
                            <div class="w-6 h-6 rounded-full bg-primary/15 text-primary flex items-center justify-center shrink-0 border border-primary/30">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                            </div>
                            <div class="flex flex-col min-w-0">
                                <p class="font-body-default text-text-main font-semibold truncate">{{ $log->action }}</p>
                                <span class="text-[11px] text-on-surface-variant mt-0.5">{{ $log->created_at ? $log->created_at->diffForHumans() : '-' }}</span>
                            </div>
                        </li>
                    @empty
                        <li class="text-xs text-on-surface-variant text-center py-4">
                            Belum ada aktivitas tercatat.
                        </li>
                    @endforelse
                </ul>
            </div>
        </section>
    </div>

    <!-- Master Data Management Cards -->
    <section class="flex flex-col gap-4 pt-2">
        <h3 class="font-headline-md text-lg font-bold text-text-main flex items-center gap-2">
            <svg class="w-5 h-5 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" /></svg>
            <span>Akses Cepat Modul Master Data</span>
        </h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ route('admin.siswa') }}" wire:navigate class="bg-surface-container-lowest p-5 rounded-xl border border-border-default shadow-card hover:border-primary transition-all group flex items-center gap-3.5 hover:shadow-md">
                <div class="w-11 h-11 rounded-lg bg-primary-container/10 text-primary flex items-center justify-center group-hover:bg-primary group-hover:text-on-primary transition-colors shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>
                </div>
                <div>
                    <h4 class="font-headline-md text-sm font-bold text-text-main group-hover:text-primary transition-colors">Data Siswa</h4>
                    <p class="text-xs text-on-surface-variant">NISN &amp; Profil Siswa</p>
                </div>
            </a>

            <a href="{{ route('admin.guru') }}" wire:navigate class="bg-surface-container-lowest p-5 rounded-xl border border-border-default shadow-card hover:border-primary transition-all group flex items-center gap-3.5 hover:shadow-md">
                <div class="w-11 h-11 rounded-lg bg-secondary-container text-on-secondary-container flex items-center justify-center group-hover:bg-secondary group-hover:text-on-secondary transition-colors shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6-10.125a1.875 1.875 0 1 1-3.75 0 1.875 1.875 0 0 1 3.75 0Zm1.294 6.336a6.721 6.721 0 0 1-3.17.789 6.721 6.721 0 0 1-3.168-.789 3.376 3.376 0 0 1 6.338 0Z" /></svg>
                </div>
                <div>
                    <h4 class="font-headline-md text-sm font-bold text-text-main group-hover:text-primary transition-colors">Guru &amp; User</h4>
                    <p class="text-xs text-on-surface-variant">NIP &amp; Hak Akses</p>
                </div>
            </a>

            <a href="{{ route('admin.kelas') }}" wire:navigate class="bg-surface-container-lowest p-5 rounded-xl border border-border-default shadow-card hover:border-primary transition-all group flex items-center gap-3.5 hover:shadow-md">
                <div class="w-11 h-11 rounded-lg bg-status-izin/10 text-status-izin flex items-center justify-center group-hover:bg-status-izin group-hover:text-white transition-colors shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" /></svg>
                </div>
                <div>
                    <h4 class="font-headline-md text-sm font-bold text-text-main group-hover:text-primary transition-colors">Rombel Kelas</h4>
                    <p class="text-xs text-on-surface-variant">Daftar Rombel &amp; Tingkat</p>
                </div>
            </a>

            <a href="{{ route('admin.mapel') }}" wire:navigate class="bg-surface-container-lowest p-5 rounded-xl border border-border-default shadow-card hover:border-primary transition-all group flex items-center gap-3.5 hover:shadow-md">
                <div class="w-11 h-11 rounded-lg bg-status-sakit/10 text-status-sakit flex items-center justify-center group-hover:bg-status-sakit group-hover:text-white transition-colors shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" /></svg>
                </div>
                <div>
                    <h4 class="font-headline-md text-sm font-bold text-text-main group-hover:text-primary transition-colors">Mata Pelajaran</h4>
                    <p class="text-xs text-on-surface-variant">Kode &amp; Nama Mapel</p>
                </div>
            </a>
        </div>
    </section>
</x-app-layout>
