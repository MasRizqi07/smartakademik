<x-public-layout title="Sistem Informasi & Manajemen Akademik Digital">
    @php
        $pubSetting = \App\Models\PengaturanAkademik::current();
        $pubSiswaCount = \App\Models\Siswa::count();
        $pubGuruCount = \App\Models\Guru::count();
        $pubKelasCount = \App\Models\Kelas::count();
        $pubMadrasah = $pubSetting?->nama_madrasah ?: 'MAN 4 Jombang';
    @endphp

    <!-- Hero Section -->
    <section class="relative pt-12 pb-16 sm:pt-20 sm:pb-24 bg-brand-surface border-b border-border-default">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto space-y-6">
                <!-- Pill Badge -->
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-surface-container-lowest border border-border-default text-brand-dark text-xs font-bold shadow-xs">
                    <span class="w-2 h-2 rounded-full bg-brand"></span>
                    <span>Sistem Operasional Akademik</span>
                    <span class="text-on-surface-variant">&bull;</span>
                    <span>{{ $pubMadrasah }}</span>
                </div>

                <!-- Headline -->
                <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black text-text-main tracking-tight font-display leading-[1.15]">
                    Pusat Informasi &amp; Manajemen Akademik <span class="text-brand">Terpadu &amp; Presisi</span>
                </h1>

                <!-- Subtitle -->
                <p class="text-base sm:text-lg text-on-surface-variant leading-relaxed max-w-2xl mx-auto font-medium">
                    Platform resmi madrasah untuk pencatatan presensi harian per jam pelajaran, pengelolaan nilai formatif tugas &amp; ulangan harian, penjadwalan anti-bentrok, dan transparansi capaian siswa.
                </p>

                <!-- CTA Actions -->
                <div class="flex flex-col sm:flex-row items-center justify-center gap-3.5 pt-2">
                    <a href="{{ route('portal') }}" class="w-full sm:w-auto min-h-[44px] px-7 py-3.5 bg-brand hover:bg-brand-hover text-white font-extrabold text-sm rounded-xl shadow-md transition-all duration-150 flex items-center justify-center gap-2.5 active:scale-[0.98]">
                        <span>Pilih Gerbang Portal</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                    </a>
                    <a href="{{ \Illuminate\Support\Facades\Route::has('fitur') ? route('fitur') : url('/fitur') }}" class="w-full sm:w-auto min-h-[44px] px-6 py-3.5 bg-surface-container-lowest text-text-main hover:text-brand font-bold text-sm rounded-xl border border-border-default hover:border-brand/40 shadow-xs transition-all duration-150 flex items-center justify-center gap-2">
                        <svg class="w-4 h-4 text-brand" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" /></svg>
                        <span>Jelajahi Fitur</span>
                    </a>
                </div>
            </div>

            <!-- Live DB Stats Ribbon -->
            <div class="mt-12 sm:mt-16 grid grid-cols-2 md:grid-cols-4 gap-4 max-w-5xl mx-auto">
                <div class="bg-surface-container-lowest rounded-2xl p-5 border border-border-default shadow-card text-center">
                    <div class="text-2xl sm:text-3xl font-extrabold text-brand font-display tabular-nums">{{ $pubSiswaCount > 0 ? $pubSiswaCount : '-' }}</div>
                    <div class="text-xs font-semibold text-on-surface-variant mt-1">Siswa Terdaftar</div>
                </div>
                <div class="bg-surface-container-lowest rounded-2xl p-5 border border-border-default shadow-card text-center">
                    <div class="text-2xl sm:text-3xl font-extrabold text-brand font-display tabular-nums">{{ $pubGuruCount > 0 ? $pubGuruCount : '-' }}</div>
                    <div class="text-xs font-semibold text-on-surface-variant mt-1">Tenaga Pendidik</div>
                </div>
                <div class="bg-surface-container-lowest rounded-2xl p-5 border border-border-default shadow-card text-center">
                    <div class="text-2xl sm:text-3xl font-extrabold text-brand font-display tabular-nums">{{ $pubKelasCount > 0 ? $pubKelasCount : '-' }}</div>
                    <div class="text-xs font-semibold text-on-surface-variant mt-1">Rombel Kelas Aktif</div>
                </div>
                <div class="bg-surface-container-lowest rounded-2xl p-5 border border-border-default shadow-card text-center">
                    <div class="text-2xl sm:text-3xl font-extrabold text-status-izin font-display tabular-nums">4 Peran</div>
                    <div class="text-xs font-semibold text-on-surface-variant mt-1">RBAC Terproteksi</div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3 Role Entry Cards Section -->
    <section class="py-16 bg-surface-container-lowest border-b border-border-default">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <h2 class="text-xs font-extrabold uppercase tracking-widest text-brand">Akses Cepat Pengguna</h2>
                <h3 class="text-2xl sm:text-3xl font-extrabold text-text-main mt-1 font-display">Masuk Berdasarkan Peran Anda</h3>
                <p class="text-sm text-on-surface-variant mt-2">Pilih ruang kerja yang sesuai untuk mulai mengelola aktivitas pembelajaran.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Card 1: Guru -->
                <div class="bg-surface-page rounded-2xl p-6 sm:p-8 border border-border-default shadow-card flex flex-col justify-between group">
                    <div class="space-y-4">
                        <div class="w-12 h-12 rounded-2xl bg-brand-surface text-brand-dark flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" /></svg>
                        </div>
                        <h4 class="text-xl font-bold text-text-main font-display">Guru Pengampu</h4>
                        <p class="text-xs text-on-surface-variant leading-relaxed">
                            Input presensi kelas instan per jam pelajaran, rekam nilai tugas &amp; ulangan harian, dan pantau jadwal mengajar harian Anda.
                        </p>
                    </div>
                    <a href="{{ route('login', ['role' => 'guru']) }}" class="mt-6 min-h-[44px] inline-flex items-center justify-between px-4 py-2.5 bg-surface-container-lowest text-brand-dark text-xs font-bold rounded-xl border border-brand/20 hover:bg-brand hover:text-white transition-all shadow-xs active:scale-[0.98]">
                        <span>Masuk Portal Guru</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                    </a>
                </div>

                <!-- Card 2: Siswa -->
                <div class="bg-surface-page rounded-2xl p-6 sm:p-8 border border-border-default shadow-card flex flex-col justify-between group">
                    <div class="space-y-4">
                        <div class="w-12 h-12 rounded-2xl bg-status-sakit/15 text-status-sakit flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" /></svg>
                        </div>
                        <h4 class="text-xl font-bold text-text-main font-display">Siswa Madrasah</h4>
                        <p class="text-xs text-on-surface-variant leading-relaxed">
                            Cek jadwal KBM kelas, pantau rekap kehadiran mandiri dengan indikator progres, dan lihat capaian nilai formatif berkala.
                        </p>
                    </div>
                    <a href="{{ route('login', ['role' => 'siswa']) }}" class="mt-6 min-h-[44px] inline-flex items-center justify-between px-4 py-2.5 bg-surface-container-lowest text-status-sakit text-xs font-bold rounded-xl border border-status-sakit/50 hover:bg-status-sakit hover:text-white transition-all shadow-xs active:scale-[0.98]">
                        <span>Masuk Portal Siswa</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                    </a>
                </div>

                <!-- Card 3: Admin & Waka -->
                <div class="bg-surface-page rounded-2xl p-6 sm:p-8 border border-border-default shadow-card flex flex-col justify-between group">
                    <div class="space-y-4">
                        <div class="w-12 h-12 rounded-2xl bg-status-izin/15 text-status-izin flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 1 0 7.5 7.5h-7.5V6Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0 0 13.5 3v7.5Z" /></svg>
                        </div>
                        <h4 class="text-xl font-bold text-text-main font-display">Waka &amp; Tata Usaha</h4>
                        <p class="text-xs text-on-surface-variant leading-relaxed">
                            Akses analitik kehadiran mingguan, matriks harian 1–31, deteksi bentrok jadwal, manajemen master data, dan ekspor CSV.
                        </p>
                    </div>
                    <div class="mt-6 grid grid-cols-2 gap-2">
                        <a href="{{ route('login', ['role' => 'waka']) }}" class="min-h-[44px] inline-flex items-center justify-center px-3 py-2.5 bg-surface-container-lowest text-text-main text-xs font-bold rounded-xl border border-border-default hover:border-status-izin/50 transition-all shadow-xs active:scale-[0.98]">
                            <span>Portal Waka</span>
                        </a>
                        <a href="{{ route('login', ['role' => 'admin']) }}" class="min-h-[44px] inline-flex items-center justify-center px-3 py-2.5 bg-status-izin text-white text-xs font-bold rounded-xl hover:brightness-95 transition-all shadow-xs active:scale-[0.98]">
                            <span>Portal Admin</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bento Grid Features Section -->
    <section class="py-16 sm:py-24 bg-surface-page">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <h2 class="text-xs font-extrabold uppercase tracking-widest text-brand">Keunggulan Ekosistem</h2>
                <h3 class="text-2xl sm:text-4xl font-extrabold text-text-main mt-1 font-display">Solusi Terpadu Kebutuhan Akademik</h3>
                <p class="text-sm text-on-surface-variant mt-2">Didesain khusus menyesuaikan ritme pembelajaran madrasah dan penggunaan seluler guru di kelas.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Bento 1: Presensi Instan (2 Cols) -->
                <div class="md:col-span-2 bg-surface-container-lowest rounded-3xl p-8 border border-border-default shadow-card flex flex-col justify-between">
                    <div class="space-y-3 max-w-lg">
                        <span class="inline-flex px-3 py-1 rounded-full bg-brand-surface text-brand-dark text-[10px] font-bold uppercase tracking-wider">Presensi Cepat</span>
                        <h4 class="text-2xl font-bold text-text-main font-display">Pencatatan Kehadiran Cepat Tanpa Kertas</h4>
                        <p class="text-xs text-on-surface-variant leading-relaxed">
                            Guru menandai presensi siswa langsung per jam pelajaran dengan tombol sentuh 44px Hadir, Izin, Sakit, Alfa. Terhubung langsung ke rekap bulanan madrasah.
                        </p>
                    </div>
                    <div class="pt-6 grid grid-cols-3 gap-3">
                        <div class="bg-surface-page p-3.5 rounded-xl border border-border-default text-center">
                            <span class="text-xs font-bold text-status-hadir">Isi Sisa Hadir</span>
                            <p class="text-[10px] text-on-surface-variant mt-0.5">Rekam &lt; 60 Detik</p>
                        </div>
                        <div class="bg-surface-page p-3.5 rounded-xl border border-border-default text-center">
                            <span class="text-xs font-bold text-status-sakit">Catatan Khusus</span>
                            <p class="text-[10px] text-on-surface-variant mt-0.5">Keterangan Izin/Sakit</p>
                        </div>
                        <div class="bg-surface-page p-3.5 rounded-xl border border-border-default text-center">
                            <span class="text-xs font-bold text-status-izin">Export CSV</span>
                            <p class="text-[10px] text-on-surface-variant mt-0.5">Siap Cetak Rekap</p>
                        </div>
                    </div>
                </div>

                <!-- Bento 2: Penilaian Formatif -->
                <div class="bg-surface-container-lowest rounded-3xl p-8 border border-border-default shadow-card flex flex-col justify-between">
                    <div class="space-y-3">
                        <span class="inline-flex px-3 py-1 rounded-full bg-status-izin/15 text-status-izin text-[10px] font-bold uppercase tracking-wider">Penilaian Formatif</span>
                        <h4 class="text-xl font-bold text-text-main font-display">Nilai Tugas &amp; Ulangan Harian</h4>
                        <p class="text-xs text-on-surface-variant leading-relaxed">
                            Pencatatan nilai tugas dan ulangan harian skala 0–100 dengan kalkulasi rata-rata kelas dan ambang KKM otomatis.
                        </p>
                    </div>
                    <div class="pt-6 border-t border-border-default flex items-center justify-between text-xs text-brand font-bold">
                        <span>Ambang Batas KKM</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                    </div>
                </div>

                <!-- Bento 3: Conflict Detector -->
                <div class="bg-surface-container-lowest rounded-3xl p-8 border border-border-default shadow-card flex flex-col justify-between">
                    <div class="space-y-3">
                        <span class="inline-flex px-3 py-1 rounded-full bg-status-sakit/15 text-status-sakit text-[10px] font-bold uppercase tracking-wider">Manajemen Jadwal</span>
                        <h4 class="text-xl font-bold text-text-main font-display">Deteksi Bentrok &amp; Grid Mingguan</h4>
                        <p class="text-xs text-on-surface-variant leading-relaxed">
                            Sistem menolak bentrok jam mengajar guru maupun rombel kelas secara otomatis serta menyediakan grid mingguan Senin–Sabtu.
                        </p>
                    </div>
                    <div class="pt-6 border-t border-border-default flex items-center justify-between text-xs text-status-sakit font-bold">
                        <span>Nol Konflik Mengajar</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                    </div>
                </div>

                <!-- Bento 4: Analitik Terpadu (2 Cols) -->
                <div class="md:col-span-2 bg-surface-container-lowest rounded-3xl p-8 border border-border-default shadow-card flex flex-col justify-between">
                    <div class="space-y-3 max-w-lg">
                        <span class="inline-flex px-3 py-1 rounded-full bg-brand-surface text-brand-dark text-[10px] font-bold uppercase tracking-wider">Laporan &amp; Analitik</span>
                        <h4 class="text-2xl font-bold text-text-main font-display">Dashboard Monitoring Waka &amp; Admin TU</h4>
                        <p class="text-xs text-on-surface-variant leading-relaxed">
                            Pantau tren kehadiran 6 minggu terakhir, kelas yang membutuhkan perhatian, capaian per mata pelajaran, dan impor data massal Excel/CSV.
                        </p>
                    </div>
                    <div class="pt-6 flex flex-wrap gap-4 items-center">
                        <a href="{{ route('login', ['role' => 'waka']) }}" class="min-h-[44px] inline-flex items-center px-5 py-2.5 bg-brand text-white text-xs font-bold rounded-xl shadow-xs hover:bg-brand-hover transition-all">
                            Buka Panel Waka
                        </a>
                        <span class="text-xs text-on-surface-variant font-medium">Data teragregasi langsung dari basis data madrasah</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bottom CTA Banner -->
    <section class="py-16 sm:py-20 bg-brand-dark text-white relative overflow-hidden">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6 relative z-10">
            <h3 class="text-2xl sm:text-4xl font-extrabold font-display tracking-tight">
                Mulai Operasional Akademik Madrasah Sekarang
            </h3>
            <p class="text-sm sm:text-base text-brand-surface max-w-xl mx-auto font-medium leading-relaxed">
                Akses informasi jadwal, presensi harian, dan capaian formatif siswa dalam satu platform terintegrasi.
            </p>
            <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-3">
                <a href="{{ route('portal') }}" class="w-full sm:w-auto min-h-[44px] px-8 py-3.5 bg-status-izin text-white font-extrabold text-sm rounded-xl shadow-lg transition-all duration-150 active:scale-[0.98] inline-flex items-center justify-center">
                    Buka Portal Pengguna
                </a>
                <a href="{{ \Illuminate\Support\Facades\Route::has('bantuan') ? route('bantuan') : url('/bantuan') }}" class="w-full sm:w-auto min-h-[44px] px-6 py-3.5 bg-brand hover:bg-brand-hover text-white font-bold text-sm rounded-xl border border-brand-surface transition-all inline-flex items-center justify-center">
                    Pusat Panduan &amp; FAQ
                </a>
            </div>
        </div>
    </section>
</x-public-layout>
