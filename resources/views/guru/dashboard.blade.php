<x-app-layout>
    @php
        $guruModel = \App\Models\Guru::where('user_id', auth()->id())->first();
        $waliKelas = $guruModel ? \App\Models\Kelas::where('wali_kelas_id', $guruModel->id)->first() : null;
        $guruSchedules = $guruSchedules ?? ($guruModel
            ? \App\Models\JadwalPelajaran::with(['kelas', 'mapel'])->where('guru_id', $guruModel->id)->hariIni()->orderBy('jam_ke')->get()
            : collect());
        $totalJadwalHariIniGuru = $guruSchedules->count();
        $filledJadwalIds = $totalJadwalHariIniGuru > 0 && $guruSchedules->pluck('id')->filter()->isNotEmpty()
            ? \App\Models\Absensi::whereIn('jadwal_id', $guruSchedules->pluck('id')->filter())
                ->where('tanggal', date('Y-m-d'))
                ->distinct('jadwal_id')
                ->pluck('jadwal_id')
                ->flip()
            : collect();
        $presensiTerisiCount = $filledJadwalIds->count();
        $presensiDisplay = $totalJadwalHariIniGuru > 0 ? "{$presensiTerisiCount} / {$totalJadwalHariIniGuru}" : '-';
        $presensiPct = $totalJadwalHariIniGuru > 0 ? (int) round(($presensiTerisiCount / $totalJadwalHariIniGuru) * 100) : 0;
        $kelasGuruCount = $guruModel ? \App\Models\JadwalPelajaran::where('guru_id', $guruModel->id)->distinct('kelas_id')->count('kelas_id') : 0;

        $activeOrNextSched = $guruSchedules->first(fn ($s) => $s->sessionStatus()['key'] === 'berlangsung')
            ?? $guruSchedules->first(fn ($s) => $s->sessionStatus()['key'] === 'akan_datang')
            ?? $guruSchedules->first();
    @endphp

    <x-slot name="header">
        <div class="flex items-center justify-between w-full gap-2 min-w-0">
            <div class="flex items-center gap-3 min-w-0">
                <span class="font-headline-md text-headline-md text-primary font-extrabold truncate">Dashboard Guru</span>
                <span class="text-border-default hidden sm:inline">&bull;</span>
                <span class="text-xs font-semibold bg-primary/10 text-primary px-3 py-1 rounded-full hidden sm:inline">Tenaga Pendidik</span>
            </div>
            <div class="flex items-center gap-2 shrink-0 hidden sm:flex">
                <span class="text-xs text-on-surface-variant font-medium tabular-nums">{{ now()->translatedFormat('l, d F Y') }}</span>
            </div>
        </div>
    </x-slot>

    <!-- Welcome Header & Contextual Identity -->
    <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex flex-col gap-1">
            <h1 class="font-headline-lg text-2xl md:text-3xl font-bold text-text-main">
                Selamat Datang, {{ auth()->user()->name }}
            </h1>
            <p class="font-body-default text-body-default text-on-surface-variant">
                Pusat operasional mengajar, pencatatan presensi kelas harian, dan pengelolaan penilaian formatif.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            @if($guruModel?->nip_nuptk)
                <span class="px-3 py-1.5 rounded-xl bg-surface-container-lowest border border-border-default text-xs font-mono font-semibold text-on-surface-variant">
                    NIP: {{ $guruModel->nip_nuptk }}
                </span>
            @endif
            @if($waliKelas)
                <span class="px-3 py-1.5 rounded-xl bg-brand-surface border border-brand/20 text-xs font-bold text-brand-dark">
                    Wali Kelas {{ $waliKelas->nama_kelas }}
                </span>
            @endif
        </div>
    </section>

    <!-- Highlight Active / Next KBM Banner (matches dashboard_guru mockup) -->
    @if($activeOrNextSched && $activeOrNextSched->id)
        @php
            $hlStatus = $activeOrNextSched->sessionStatus();
            $hlFilled = $filledJadwalIds->has($activeOrNextSched->id);
        @endphp
        <section class="bg-brand text-white rounded-2xl p-5 sm:p-6 shadow-card flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="space-y-1.5 min-w-0">
                <div class="inline-flex items-center gap-2 px-2.5 py-0.5 rounded-full bg-brand-dark text-white text-[10px] font-bold uppercase tracking-wider">
                    <span>{{ $hlStatus['label'] }}</span>
                    <span>&bull;</span>
                    <span class="tabular-nums">{{ substr((string) ($activeOrNextSched->waktu_mulai ?? '-'), 0, 5) }} - {{ substr((string) ($activeOrNextSched->waktu_selesai ?? '-'), 0, 5) }}</span>
                </div>
                <h2 class="text-lg sm:text-xl font-extrabold font-display truncate">
                    {{ $activeOrNextSched->mapel->nama_mapel ?? 'Mata Pelajaran' }} — Kelas {{ $activeOrNextSched->kelas->nama_kelas ?? '-' }}
                </h2>
                <p class="text-xs text-brand-surface">
                    Jam ke-{{ $activeOrNextSched->jam_ke ?? '-' }} &bull; Status Presensi Hari Ini: <strong>{{ $hlFilled ? 'Sudah Tercatat' : 'Belum Diisi' }}</strong>
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <a href="{{ route('guru.absensi', ['jadwal' => $activeOrNextSched->id]) }}" wire:navigate class="min-h-[44px] px-5 py-2.5 bg-surface-container-lowest text-brand-dark hover:bg-brand-surface font-bold text-xs rounded-xl shadow-xs inline-flex items-center gap-2 transition-all duration-150 active:scale-[0.98]">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                    <span>{{ $hlFilled ? 'Perbarui Presensi' : 'Isi Presensi Sekarang' }}</span>
                </a>
                @if($activeOrNextSched->kelas_id && $activeOrNextSched->mapel_id)
                    <a href="{{ route('guru.nilai', ['kombinasi' => $activeOrNextSched->kelas_id.'_'.$activeOrNextSched->mapel_id]) }}" wire:navigate class="min-h-[44px] px-4 py-2.5 bg-brand-dark text-white hover:bg-brand-hover font-semibold text-xs rounded-xl inline-flex items-center gap-1.5 transition-all duration-150 active:scale-[0.98]">
                        <span>Input Nilai</span>
                    </a>
                @endif
            </div>
        </section>
    @endif

    <!-- Quick Stats Bento Grid -->
    <section class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <!-- Presensi Terisi -->
        <div class="bg-surface-container-lowest p-4 rounded-xl shadow-card border border-border-default flex flex-col justify-between transition-shadow hover:shadow-md">
            <div class="flex items-center justify-between mb-2">
                <svg class="w-5 h-5 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                <span class="text-[10px] font-bold text-primary bg-primary/10 px-2 py-0.5 rounded-full uppercase">Hari Ini</span>
            </div>
            <div class="space-y-1.5">
                <p class="font-headline-lg text-2xl font-bold text-text-main tabular-nums">{{ $presensiDisplay }}</p>
                <div class="w-full h-1.5 rounded-full bg-surface-container overflow-hidden">
                    <div class="h-full bg-brand rounded-full transition-all duration-500" style="width: {{ $presensiPct }}%"></div>
                </div>
                <p class="text-xs text-on-surface-variant">Presensi Terisi</p>
            </div>
        </div>

        <!-- Tugas / Nilai Pending -->
        <div class="bg-surface-container-lowest p-4 rounded-xl shadow-card border border-border-default flex flex-col justify-between transition-shadow hover:shadow-md">
            <div class="flex items-center justify-between mb-2">
                <svg class="w-5 h-5 text-status-izin" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" /></svg>
                <span class="text-[10px] font-bold text-status-izin bg-status-izin/15 px-2 py-0.5 rounded-full uppercase">Formatif</span>
            </div>
            <div>
                <p class="font-headline-lg text-2xl font-bold text-text-main">-</p>
                <p class="text-xs text-on-surface-variant mt-0.5">Siswa Belum Formatif</p>
            </div>
        </div>

        <!-- Kelas Diampu -->
        <div class="bg-surface-container-lowest p-4 rounded-xl shadow-card border border-border-default flex flex-col justify-between transition-shadow hover:shadow-md">
            <div class="flex items-center justify-between mb-2">
                <svg class="w-5 h-5 text-status-hadir" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" /></svg>
                <span class="text-[10px] font-bold text-status-hadir bg-status-hadir/15 px-2 py-0.5 rounded-full uppercase">Aktif</span>
            </div>
            <div>
                <p class="font-headline-lg text-2xl font-bold text-text-main tabular-nums">{{ $kelasGuruCount }} Kelas</p>
                <p class="text-xs text-on-surface-variant mt-0.5">Rombel Mengajar</p>
            </div>
        </div>

        <!-- Jam Mengajar Mingguan -->
        <div class="bg-surface-container-lowest p-4 rounded-xl shadow-card border border-border-default flex flex-col justify-between transition-shadow hover:shadow-md">
            <div class="flex items-center justify-between mb-2">
                <svg class="w-5 h-5 text-status-sakit" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                <span class="text-[10px] font-bold text-status-sakit bg-status-sakit/15 px-2 py-0.5 rounded-full uppercase">Beban</span>
            </div>
            <div>
                <p class="font-headline-lg text-2xl font-bold text-text-main">-</p>
                <p class="text-xs text-on-surface-variant mt-0.5">KBM per Minggu</p>
            </div>
        </div>
    </section>

    <!-- Jadwal Hari Ini Section -->
    <section class="space-y-4">
        <div class="flex justify-between items-end gap-2">
            <div>
                <h3 class="font-headline-md text-lg font-bold text-text-main flex items-center gap-2">
                    <svg class="w-5 h-5 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                    <span>Jadwal Mengajar Hari Ini</span>
                </h3>
                <p class="text-xs text-on-surface-variant">Klik "Isi Presensi" untuk mencatat kehadiran siswa langsung di kelas.</p>
            </div>
            <a href="{{ route('guru.absensi') }}" wire:navigate class="text-xs font-semibold text-primary hover:underline flex items-center gap-1 shrink-0 min-h-[44px]">
                <span>Input Presensi</span>
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
            </a>
        </div>

        <div class="flex flex-col gap-3">
            @forelse($guruSchedules as $sched)
                @php
                    $sess = $sched->sessionStatus();
                    $isCurrent = $sess['key'] === 'berlangsung';
                    $isFilled = $sched->id ? $filledJadwalIds->has($sched->id) : false;
                    $sessBadge = match($sess['key']) {
                        'berlangsung' => 'bg-status-hadir/15 text-status-hadir border border-status-hadir/30',
                        'selesai' => 'bg-surface-container text-on-surface-variant border border-border-default',
                        default => 'bg-primary/10 text-primary border border-primary/20',
                    };
                @endphp
                <div class="bg-surface-container-lowest p-4 md:p-5 rounded-xl shadow-card border border-border-default flex flex-col md:flex-row md:items-center justify-between gap-4 transition-shadow hover:shadow-md {{ $isCurrent ? 'border-brand/50 ring-1 ring-brand/20' : '' }}">
                    <div class="flex items-start gap-4">
                        <div class="{{ $isCurrent ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface-variant' }} rounded-xl p-3 flex flex-col items-center justify-center min-w-[74px] shadow-xs tabular-nums">
                            <span class="font-bold text-xs uppercase font-mono">{{ substr((string) ($sched->waktu_mulai ?? '-'), 0, 5) }}</span>
                            <span class="text-[10px] opacity-80 font-mono">{{ substr((string) ($sched->waktu_selesai ?? '-'), 0, 5) }}</span>
                        </div>
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h4 class="font-label-md text-base font-bold text-text-main">{{ $sched->mapel->nama_mapel ?? '-' }}</h4>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $sessBadge }}">
                                    {{ $sess['label'] }}
                                </span>
                                @if($sched->id)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $isFilled ? 'bg-status-hadir/15 text-status-hadir' : 'bg-status-izin/15 text-status-izin' }}">
                                        {{ $isFilled ? 'Presensi Terisi' : 'Belum Diisi' }}
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-on-surface-variant mt-0.5">
                                Kelas {{ $sched->kelas->nama_kelas ?? '-' }} &bull; Hari {{ $sched->hari ?? '-' }} &bull; Jam ke-{{ $sched->jam_ke ?? '-' }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <a href="{{ $sched->id ? route('guru.absensi', ['jadwal' => $sched->id]) : route('guru.absensi') }}" wire:navigate class="w-full md:w-auto px-5 h-touch-target bg-primary hover:bg-primary-container text-on-primary rounded-lg font-label-md text-xs font-semibold shadow-xs flex items-center justify-center gap-1.5 active:scale-[0.98] transition-all">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                            <span>Isi Presensi</span>
                        </a>
                        <a href="{{ ($sched->kelas_id && $sched->mapel_id) ? route('guru.nilai', ['kombinasi' => $sched->kelas_id.'_'.$sched->mapel_id]) : route('guru.nilai') }}" wire:navigate class="w-full md:w-auto px-4 h-touch-target bg-surface hover:bg-surface-container text-text-main border border-border-default rounded-lg font-label-md text-xs font-semibold flex items-center justify-center gap-1.5 active:scale-[0.98] transition-all">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" /></svg>
                            <span>Input Nilai</span>
                        </a>
                    </div>
                </div>
            @empty
                <x-empty-state title="Tidak ada jadwal hari ini" description="Belum ada jadwal mengajar aktif untuk Anda." />
            @endforelse
        </div>
    </section>

    <!-- Quick Shortcuts -->
    <section class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
        <a href="{{ route('guru.absensi') }}" wire:navigate class="bg-surface-container-lowest p-5 rounded-xl border border-border-default shadow-card hover:border-primary transition-all flex items-center gap-4 group hover:shadow-md active:scale-[0.99]">
            <div class="w-12 h-12 rounded-xl bg-status-hadir/15 text-status-hadir flex items-center justify-center group-hover:bg-status-hadir group-hover:text-white transition-colors shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m8.9-4.414c.376.023.75.05 1.124.08 1.131.094 1.976 1.057 1.976 2.192V16.5A2.25 2.25 0 0 1 18 18.75h-2.25m-7.5-10.5H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V18.75m-7.5-10.5h6.375c.621 0 1.125.504 1.125 1.125v9.375m-8.25-3 1.5 1.5 3-3.75" /></svg>
            </div>
            <div>
                <h4 class="font-headline-md text-base font-bold text-text-main group-hover:text-primary transition-colors">Presensi Kelas Cepat</h4>
                <p class="text-xs text-on-surface-variant mt-0.5">Pencatatan kehadiran Hadir, Izin, Sakit, dan Alfa harian siswa</p>
            </div>
        </a>

        <a href="{{ route('guru.nilai') }}" wire:navigate class="bg-surface-container-lowest p-5 rounded-xl border border-border-default shadow-card hover:border-primary transition-all flex items-center gap-4 group hover:shadow-md active:scale-[0.99]">
            <div class="w-12 h-12 rounded-xl bg-status-sakit/15 text-status-sakit flex items-center justify-center group-hover:bg-status-sakit group-hover:text-white transition-colors shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" /></svg>
            </div>
            <div>
                <h4 class="font-headline-md text-base font-bold text-text-main group-hover:text-primary transition-colors">Penilaian Formatif</h4>
                <p class="text-xs text-on-surface-variant mt-0.5">Input nilai tugas dan ulangan harian beserta ketuntasan KKM</p>
            </div>
        </a>
    </section>
</x-app-layout>
