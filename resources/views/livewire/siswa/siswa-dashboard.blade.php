<div class="space-y-6">
    @if(!$siswa)
        <div class="text-center py-12 text-status-alfa bg-status-alfa/10 rounded-2xl border border-status-alfa/20 shadow-sm p-6 flex flex-col items-center gap-2">
            <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" /></svg>
            <h3 class="text-xl font-bold">Data Siswa Belum Terhubung</h3>
            <p class="text-sm mt-1 text-on-surface-variant">Akun login Anda belum terhubung dengan data siswa di pangkalan data madrasah.</p>
        </div>
    @else
        <!-- Profile Bento Header Card -->
        <div class="bg-surface-container-lowest rounded-2xl shadow-card p-6 md:p-8 border border-border-default relative overflow-hidden group">
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6 relative z-10">
                <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl bg-primary text-on-primary flex items-center justify-center font-bold text-3xl shrink-0 shadow-md">
                    {{ substr($siswa->nama, 0, 1) }}
                </div>
                <div class="flex-1 w-full space-y-2">
                    <div class="flex flex-wrap justify-between items-start gap-2">
                        <div>
                            <h2 class="font-headline-lg text-2xl font-bold text-text-main">{{ $siswa->nama }}</h2>
                            <p class="text-xs text-on-surface-variant flex items-center gap-2 mt-0.5 font-mono">
                                <span>NISN: <strong>{{ $siswa->nisn }}</strong></span>
                                <span>&bull;</span>
                                <span>Rombel: <strong>{{ $siswa->kelas->tingkat ?? '' }} {{ $siswa->kelas->nama_kelas ?? 'N/A' }}</strong></span>
                            </p>
                        </div>
                        <span class="bg-status-hadir/15 text-status-hadir px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider border border-status-hadir/30">
                            Siswa Aktif
                        </span>
                    </div>

                    @php
                        $siswaSetting = \App\Models\PengaturanAkademik::current();
                    @endphp
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-3 border-t border-border-default text-xs">
                        <div>
                            <p class="text-on-surface-variant text-[11px]">Tahun Pelajaran</p>
                            <p class="font-semibold text-text-main">{{ $siswaSetting ? "{$siswaSetting->tahun_ajaran} {$siswaSetting->semester_aktif}" : '-' }}</p>
                        </div>
                        <div>
                            <p class="text-on-surface-variant text-[11px]">Wali Kelas</p>
                            <p class="font-semibold text-text-main">{{ $siswa->kelas?->waliKelas?->nama ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-on-surface-variant text-[11px]">Satuan Pendidikan</p>
                            <p class="font-semibold text-primary">{{ $siswaSetting?->nama_madrasah ?? 'MAN 4 Jombang' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick KPI Stats Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-surface-container-lowest p-5 rounded-2xl shadow-card border border-border-default flex items-center justify-between transition-shadow hover:shadow-md">
                <div>
                    <p class="text-xs text-on-surface-variant uppercase tracking-wider font-semibold">Tingkat Kehadiran</p>
                    <p class="font-headline-lg text-2xl font-bold text-status-hadir mt-0.5">{{ $attendanceRate }}</p>
                    <p class="text-[11px] {{ $attendanceRate !== '-' ? 'text-status-hadir' : 'text-outline' }} font-medium">
                        {{ $attendanceRate !== '-' ? 'Berdasarkan data presensi' : 'Belum ada data' }}
                    </p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-status-hadir/15 text-status-hadir flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                </div>
            </div>

            <div class="bg-surface-container-lowest p-5 rounded-2xl shadow-card border border-border-default flex items-center justify-between transition-shadow hover:shadow-md">
                <div>
                    <p class="text-xs text-on-surface-variant uppercase tracking-wider font-semibold">Rata-rata Formatif</p>
                    <p class="font-headline-lg text-2xl font-bold text-primary mt-0.5">{{ $avgGrade }}</p>
                    <p class="text-[11px] {{ $avgGrade !== '-' ? 'text-status-hadir' : 'text-outline' }} font-semibold">
                        {{ $gradeSubtext }}
                    </p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" /></svg>
                </div>
            </div>

            <div class="bg-surface-container-lowest p-5 rounded-2xl shadow-card border border-border-default flex items-center justify-between transition-shadow hover:shadow-md">
                <div>
                    <p class="text-xs text-on-surface-variant uppercase tracking-wider font-semibold">Mata Pelajaran</p>
                    <p class="font-headline-lg text-2xl font-bold text-text-main mt-0.5">{{ $totalMapelCount }} Mapel</p>
                    <p class="text-[11px] text-on-surface-variant">Jadwal Aktif</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-secondary-container text-on-secondary-container flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" /></svg>
                </div>
            </div>
        </div>

        <!-- Role Tabs Bar -->
        <div class="bg-surface-container-lowest rounded-2xl p-1.5 shadow-card border border-border-default flex flex-wrap gap-2">
            <button wire:click="$set('activeTab', 'jadwal')" class="flex-1 min-h-[44px] py-2.5 px-3 rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-2 {{ $activeTab === 'jadwal' ? 'bg-primary text-on-primary shadow-xs' : 'text-on-surface-variant hover:bg-surface' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                <span>Jadwal Pelajaran</span>
            </button>
            <button wire:click="$set('activeTab', 'absensi')" class="flex-1 min-h-[44px] py-2.5 px-3 rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-2 {{ $activeTab === 'absensi' ? 'bg-primary text-on-primary shadow-xs' : 'text-on-surface-variant hover:bg-surface' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m8.9-4.414c.376.023.75.05 1.124.08 1.131.094 1.976 1.057 1.976 2.192V16.5A2.25 2.25 0 0 1 18 18.75h-2.25m-7.5-10.5H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V18.75m-7.5-10.5h6.375c.621 0 1.125.504 1.125 1.125v9.375m-8.25-3 1.5 1.5 3-3.75" /></svg>
                <span>Riwayat Absensi</span>
            </button>
            <button wire:click="$set('activeTab', 'nilai')" class="flex-1 min-h-[44px] py-2.5 px-3 rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-2 {{ $activeTab === 'nilai' ? 'bg-primary text-on-primary shadow-xs' : 'text-on-surface-variant hover:bg-surface' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" /></svg>
                <span>Nilai Formatif</span>
            </button>
        </div>

        <!-- Tab Content -->
        <div class="animate-fade-in">
            @if($activeTab === 'jadwal')
                @if($jadwals->isEmpty())
                    <div class="bg-surface-container-lowest rounded-2xl p-12 text-center border border-border-default text-on-surface-variant text-sm">
                        Belum ada jadwal pelajaran terdaftar untuk kelas Anda.
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($jadwals as $hari => $items)
                            <div class="bg-surface-container-lowest rounded-2xl shadow-card border border-border-default p-5 space-y-3">
                                <div class="flex items-center justify-between border-b border-border-default pb-2">
                                    <h4 class="font-headline-md text-base font-bold text-primary">{{ $hari }}</h4>
                                    <span class="text-xs bg-primary/10 text-primary px-2 py-0.5 rounded-md font-bold">{{ count($items) }} Jam</span>
                                </div>
                                <div class="divide-y divide-border-default/60">
                                    @foreach($items as $j)
                                        <div class="py-2.5 flex items-start gap-3">
                                            <div class="w-8 h-8 rounded-lg bg-surface flex items-center justify-center font-mono font-bold text-xs shrink-0 border border-border-default text-text-main">
                                                {{ $j->jam_ke }}
                                            </div>
                                            <div class="flex-1">
                                                <p class="font-bold text-sm text-text-main">{{ $j->mapel->nama_mapel }}</p>
                                                <p class="text-xs text-on-surface-variant">{{ $j->guru->nama }}</p>
                                                <p class="text-[11px] font-mono text-primary mt-0.5">{{ substr($j->waktu_mulai, 0, 5) }} - {{ substr($j->waktu_selesai, 0, 5) }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

            @elseif($activeTab === 'absensi')
                <div class="bg-surface-container-lowest rounded-2xl shadow-card border border-border-default overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr class="bg-surface-container-low border-b border-border-default font-label-sm text-on-surface-variant text-[12px] uppercase">
                                    <th class="py-3.5 px-5 font-semibold">Tanggal</th>
                                    <th class="py-3.5 px-5 font-semibold">Mata Pelajaran</th>
                                    <th class="py-3.5 px-5 font-semibold text-right">Status Kehadiran</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border-default/60">
                                @forelse($absensis as $abs)
                                    <tr class="hover:bg-slate-50 transition-colors">
                                        <td class="py-3.5 px-5 font-medium text-text-main">
                                            {{ \Carbon\Carbon::parse($abs->tanggal)->isoFormat('dddd, D MMMM YYYY') }}
                                        </td>
                                        <td class="py-3.5 px-5 text-on-surface-variant">
                                            {{ $abs->jadwal->mapel->nama_mapel ?? '-' }}
                                        </td>
                                        <td class="py-3.5 px-5 text-right">
                                            @php
                                                $badgeColor = match($abs->status) {
                                                    'hadir' => 'bg-status-hadir/15 text-status-hadir border-status-hadir/30',
                                                    'izin' => 'bg-status-izin/15 text-status-izin border-status-izin/30',
                                                    'sakit' => 'bg-status-sakit/15 text-status-sakit border-status-sakit/30',
                                                    default => 'bg-status-alfa/15 text-status-alfa border-status-alfa/30',
                                                };
                                            @endphp
                                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold uppercase border {{ $badgeColor }}">
                                                {{ ucfirst($abs->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="py-12 text-center text-on-surface-variant text-xs">
                                            Belum ada rekapan absensi yang dicatat.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            @elseif($activeTab === 'nilai')
                <div class="bg-surface-container-lowest rounded-2xl shadow-card border border-border-default overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr class="bg-surface-container-low border-b border-border-default font-label-sm text-on-surface-variant text-[12px] uppercase">
                                    <th class="py-3.5 px-5 font-semibold">Tanggal</th>
                                    <th class="py-3.5 px-5 font-semibold">Mata Pelajaran</th>
                                    <th class="py-3.5 px-5 font-semibold">Jenis Asesmen</th>
                                    <th class="py-3.5 px-5 font-semibold text-right">Nilai &amp; Kelulusan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border-default/60">
                                @forelse($nilais as $nilai)
                                    <tr class="hover:bg-slate-50 transition-colors">
                                        <td class="py-3.5 px-5 font-medium text-text-main">
                                            {{ \Carbon\Carbon::parse($nilai->tanggal)->isoFormat('D MMM YYYY') }}
                                        </td>
                                        <td class="py-3.5 px-5">
                                            <p class="font-bold text-text-main">{{ $nilai->mapel->nama_mapel }}</p>
                                            <p class="text-xs text-on-surface-variant">{{ $nilai->guru->nama }}</p>
                                        </td>
                                        <td class="py-3.5 px-5 text-on-surface-variant capitalize text-xs">
                                            {{ str_replace('_', ' ', $nilai->jenis) }}
                                        </td>
                                        <td class="py-3.5 px-5 text-right">
                                            <span class="inline-flex items-center gap-2">
                                                <span class="text-base font-bold {{ $nilai->nilai >= 75 ? 'text-status-hadir' : 'text-status-alfa' }}">
                                                    {{ (float)$nilai->nilai }}
                                                </span>
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $nilai->nilai >= 75 ? 'bg-status-hadir/15 text-status-hadir' : 'bg-status-alfa/15 text-status-alfa' }}">
                                                    {{ $nilai->nilai >= 75 ? 'Tuntas' : 'Remedi' }}
                                                </span>
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-12 text-center text-on-surface-variant text-xs">
                                            Belum ada rekapan nilai formatif yang tersimpan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    @endif
</div>
