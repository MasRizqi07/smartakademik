<x-public-layout title="Website Resmi & Sistem Informasi Akademik MAN 4 Jombang">
    @php
        $pubSetting = \App\Models\PengaturanAkademik::current();
        $pubSiswaCount = \App\Models\Siswa::count();
        $pubGuruCount = \App\Models\Guru::count();
        $pubKelasCount = \App\Models\Kelas::count();
        $pubMapelCount = \App\Models\Mapel::count();
        $pubMadrasah = $pubSetting->nama_madrasah ?: 'MAN 4 Jombang';
        $pubEvents = \App\Models\EventUjian::query()
            ->orderBy('tanggal')
            ->take(3)
            ->get(['id', 'nama', 'jenis', 'tanggal', 'waktu', 'ruangan', 'status']);
        $pubPrestasi = \App\Models\PrestasiSiswa::query()
            ->orderByDesc('tanggal')
            ->take(2)
            ->get(['id', 'judul', 'nama_siswa', 'kelas_nama', 'kategori', 'tingkat', 'tanggal']);
    @endphp

    <!-- Main Hero Section with Official Crest & Campus Visual Switcher -->
    <section class="relative pt-10 pb-14 sm:pt-16 sm:pb-20 bg-brand-surface border-b border-border-default" x-data="{ activePhoto: 'gedung' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <!-- Left Column: Official Hero Identity, Headline & CTAs -->
                <div class="lg:col-span-6 space-y-6 text-center lg:text-left">
                    <!-- Main Hero Section Logo & Madrasah Identity -->
                    <div class="inline-flex items-center gap-3.5 px-4 py-2.5 rounded-2xl bg-surface-container-lowest border border-border-default shadow-card text-left mx-auto lg:mx-0">
                        <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-xl bg-surface border border-border-default p-1 flex items-center justify-center shrink-0 overflow-hidden">
                            <img src="{{ asset('images/man4jombang/logo-man4-jombang.jpg') }}" alt="Logo Resmi MAN 4 Jombang" class="w-full h-full object-contain" fetchpriority="high" />
                        </div>
                        <div class="min-w-0">
                            <div class="inline-flex items-center gap-1.5 text-[10px] font-extrabold uppercase tracking-wider text-brand-dark">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand shrink-0"></span>
                                <span>Kementerian Agama RI</span>
                            </div>
                            <p class="text-sm font-extrabold text-text-main font-display leading-tight">{{ $pubMadrasah }}</p>
                            <p class="text-[11px] font-medium text-on-surface-variant">PP. Mamba'ul Ma'arif Denanyar &bull; {{ $pubSetting->semester_aktif ?? 'Ganjil' }} {{ $pubSetting->tahun_ajaran ?? '' }}</p>
                        </div>
                    </div>

                    <!-- Headline -->
                    <h1 class="text-3xl sm:text-5xl font-black text-text-main tracking-tight font-display leading-[1.12]">
                        Pusat Informasi &amp; Manajemen Akademik <span class="text-brand">Terpadu &amp; Presisi</span>
                    </h1>

                    <!-- Subtitle -->
                    <p class="text-base sm:text-lg text-on-surface-variant leading-relaxed max-w-2xl mx-auto lg:mx-0 font-medium">
                        Portal operasional digital resmi {{ $pubMadrasah }} untuk pencatatan presensi harian per jam pelajaran, pengelolaan nilai formatif &amp; KKM, penjadwalan anti-bentrok, dan transparansi capaian siswa.
                    </p>

                    <!-- CTA Actions -->
                    <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3 pt-1">
                        <a href="{{ route('portal') }}" class="w-full sm:w-auto min-h-[44px] px-7 py-3.5 bg-brand hover:bg-brand-hover text-white font-extrabold text-sm rounded-xl shadow-md transition-all duration-150 flex items-center justify-center gap-2.5 active:scale-[0.98]">
                            <span>Pilih Gerbang Portal</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                        </a>
                        <a href="{{ \Illuminate\Support\Facades\Route::has('fitur') ? route('fitur') : url('/fitur') }}" class="w-full sm:w-auto min-h-[44px] px-6 py-3.5 bg-surface-container-lowest text-text-main hover:text-brand font-bold text-sm rounded-xl border border-border-default hover:border-brand/40 shadow-xs transition-all duration-150 flex items-center justify-center gap-2">
                            <svg class="w-4 h-4 text-brand" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" /></svg>
                            <span>Jelajahi Fitur</span>
                        </a>
                        <a href="#kampus-man4" class="w-full sm:w-auto min-h-[44px] px-5 py-3.5 text-brand-dark hover:text-brand font-bold text-sm rounded-xl transition-colors flex items-center justify-center gap-1.5">
                            <span>Profil Kampus</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" /></svg>
                        </a>
                    </div>

                    <!-- Institutional Identifiers Strip -->
                    <div class="pt-2 flex flex-wrap items-center justify-center lg:justify-start gap-x-6 gap-y-2 text-xs text-on-surface-variant">
                        <span class="tabular-nums">NPSN: <strong class="text-text-main">{{ $pubSetting->npsn ?: '-' }}</strong></span>
                        <span class="tabular-nums">NSM: <strong class="text-text-main">{{ $pubSetting->nsm ?: '-' }}</strong></span>
                        <span>Standar KKM: <strong class="text-brand-dark tabular-nums">{{ $pubSetting->kkm_default ?? 75 }}</strong></span>
                    </div>
                </div>

                <!-- Right Column: Architectural Campus Showcase & Crest Seal -->
                <div class="lg:col-span-6">
                    <div class="bg-surface-container-lowest rounded-3xl p-3 sm:p-4 border border-border-default shadow-card space-y-3">
                        <!-- Main Hero Photo Viewport -->
                        <div class="relative aspect-[16/10] w-full rounded-2xl overflow-hidden bg-surface-container-low border border-border-default">
                            <img
                                x-show="activePhoto === 'gedung'"
                                src="{{ asset('images/man4jombang/gedung-pembelajaran-terpadu.webp') }}"
                                alt="Gedung Pusat Pembelajaran Terpadu MAN 4 Jombang"
                                class="w-full h-full object-cover"
                                fetchpriority="high"
                            />
                            <img
                                x-show="activePhoto === 'gerbang'"
                                x-cloak
                                src="{{ asset('images/man4jombang/gerbang-man4-jombang.jpg') }}"
                                alt="Gerbang Utama Kementerian Agama RI MAN 4 Jombang Denanyar"
                                class="w-full h-full object-cover"
                            />

                            <!-- Anchored Official Crest Badge Overlay -->
                            <div class="absolute top-2.5 left-2.5 sm:top-3 sm:left-3 flex items-center gap-2 bg-surface p-1.5 pr-3 rounded-2xl border border-border-default shadow-md">
                                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-surface border border-border-default p-0.5 flex items-center justify-center shrink-0 overflow-hidden">
                                    <img src="{{ asset('images/man4jombang/logo-man4-jombang.jpg') }}" alt="Lambang Resmi MAN 4 Jombang" class="w-full h-full object-contain" />
                                </div>
                                <div class="leading-tight">
                                    <span class="block text-[9px] sm:text-[10px] font-extrabold uppercase tracking-wider text-brand">Madrasah Aliyah</span>
                                    <span class="block text-[11px] sm:text-xs font-black text-text-main font-display">{{ $pubMadrasah }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Bottom Caption Bar (clean non-overlapping frame strip) -->
                        <div class="flex items-center justify-between gap-2 bg-text-main text-white px-3.5 py-2.5 rounded-xl">
                            <div class="min-w-0">
                                <p class="text-xs font-bold font-display truncate" x-text="activePhoto === 'gedung' ? 'Gedung Pusat Pembelajaran Terpadu' : 'Gerbang Utama MAN 4 Jombang'"></p>
                                <p class="text-[11px] text-brand-surface truncate" x-text="activePhoto === 'gedung' ? 'Fasilitas belajar terintegrasi SmartAkademik' : 'Jl. KH. Bisri Syansuri 21 Denanyar, Jombang'"></p>
                            </div>
                            <span class="px-2.5 py-1 rounded-lg bg-brand text-white text-[10px] font-extrabold uppercase tracking-wider shrink-0">Denanyar</span>
                        </div>

                        <!-- Interactive Campus Gallery Selector -->
                        <div class="grid grid-cols-2 gap-2.5">
                            <button
                                type="button"
                                @click="activePhoto = 'gedung'"
                                class="min-h-[44px] flex items-center gap-2.5 p-2 rounded-xl border text-left transition-all"
                                :class="activePhoto === 'gedung' ? 'border-brand bg-brand-surface ring-1 ring-brand/20' : 'border-border-default bg-surface-page hover:bg-surface-container-low'"
                            >
                                <img src="{{ asset('images/man4jombang/gedung-pembelajaran-terpadu.webp') }}" alt="Miniatur Gedung Pembelajaran Terpadu" class="w-14 h-10 rounded-lg object-cover shrink-0 border border-border-default" />
                                <div class="min-w-0">
                                    <span class="block text-xs font-bold text-text-main truncate">Gedung Terpadu</span>
                                    <span class="block text-[10px] text-on-surface-variant truncate">Pusat Pembelajaran</span>
                                </div>
                            </button>

                            <button
                                type="button"
                                @click="activePhoto = 'gerbang'"
                                class="min-h-[44px] flex items-center gap-2.5 p-2 rounded-xl border text-left transition-all"
                                :class="activePhoto === 'gerbang' ? 'border-brand bg-brand-surface ring-1 ring-brand/20' : 'border-border-default bg-surface-page hover:bg-surface-container-low'"
                            >
                                <img src="{{ asset('images/man4jombang/gerbang-man4-jombang.jpg') }}" alt="Miniatur Gerbang Utama MAN 4 Jombang" class="w-14 h-10 rounded-lg object-cover shrink-0 border border-border-default" />
                                <div class="min-w-0">
                                    <span class="block text-xs font-bold text-text-main truncate">Gerbang Utama</span>
                                    <span class="block text-[10px] text-on-surface-variant truncate">Komplek Mamba'ul Ma'arif</span>
                                </div>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Live DB Stats Ribbon -->
            <div class="mt-10 sm:mt-14 grid grid-cols-2 md:grid-cols-4 gap-4">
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
                    <div class="text-2xl sm:text-3xl font-extrabold text-status-izin font-display tabular-nums">{{ $pubMapelCount > 0 ? $pubMapelCount : '-' }}</div>
                    <div class="text-xs font-semibold text-on-surface-variant mt-1">Mata Pelajaran Aktif</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Campus & Madrasah Architecture Showcase -->
    <section id="kampus-man4" class="py-16 bg-surface-container-lowest border-b border-border-default">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div class="max-w-2xl">
                    <h2 class="text-xs font-extrabold uppercase tracking-widest text-brand">Lingkungan &amp; Identitas Madrasah</h2>
                    <h3 class="text-2xl sm:text-3xl font-extrabold text-text-main mt-1 font-display">Sinergi Tradisi Pesantren &amp; Tata Kelola Digital</h3>
                    <p class="text-sm text-on-surface-variant mt-2">
                        Berlokasi di jantung PP. Mamba'ul Ma'arif Denanyar, {{ $pubMadrasah }} memadukan pendidikan karakter Islami dengan sistem informasi akademik yang transparan dan cepat.
                    </p>
                </div>
                <a href="{{ \Illuminate\Support\Facades\Route::has('tentang') ? route('tentang') : url('/tentang') }}" class="min-h-[44px] px-5 py-2.5 rounded-xl border border-border-default hover:border-brand/40 bg-surface-page text-xs font-bold text-text-main hover:text-brand transition-colors inline-flex items-center justify-center gap-2 shrink-0">
                    <span>Profil Lengkap Madrasah</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                <!-- Campus Photo 1: Gerbang Utama -->
                <article class="lg:col-span-4 bg-surface-page rounded-2xl border border-border-default overflow-hidden shadow-card flex flex-col">
                    <div class="aspect-[16/10] w-full overflow-hidden bg-surface-container-low">
                        <img src="{{ asset('images/man4jombang/gerbang-man4-jombang.jpg') }}" alt="Gerbang Utama MAN 4 Jombang Denanyar" class="w-full h-full object-cover" loading="lazy" />
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between space-y-3">
                        <div>
                            <span class="inline-flex px-2.5 py-0.5 rounded-md bg-brand-surface text-brand-dark text-[10px] font-bold uppercase tracking-wider">Gerbang Kampus</span>
                            <h4 class="text-base font-bold text-text-main font-display mt-2">Komplek Mamba'ul Ma'arif</h4>
                            <p class="text-xs text-on-surface-variant mt-1 leading-relaxed">
                                {{ $pubSetting->alamat_lengkap ?: "Jl. KH. Bisri Syansuri No. 21, Denanyar, Kec. Jombang, Kabupaten Jombang, Jawa Timur." }}
                            </p>
                        </div>
                        <p class="text-[11px] font-semibold text-brand-dark pt-2 border-t border-border-default">Kementerian Agama Republik Indonesia</p>
                    </div>
                </article>

                <!-- Campus Photo 2: Gedung Pusat Pembelajaran Terpadu -->
                <article class="lg:col-span-5 bg-surface-page rounded-2xl border border-border-default overflow-hidden shadow-card flex flex-col">
                    <div class="aspect-[16/10] w-full overflow-hidden bg-surface-container-low">
                        <img src="{{ asset('images/man4jombang/gedung-pembelajaran-terpadu.webp') }}" alt="Gedung Pusat Pembelajaran Terpadu MAN 4 Jombang" class="w-full h-full object-cover" loading="lazy" />
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between space-y-3">
                        <div>
                            <span class="inline-flex px-2.5 py-0.5 rounded-md bg-status-izin/15 text-status-izin text-[10px] font-bold uppercase tracking-wider">Sarana Akademik</span>
                            <h4 class="text-base font-bold text-text-main font-display mt-2">Gedung Pusat Pembelajaran Terpadu</h4>
                            <p class="text-xs text-on-surface-variant mt-1 leading-relaxed">
                                Sentra kegiatan belajar mengajar modern, asesmen madrasah, dan ruang pembinaan prestasi akademik siswa lintas peminatan.
                            </p>
                        </div>
                        <p class="text-[11px] font-semibold text-on-surface-variant pt-2 border-t border-border-default tabular-nums">
                            Durasi KBM: {{ $pubSetting->durasi_jam_kbm ?? 45 }} Menit / Jam Pelajaran
                        </p>
                    </div>
                </article>

                <!-- Institutional Crest & Operational Summary Card -->
                <aside class="lg:col-span-3 bg-brand-dark text-white rounded-2xl p-6 shadow-card flex flex-col justify-between space-y-6">
                    <div class="space-y-4">
                        <div class="w-16 h-16 rounded-2xl bg-surface p-1.5 shadow-md flex items-center justify-center overflow-hidden">
                            <img src="{{ asset('images/man4jombang/logo-man4-jombang.jpg') }}" alt="Lambang Resmi MAN 4 Jombang" class="w-full h-full object-contain" loading="lazy" />
                        </div>
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-widest text-brand-surface/80">Identitas Satuan Pendidikan</p>
                            <h4 class="text-lg font-extrabold font-display mt-1">{{ $pubMadrasah }}</h4>
                        </div>
                        <dl class="space-y-2.5 text-xs border-t border-brand pt-4">
                            <div class="flex items-center justify-between gap-2">
                                <dt class="text-brand-surface/80">Kepala</dt>
                                <dd class="font-bold text-right truncate">{{ $pubSetting->kepala_madrasah ?: '-' }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <dt class="text-brand-surface/80">Semester</dt>
                                <dd class="font-bold">{{ $pubSetting->semester_aktif ?? 'Ganjil' }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <dt class="text-brand-surface/80">Tahun Ajaran</dt>
                                <dd class="font-bold tabular-nums">{{ $pubSetting->tahun_ajaran ?: '-' }}</dd>
                            </div>
                        </dl>
                    </div>

                    <a href="{{ \Illuminate\Support\Facades\Route::has('kalender') ? route('kalender') : url('/kalender') }}" class="min-h-[44px] px-4 py-2.5 rounded-xl bg-brand hover:bg-brand-hover text-white text-xs font-bold border border-brand-surface/40 inline-flex items-center justify-center gap-2 transition-colors">
                        <span>Kalender &amp; Agenda Ujian</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                    </a>
                </aside>
            </div>
        </div>
    </section>

    <!-- 3 Role Entry Cards Section -->
    <section class="py-16 bg-surface-page border-b border-border-default">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <h2 class="text-xs font-extrabold uppercase tracking-widest text-brand">Akses Cepat Pengguna</h2>
                <h3 class="text-2xl sm:text-3xl font-extrabold text-text-main mt-1 font-display">Masuk Berdasarkan Peran Anda</h3>
                <p class="text-sm text-on-surface-variant mt-2">Pilih ruang kerja yang sesuai untuk mulai mengelola aktivitas pembelajaran.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Card 1: Guru -->
                <div class="bg-surface-container-lowest rounded-2xl p-6 sm:p-8 border border-border-default shadow-card flex flex-col justify-between group">
                    <div class="space-y-4">
                        <div class="w-12 h-12 rounded-2xl bg-brand-surface text-brand-dark flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" /></svg>
                        </div>
                        <h4 class="text-xl font-bold text-text-main font-display">Guru Pengampu</h4>
                        <p class="text-xs text-on-surface-variant leading-relaxed">
                            Input presensi kelas instan per jam pelajaran, rekam nilai tugas &amp; ulangan harian, dan pantau jadwal mengajar harian Anda.
                        </p>
                    </div>
                    <a href="{{ route('login', ['role' => 'guru']) }}" class="mt-6 min-h-[44px] inline-flex items-center justify-between px-4 py-2.5 bg-surface-page text-brand-dark text-xs font-bold rounded-xl border border-brand/20 hover:bg-brand hover:text-white transition-all shadow-xs active:scale-[0.98]">
                        <span>Masuk Portal Guru</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                    </a>
                </div>

                <!-- Card 2: Siswa -->
                <div class="bg-surface-container-lowest rounded-2xl p-6 sm:p-8 border border-border-default shadow-card flex flex-col justify-between group">
                    <div class="space-y-4">
                        <div class="w-12 h-12 rounded-2xl bg-status-sakit/15 text-status-sakit flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" /></svg>
                        </div>
                        <h4 class="text-xl font-bold text-text-main font-display">Siswa Madrasah</h4>
                        <p class="text-xs text-on-surface-variant leading-relaxed">
                            Cek jadwal KBM kelas, pantau rekap kehadiran mandiri dengan indikator progres, dan lihat capaian nilai formatif berkala.
                        </p>
                    </div>
                    <a href="{{ route('login', ['role' => 'siswa']) }}" class="mt-6 min-h-[44px] inline-flex items-center justify-between px-4 py-2.5 bg-surface-page text-status-sakit text-xs font-bold rounded-xl border border-status-sakit/50 hover:bg-status-sakit hover:text-white transition-all shadow-xs active:scale-[0.98]">
                        <span>Masuk Portal Siswa</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                    </a>
                </div>

                <!-- Card 3: Admin & Waka -->
                <div class="bg-surface-container-lowest rounded-2xl p-6 sm:p-8 border border-border-default shadow-card flex flex-col justify-between group">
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
                        <a href="{{ route('login', ['role' => 'waka']) }}" class="min-h-[44px] inline-flex items-center justify-center px-3 py-2.5 bg-surface-page text-text-main text-xs font-bold rounded-xl border border-border-default hover:border-status-izin/50 transition-all shadow-xs active:scale-[0.98]">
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
    <section class="py-16 sm:py-20 bg-surface-container-lowest border-b border-border-default">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <h2 class="text-xs font-extrabold uppercase tracking-widest text-brand">Keunggulan Ekosistem</h2>
                <h3 class="text-2xl sm:text-4xl font-extrabold text-text-main mt-1 font-display">Solusi Terpadu Kebutuhan Akademik</h3>
                <p class="text-sm text-on-surface-variant mt-2">Didesain khusus menyesuaikan ritme pembelajaran madrasah dan penggunaan seluler guru di kelas.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Bento 1: Presensi Instan (2 Cols) -->
                <div class="md:col-span-2 bg-surface-page rounded-3xl p-8 border border-border-default shadow-card flex flex-col justify-between">
                    <div class="space-y-3 max-w-lg">
                        <span class="inline-flex px-3 py-1 rounded-full bg-brand-surface text-brand-dark text-[10px] font-bold uppercase tracking-wider">Presensi Cepat</span>
                        <h4 class="text-2xl font-bold text-text-main font-display">Pencatatan Kehadiran Cepat Tanpa Kertas</h4>
                        <p class="text-xs text-on-surface-variant leading-relaxed">
                            Guru menandai presensi siswa langsung per jam pelajaran dengan tombol sentuh 44px Hadir, Izin, Sakit, Alfa. Terhubung langsung ke rekap bulanan madrasah.
                        </p>
                    </div>
                    <div class="pt-6 grid grid-cols-3 gap-3">
                        <div class="bg-surface-container-lowest p-3.5 rounded-xl border border-border-default text-center">
                            <span class="text-xs font-bold text-status-hadir">Isi Sisa Hadir</span>
                            <p class="text-[10px] text-on-surface-variant mt-0.5">Rekam &lt; 60 Detik</p>
                        </div>
                        <div class="bg-surface-container-lowest p-3.5 rounded-xl border border-border-default text-center">
                            <span class="text-xs font-bold text-status-sakit">Catatan Khusus</span>
                            <p class="text-[10px] text-on-surface-variant mt-0.5">Keterangan Izin/Sakit</p>
                        </div>
                        <div class="bg-surface-container-lowest p-3.5 rounded-xl border border-border-default text-center">
                            <span class="text-xs font-bold text-status-izin">Export CSV</span>
                            <p class="text-[10px] text-on-surface-variant mt-0.5">Siap Cetak Rekap</p>
                        </div>
                    </div>
                </div>

                <!-- Bento 2: Penilaian Formatif -->
                <div class="bg-surface-page rounded-3xl p-8 border border-border-default shadow-card flex flex-col justify-between">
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
                <div class="bg-surface-page rounded-3xl p-8 border border-border-default shadow-card flex flex-col justify-between">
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
                <div class="md:col-span-2 bg-surface-page rounded-3xl p-8 border border-border-default shadow-card flex flex-col justify-between">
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

    <!-- Live Academic Agenda & Student Achievements Feed -->
    <section class="py-16 bg-surface-page">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Upcoming Assessments -->
            <div class="bg-surface-container-lowest rounded-3xl border border-border-default shadow-card p-6 sm:p-8 flex flex-col justify-between space-y-5">
                <div class="space-y-4">
                    <div class="flex items-center justify-between gap-2 pb-3 border-b border-border-default">
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-brand">Kalender Madrasah</span>
                            <h3 class="text-xl font-bold text-text-main font-display">Agenda Ujian &amp; Asesmen</h3>
                        </div>
                        <a href="{{ \Illuminate\Support\Facades\Route::has('kalender') ? route('kalender') : url('/kalender') }}" class="text-xs font-bold text-brand hover:underline whitespace-nowrap">Lihat Semua &rarr;</a>
                    </div>

                    @if($pubEvents->isNotEmpty())
                        <div class="space-y-3">
                            @foreach($pubEvents as $ev)
                                <div class="p-3.5 rounded-2xl bg-surface-page border border-border-default flex items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="text-sm font-bold text-text-main truncate">{{ $ev->nama }}</p>
                                        <p class="text-xs text-on-surface-variant truncate">{{ $ev->jenis }} &bull; {{ $ev->ruangan ?: '-' }} &bull; {{ $ev->waktu ?: '-' }}</p>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-lg bg-brand-surface text-brand-dark text-[11px] font-bold whitespace-nowrap tabular-nums shrink-0">
                                        {{ \Illuminate\Support\Carbon::parse($ev->tanggal)->translatedFormat('d M') }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <x-empty-state title="Belum ada agenda terjadwal" description="Agenda ujian akan muncul otomatis setelah dijadwalkan oleh Admin TU atau Waka Kurikulum." />
                    @endif
                </div>
            </div>

            <!-- Recent Student Achievements -->
            <div class="bg-surface-container-lowest rounded-3xl border border-border-default shadow-card p-6 sm:p-8 flex flex-col justify-between space-y-5">
                <div class="space-y-4">
                    <div class="flex items-center justify-between gap-2 pb-3 border-b border-border-default">
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-status-izin">Rekam Prestasi</span>
                            <h3 class="text-xl font-bold text-text-main font-display">Galeri Prestasi Siswa</h3>
                        </div>
                        <a href="{{ \Illuminate\Support\Facades\Route::has('prestasi') ? route('prestasi') : url('/prestasi') }}" class="text-xs font-bold text-brand hover:underline whitespace-nowrap">Galeri Lengkap &rarr;</a>
                    </div>

                    @if($pubPrestasi->isNotEmpty())
                        <div class="space-y-3">
                            @foreach($pubPrestasi as $pr)
                                <div class="p-3.5 rounded-2xl bg-surface-page border border-border-default flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="text-sm font-bold text-text-main truncate">{{ $pr->judul }}</p>
                                        <p class="text-xs text-on-surface-variant mt-0.5">{{ $pr->nama_siswa }} ({{ $pr->kelas_nama }}) &bull; {{ $pr->kategori }}</p>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-lg bg-status-izin/15 text-status-izin text-[10px] font-bold uppercase tracking-wider whitespace-nowrap shrink-0">
                                        {{ $pr->tingkat }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <x-empty-state title="Arsip prestasi sedang diperbarui" description="Capaian kejuaraan akademik, sains, dan keagamaan siswa akan tampil di sini." />
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Bottom CTA Banner with Official Crest Seal -->
    <section class="py-16 sm:py-20 bg-brand-dark text-white relative overflow-hidden">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6 relative z-10">
            <div class="w-16 h-16 mx-auto rounded-2xl bg-surface p-1.5 shadow-md flex items-center justify-center overflow-hidden">
                <img src="{{ asset('images/man4jombang/logo-man4-jombang.jpg') }}" alt="Logo Resmi MAN 4 Jombang" class="w-full h-full object-contain" loading="lazy" />
            </div>
            <h3 class="text-2xl sm:text-4xl font-extrabold font-display tracking-tight">
                Mulai Operasional Akademik {{ $pubMadrasah }} Sekarang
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
