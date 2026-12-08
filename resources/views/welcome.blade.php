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

    <!-- Hero Section with Official Crest & Campus Visual Switcher -->
    <section class="relative pt-10 pb-14 sm:pt-14 sm:pb-20 bg-brand-surface border-b border-border-default" x-data="{ activePhoto: 'gedung' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <div class="lg:col-span-6 space-y-5 text-center lg:text-left">
                    <div class="inline-flex items-center gap-3.5 px-4 py-2.5 rounded-xl bg-surface-container-lowest border border-border-default shadow-card text-left mx-auto lg:mx-0">
                        <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-lg bg-white border border-border-default p-1 flex items-center justify-center shrink-0 overflow-hidden">
                            <img src="{{ asset('images/man4jombang/logo-man4-jombang.jpg') }}" width="489" height="408" alt="Logo Resmi MAN 4 Jombang" class="w-full h-full object-contain" fetchpriority="high" />
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-brand-dark">Kementerian Agama RI</p>
                            <p class="text-sm font-extrabold text-text-main font-display leading-tight">{{ $pubMadrasah }}</p>
                            <p class="text-[11px] font-medium text-on-surface-variant">PP. Mamba'ul Ma'arif Denanyar &bull; {{ $pubSetting->semester_aktif ?? 'Ganjil' }} {{ $pubSetting->tahun_ajaran ?? '' }}</p>
                        </div>
                    </div>

                    <h1 class="text-3xl sm:text-5xl font-black text-text-main tracking-tight font-display leading-[1.12]">
                        Pusat Informasi &amp; Manajemen Akademik <span class="text-brand">{{ $pubMadrasah }}</span>
                    </h1>

                    <p class="text-base sm:text-lg text-on-surface-variant leading-relaxed max-w-2xl mx-auto lg:mx-0">
                        Portal operasional resmi {{ $pubMadrasah }} untuk pencatatan presensi harian per jam pelajaran, pengelolaan nilai formatif dan KKM, penjadwalan anti-bentrok, serta pemantauan capaian siswa.
                    </p>

                    <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3 pt-1">
                        <a href="{{ route('portal') }}" class="w-full sm:w-auto min-h-[44px] px-7 py-3 bg-brand hover:bg-brand-hover text-white font-bold text-sm rounded-xl shadow-xs transition-colors flex items-center justify-center gap-2">
                            <span>Pilih Gerbang Portal</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                        </a>
                        <a href="{{ \Illuminate\Support\Facades\Route::has('fitur') ? route('fitur') : url('/fitur') }}" class="w-full sm:w-auto min-h-[44px] px-6 py-3 bg-surface-container-lowest text-text-main hover:text-brand font-bold text-sm rounded-xl border border-border-default hover:border-brand/40 shadow-xs transition-colors flex items-center justify-center">
                            Lihat Daftar Modul
                        </a>
                        <a href="#kampus-man4" class="w-full sm:w-auto min-h-[44px] px-4 py-3 text-brand-dark hover:underline font-bold text-sm rounded-xl transition-colors flex items-center justify-center">
                            Profil Kampus
                        </a>
                    </div>

                    <div class="pt-2 flex flex-wrap items-center justify-center lg:justify-start gap-x-6 gap-y-2 text-xs text-on-surface-variant">
                        <span class="tabular-nums">NPSN: <strong class="text-text-main">{{ $pubSetting->npsn ?: '-' }}</strong></span>
                        <span class="tabular-nums">NSM: <strong class="text-text-main">{{ $pubSetting->nsm ?: '-' }}</strong></span>
                        <span>Standar KKM: <strong class="text-brand-dark tabular-nums">{{ $pubSetting->kkm_default ?? 75 }}</strong></span>
                    </div>
                </div>

                <!-- Right Column: Campus Showcase Switcher -->
                <div class="lg:col-span-6">
                    <div class="bg-surface-container-lowest rounded-2xl p-3 sm:p-4 border border-border-default shadow-card space-y-3">
                        <div class="relative aspect-[16/10] w-full rounded-xl overflow-hidden bg-surface-container-low border border-border-default">
                            <img
                                x-show="activePhoto === 'gedung'"
                                src="{{ asset('images/man4jombang/gedung-pembelajaran-terpadu.webp') }}"
                                width="1200"
                                height="800"
                                alt="Gedung Pusat Pembelajaran Terpadu MAN 4 Jombang"
                                class="w-full h-full object-cover"
                                fetchpriority="high"
                            />
                            <img
                                x-show="activePhoto === 'gerbang'"
                                x-cloak
                                src="{{ asset('images/man4jombang/gerbang-man4-jombang.jpg') }}"
                                width="781"
                                height="441"
                                alt="Gerbang Utama Kementerian Agama RI MAN 4 Jombang Denanyar"
                                class="w-full h-full object-cover"
                                decoding="async"
                            />

                            <div class="absolute top-2.5 left-2.5 sm:top-3 sm:left-3 flex items-center gap-2 bg-surface-container-lowest p-1.5 pr-3 rounded-xl border border-border-default shadow-md">
                                <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg bg-white border border-border-default p-0.5 flex items-center justify-center shrink-0 overflow-hidden">
                                    <img src="{{ asset('images/man4jombang/logo-man4-jombang.jpg') }}" width="489" height="408" alt="Lambang Resmi MAN 4 Jombang" class="w-full h-full object-contain" />
                                </div>
                                <div class="leading-tight">
                                    <span class="block text-[10px] font-extrabold uppercase tracking-wider text-brand">Madrasah Aliyah</span>
                                    <span class="block text-[11px] sm:text-xs font-black text-text-main font-display">{{ $pubMadrasah }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-2 bg-slate-900 text-white px-3.5 py-2.5 rounded-xl">
                            <div class="min-w-0">
                                <p class="text-xs font-bold font-display truncate" x-text="activePhoto === 'gedung' ? 'Gedung Pusat Pembelajaran Terpadu' : 'Gerbang Utama MAN 4 Jombang'"></p>
                                <p class="text-[11px] text-slate-300 truncate" x-text="activePhoto === 'gedung' ? 'Fasilitas belajar terintegrasi SmartAkademik' : 'Jl. KH. Bisri Syansuri 21 Denanyar, Jombang'"></p>
                            </div>
                            <span class="px-2.5 py-1 rounded-lg bg-brand text-white text-[10px] font-extrabold uppercase tracking-wider shrink-0">Denanyar</span>
                        </div>

                        <div class="grid grid-cols-2 gap-2.5">
                            <button
                                type="button"
                                @click="activePhoto = 'gedung'"
                                :aria-pressed="(activePhoto === 'gedung').toString()"
                                class="min-h-[44px] flex items-center gap-2.5 p-2 rounded-xl border text-left transition-colors"
                                :class="activePhoto === 'gedung' ? 'border-brand bg-brand-surface ring-1 ring-brand/20' : 'border-border-default bg-surface-page hover:bg-surface-container-low'"
                            >
                                <img src="{{ asset('images/man4jombang/gedung-pembelajaran-terpadu.webp') }}" width="1200" height="800" alt="Miniatur Gedung Pembelajaran Terpadu" class="w-14 h-10 rounded-lg object-cover shrink-0 border border-border-default" decoding="async" />
                                <div class="min-w-0">
                                    <span class="block text-xs font-bold text-text-main truncate">Gedung Terpadu</span>
                                    <span class="block text-[11px] text-on-surface-variant truncate">Pusat Pembelajaran</span>
                                </div>
                            </button>

                            <button
                                type="button"
                                @click="activePhoto = 'gerbang'"
                                :aria-pressed="(activePhoto === 'gerbang').toString()"
                                class="min-h-[44px] flex items-center gap-2.5 p-2 rounded-xl border text-left transition-colors"
                                :class="activePhoto === 'gerbang' ? 'border-brand bg-brand-surface ring-1 ring-brand/20' : 'border-border-default bg-surface-page hover:bg-surface-container-low'"
                            >
                                <img src="{{ asset('images/man4jombang/gerbang-man4-jombang.jpg') }}" width="781" height="441" alt="Miniatur Gerbang Utama MAN 4 Jombang" class="w-14 h-10 rounded-lg object-cover shrink-0 border border-border-default" decoding="async" />
                                <div class="min-w-0">
                                    <span class="block text-xs font-bold text-text-main truncate">Gerbang Utama</span>
                                    <span class="block text-[11px] text-on-surface-variant truncate">Komplek Mamba'ul Ma'arif</span>
                                </div>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Live DB Stats Strip -->
            <div class="mt-10 sm:mt-14 grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-surface-container-lowest rounded-xl p-5 border border-border-default shadow-card text-center">
                    <div class="text-2xl sm:text-3xl font-extrabold text-brand font-display tabular-nums">{{ $pubSiswaCount > 0 ? $pubSiswaCount : '-' }}</div>
                    <div class="text-xs font-semibold text-on-surface-variant mt-1">Siswa Terdaftar</div>
                </div>
                <div class="bg-surface-container-lowest rounded-xl p-5 border border-border-default shadow-card text-center">
                    <div class="text-2xl sm:text-3xl font-extrabold text-brand font-display tabular-nums">{{ $pubGuruCount > 0 ? $pubGuruCount : '-' }}</div>
                    <div class="text-xs font-semibold text-on-surface-variant mt-1">Tenaga Pendidik</div>
                </div>
                <div class="bg-surface-container-lowest rounded-xl p-5 border border-border-default shadow-card text-center">
                    <div class="text-2xl sm:text-3xl font-extrabold text-brand font-display tabular-nums">{{ $pubKelasCount > 0 ? $pubKelasCount : '-' }}</div>
                    <div class="text-xs font-semibold text-on-surface-variant mt-1">Rombel Kelas Aktif</div>
                </div>
                <div class="bg-surface-container-lowest rounded-xl p-5 border border-border-default shadow-card text-center">
                    <div class="text-2xl sm:text-3xl font-extrabold text-status-izin font-display tabular-nums">{{ $pubMapelCount > 0 ? $pubMapelCount : '-' }}</div>
                    <div class="text-xs font-semibold text-on-surface-variant mt-1">Mata Pelajaran Aktif</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Campus & Institutional Profile -->
    <section id="kampus-man4" class="py-14 sm:py-16 bg-surface-container-lowest border-b border-border-default">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div class="max-w-2xl">
                    <p class="text-xs font-bold uppercase tracking-wider text-brand">Lingkungan &amp; Identitas Madrasah</p>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-text-main mt-1 font-display">Sinergi Tradisi Pesantren &amp; Tata Kelola Akademik</h2>
                    <p class="text-sm text-on-surface-variant mt-2 leading-relaxed">
                        Berlokasi di Komplek PP. Mamba'ul Ma'arif Denanyar, {{ $pubMadrasah }} memadukan pendidikan karakter Islami dengan pencatatan akademik yang tertib dan terukur.
                    </p>
                </div>
                <a href="{{ \Illuminate\Support\Facades\Route::has('tentang') ? route('tentang') : url('/tentang') }}" class="min-h-[44px] px-5 py-2.5 rounded-xl border border-border-default hover:border-brand/40 bg-surface-page text-xs font-bold text-text-main hover:text-brand transition-colors inline-flex items-center justify-center shrink-0">
                    Profil Lengkap Madrasah
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                <article class="lg:col-span-4 bg-surface-page rounded-2xl border border-border-default overflow-hidden shadow-card flex flex-col">
                    <div class="aspect-[16/10] w-full overflow-hidden bg-surface-container-low">
                        <img src="{{ asset('images/man4jombang/gerbang-man4-jombang.jpg') }}" width="781" height="441" alt="Gerbang Utama MAN 4 Jombang Denanyar" class="w-full h-full object-cover" loading="lazy" decoding="async" />
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between space-y-3">
                        <div>
                            <span class="inline-flex px-2.5 py-0.5 rounded-md bg-brand-surface text-brand-dark text-[10px] font-bold uppercase tracking-wider">Gerbang Kampus</span>
                            <h3 class="text-base font-bold text-text-main font-display mt-2">Komplek Mamba'ul Ma'arif</h3>
                            <p class="text-xs text-on-surface-variant mt-1 leading-relaxed">
                                {{ $pubSetting->alamat_lengkap ?: "Jl. KH. Bisri Syansuri No. 21, Denanyar, Kec. Jombang, Kabupaten Jombang, Jawa Timur." }}
                            </p>
                        </div>
                        <p class="text-[11px] font-semibold text-brand-dark pt-2 border-t border-border-default">Kementerian Agama Republik Indonesia</p>
                    </div>
                </article>

                <article class="lg:col-span-5 bg-surface-page rounded-2xl border border-border-default overflow-hidden shadow-card flex flex-col">
                    <div class="aspect-[16/10] w-full overflow-hidden bg-surface-container-low">
                        <img src="{{ asset('images/man4jombang/gedung-pembelajaran-terpadu.webp') }}" width="1200" height="800" alt="Gedung Pusat Pembelajaran Terpadu MAN 4 Jombang" class="w-full h-full object-cover" loading="lazy" decoding="async" />
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between space-y-3">
                        <div>
                            <span class="inline-flex px-2.5 py-0.5 rounded-md bg-status-izin/15 text-status-izin text-[10px] font-bold uppercase tracking-wider">Sarana Akademik</span>
                            <h3 class="text-base font-bold text-text-main font-display mt-2">Gedung Pusat Pembelajaran Terpadu</h3>
                            <p class="text-xs text-on-surface-variant mt-1 leading-relaxed">
                                Sentra kegiatan belajar mengajar, asesmen madrasah, dan ruang pembinaan prestasi akademik siswa lintas peminatan.
                            </p>
                        </div>
                        <p class="text-[11px] font-semibold text-on-surface-variant pt-2 border-t border-border-default tabular-nums">
                            Durasi KBM: {{ $pubSetting->durasi_jam_kbm ?? 45 }} Menit / Jam Pelajaran
                        </p>
                    </div>
                </article>

                <aside class="lg:col-span-3 bg-brand-dark text-white rounded-2xl p-6 shadow-card flex flex-col justify-between space-y-6">
                    <div class="space-y-4">
                        <div class="w-14 h-14 rounded-xl bg-white p-1.5 shadow-xs flex items-center justify-center overflow-hidden">
                            <img src="{{ asset('images/man4jombang/logo-man4-jombang.jpg') }}" width="489" height="408" alt="Lambang Resmi MAN 4 Jombang" class="w-full h-full object-contain" loading="lazy" decoding="async" />
                        </div>
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-100">Identitas Satuan Pendidikan</p>
                            <h3 class="text-lg font-extrabold font-display mt-1">{{ $pubMadrasah }}</h3>
                        </div>
                        <dl class="space-y-2.5 text-xs border-t border-white/20 pt-4">
                            <div class="flex items-center justify-between gap-2">
                                <dt class="text-emerald-100">Kepala</dt>
                                <dd class="font-bold text-right truncate">{{ $pubSetting->kepala_madrasah ?: '-' }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <dt class="text-emerald-100">Semester</dt>
                                <dd class="font-bold">{{ $pubSetting->semester_aktif ?? 'Ganjil' }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <dt class="text-emerald-100">Tahun Ajaran</dt>
                                <dd class="font-bold tabular-nums">{{ $pubSetting->tahun_ajaran ?: '-' }}</dd>
                            </div>
                        </dl>
                    </div>

                    <a href="{{ \Illuminate\Support\Facades\Route::has('kalender') ? route('kalender') : url('/kalender') }}" class="min-h-[44px] px-4 py-2.5 rounded-xl bg-brand hover:bg-brand-hover text-white text-xs font-bold border border-white/30 inline-flex items-center justify-center transition-colors">
                        Kalender &amp; Agenda Ujian
                    </a>
                </aside>
            </div>
        </div>
    </section>

    <!-- Role Entry Strip -->
    <section class="py-14 sm:py-16 bg-surface-page border-b border-border-default">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-10">
                <p class="text-xs font-bold uppercase tracking-wider text-brand">Akses Cepat Pengguna</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-text-main mt-1 font-display">Masuk Berdasarkan Peran Anda</h2>
                <p class="text-sm text-on-surface-variant mt-2">Pilih ruang kerja sesuai tugas harian Anda di madrasah.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <article class="bg-surface-container-lowest rounded-2xl p-6 sm:p-7 border border-border-default shadow-card flex flex-col justify-between">
                    <div class="space-y-3.5">
                        <div class="w-11 h-11 rounded-xl bg-brand-surface text-brand-dark flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" /></svg>
                        </div>
                        <h3 class="text-lg font-bold text-text-main font-display">Guru Pengampu</h3>
                        <p class="text-xs text-on-surface-variant leading-relaxed">
                            Catat presensi kelas per jam pelajaran, rekam nilai tugas dan ulangan harian, serta pantau jadwal mengajar harian Anda.
                        </p>
                    </div>
                    <a href="{{ route('login', ['role' => 'guru']) }}" class="mt-6 min-h-[44px] inline-flex items-center justify-center px-4 py-2.5 bg-brand hover:bg-brand-hover text-white text-xs font-bold rounded-xl transition-colors shadow-xs">
                        Masuk Portal Guru
                    </a>
                </article>

                <article class="bg-surface-container-lowest rounded-2xl p-6 sm:p-7 border border-border-default shadow-card flex flex-col justify-between">
                    <div class="space-y-3.5">
                        <div class="w-11 h-11 rounded-xl bg-status-sakit/15 text-status-sakit flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" /></svg>
                        </div>
                        <h3 class="text-lg font-bold text-text-main font-display">Siswa Madrasah</h3>
                        <p class="text-xs text-on-surface-variant leading-relaxed">
                            Cek jadwal KBM kelas, pantau rekap kehadiran mandiri dengan indikator progres, dan lihat capaian nilai formatif berkala.
                        </p>
                    </div>
                    <a href="{{ route('login', ['role' => 'siswa']) }}" class="mt-6 min-h-[44px] inline-flex items-center justify-center px-4 py-2.5 bg-surface-page text-status-sakit text-xs font-bold rounded-xl border border-status-sakit/50 hover:bg-status-sakit hover:text-white transition-colors">
                        Masuk Portal Siswa
                    </a>
                </article>

                <article class="bg-surface-container-lowest rounded-2xl p-6 sm:p-7 border border-border-default shadow-card flex flex-col justify-between">
                    <div class="space-y-3.5">
                        <div class="w-11 h-11 rounded-xl bg-status-izin/15 text-status-izin flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 1 0 7.5 7.5h-7.5V6Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0 0 13.5 3v7.5Z" /></svg>
                        </div>
                        <h3 class="text-lg font-bold text-text-main font-display">Waka &amp; Tata Usaha</h3>
                        <p class="text-xs text-on-surface-variant leading-relaxed">
                            Akses analitik kehadiran mingguan, matriks harian 1 sampai 31, deteksi bentrok jadwal, manajemen master data, dan ekspor CSV.
                        </p>
                    </div>
                    <div class="mt-6 grid grid-cols-2 gap-2">
                        <a href="{{ route('login', ['role' => 'waka']) }}" class="min-h-[44px] inline-flex items-center justify-center px-3 py-2.5 bg-surface-page text-text-main text-xs font-bold rounded-xl border border-border-default hover:border-status-izin/50 transition-colors">
                            Portal Waka
                        </a>
                        <a href="{{ route('login', ['role' => 'admin']) }}" class="min-h-[44px] inline-flex items-center justify-center px-3 py-2.5 bg-status-izin text-white text-xs font-bold rounded-xl hover:brightness-95 transition-all">
                            Portal Admin
                        </a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- Core Operational Workflow (Flagship Attendance + Supporting Modules) -->
    <section class="py-14 sm:py-20 bg-surface-container-lowest border-b border-border-default">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="max-w-2xl">
                <p class="text-xs font-bold uppercase tracking-wider text-brand">Modul Utama SmartAkademik</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-text-main mt-1 font-display">Alur Kerja Harian Guru, Waka, dan Tata Usaha</h2>
                <p class="text-sm text-on-surface-variant mt-2 leading-relaxed">Disusun mengikuti ritme KBM madrasah agar pencatatan di kelas cepat di ponsel dan rekap di ruang kurikulum akurat di desktop.</p>
            </div>

            <!-- Flagship Classroom Attendance Band -->
            <div class="bg-surface-page rounded-2xl p-6 sm:p-8 border border-border-default shadow-card grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                <div class="lg:col-span-7 space-y-3">
                    <span class="inline-flex px-2.5 py-1 rounded-md bg-brand-surface text-brand-dark text-[11px] font-bold uppercase tracking-wider">Modul Prioritas Kelas</span>
                    <h3 class="text-xl sm:text-2xl font-bold text-text-main font-display">Presensi Harian Per Jam Pelajaran</h3>
                    <p class="text-sm text-on-surface-variant leading-relaxed">
                        Guru menandai kehadiran siswa langsung per jam mengajar dengan target sentuh minimum 44px untuk status Hadir, Izin, Sakit, dan Alfa. Data terhubung ke matriks bulanan Waka Kurikulum tanpa rekap ulang.
                    </p>
                </div>
                <div class="lg:col-span-5 grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-1 gap-2.5">
                    <div class="bg-surface-container-lowest p-3.5 rounded-xl border border-border-default flex items-center justify-between gap-2">
                        <span class="text-xs font-bold text-status-hadir">Isi Sisa Hadir</span>
                        <span class="text-[11px] text-on-surface-variant">Target &lt; 60 detik</span>
                    </div>
                    <div class="bg-surface-container-lowest p-3.5 rounded-xl border border-border-default flex items-center justify-between gap-2">
                        <span class="text-xs font-bold text-status-sakit">Catatan Ketidakhadiran</span>
                        <span class="text-[11px] text-on-surface-variant">Izin &amp; keterangan medis</span>
                    </div>
                    <div class="bg-surface-container-lowest p-3.5 rounded-xl border border-border-default flex items-center justify-between gap-2">
                        <span class="text-xs font-bold text-status-izin">Export CSV Terstruktur</span>
                        <span class="text-[11px] text-on-surface-variant">Siap cetak laporan</span>
                    </div>
                </div>
            </div>

            <!-- Supporting Operational Capabilities (Structured 3-Row Editorial List) -->
            <div class="divide-y divide-border-default border-y border-border-default">
                <div class="py-6 grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
                    <div class="md:col-span-4">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-status-izin">Penilaian Formatif</span>
                        <h3 class="text-lg font-bold text-text-main font-display mt-0.5">Nilai Tugas &amp; Ulangan Harian</h3>
                    </div>
                    <p class="md:col-span-6 text-sm text-on-surface-variant leading-relaxed">
                        Pencatatan nilai tugas dan ulangan harian skala 0 sampai 100 dengan kalkulasi rata-rata kelas dan deteksi ketuntasan otomatis terhadap standar KKM madrasah.
                    </p>
                    <div class="md:col-span-2 md:text-right">
                        <span class="inline-flex px-3 py-1 rounded-lg bg-brand-surface text-brand-dark text-xs font-bold">Validasi KKM</span>
                    </div>
                </div>

                <div class="py-6 grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
                    <div class="md:col-span-4">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-status-sakit">Manajemen Jadwal</span>
                        <h3 class="text-lg font-bold text-text-main font-display mt-0.5">Deteksi Bentrok &amp; Grid Mingguan</h3>
                    </div>
                    <p class="md:col-span-6 text-sm text-on-surface-variant leading-relaxed">
                        Sistem memeriksa bentrok jam mengajar guru dan rombel kelas sebelum jadwal disimpan, dilengkapi tampilan grid mingguan Senin sampai Sabtu.
                    </p>
                    <div class="md:col-span-2 md:text-right">
                        <span class="inline-flex px-3 py-1 rounded-lg bg-status-sakit/15 text-status-sakit text-xs font-bold">Nol Konflik</span>
                    </div>
                </div>

                <div class="py-6 grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
                    <div class="md:col-span-4">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-brand">Supervisi &amp; Master Data</span>
                        <h3 class="text-lg font-bold text-text-main font-display mt-0.5">Panel Monitoring Waka &amp; Admin TU</h3>
                    </div>
                    <p class="md:col-span-6 text-sm text-on-surface-variant leading-relaxed">
                        Pantau tren kehadiran 6 minggu terakhir, rombel yang membutuhkan tindak lanjut, capaian per mata pelajaran, dan impor data massal Excel atau CSV.
                    </p>
                    <div class="md:col-span-2 md:text-right">
                        <a href="{{ route('login', ['role' => 'waka']) }}" class="min-h-[44px] inline-flex items-center justify-center px-4 py-2 bg-brand hover:bg-brand-hover text-white text-xs font-bold rounded-xl transition-colors">
                            Buka Panel Waka
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Live Academic Agenda & Student Achievements Feed -->
    <section class="py-14 sm:py-16 bg-surface-page">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="bg-surface-container-lowest rounded-2xl border border-border-default shadow-card p-6 sm:p-7 flex flex-col justify-between space-y-5">
                <div class="space-y-4">
                    <div class="flex items-center justify-between gap-2 pb-3 border-b border-border-default">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-brand">Kalender Madrasah</p>
                            <h2 class="text-xl font-bold text-text-main font-display">Agenda Ujian &amp; Asesmen</h2>
                        </div>
                        <a href="{{ \Illuminate\Support\Facades\Route::has('kalender') ? route('kalender') : url('/kalender') }}" class="min-h-[44px] inline-flex items-center text-xs font-bold text-brand hover:underline whitespace-nowrap">Lihat Semua</a>
                    </div>

                    @if($pubEvents->isNotEmpty())
                        <div class="space-y-3">
                            @foreach($pubEvents as $ev)
                                <div class="p-3.5 rounded-xl bg-surface-page border border-border-default flex items-center justify-between gap-3">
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
                        <x-empty-state title="Belum ada agenda terjadwal" description="Agenda ujian akan tampil otomatis setelah dijadwalkan oleh Admin TU atau Waka Kurikulum." />
                    @endif
                </div>
            </div>

            <div class="bg-surface-container-lowest rounded-2xl border border-border-default shadow-card p-6 sm:p-7 flex flex-col justify-between space-y-5">
                <div class="space-y-4">
                    <div class="flex items-center justify-between gap-2 pb-3 border-b border-border-default">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-status-izin">Rekam Prestasi</p>
                            <h2 class="text-xl font-bold text-text-main font-display">Galeri Prestasi Siswa</h2>
                        </div>
                        <a href="{{ \Illuminate\Support\Facades\Route::has('prestasi') ? route('prestasi') : url('/prestasi') }}" class="min-h-[44px] inline-flex items-center text-xs font-bold text-brand hover:underline whitespace-nowrap">Galeri Lengkap</a>
                    </div>

                    @if($pubPrestasi->isNotEmpty())
                        <div class="space-y-3">
                            @foreach($pubPrestasi as $pr)
                                <div class="p-3.5 rounded-xl bg-surface-page border border-border-default flex items-start justify-between gap-3">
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

    <!-- Closing Institutional Action Band -->
    <section class="py-14 sm:py-16 bg-brand-dark text-white relative">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-5">
            <div class="w-14 h-14 mx-auto rounded-xl bg-white p-1.5 shadow-xs flex items-center justify-center overflow-hidden">
                <img src="{{ asset('images/man4jombang/logo-man4-jombang.jpg') }}" width="489" height="408" alt="Logo Resmi MAN 4 Jombang" class="w-full h-full object-contain" loading="lazy" decoding="async" />
            </div>
            <h2 class="text-2xl sm:text-3xl font-extrabold font-display tracking-tight">
                Akses Layanan Akademik {{ $pubMadrasah }}
            </h2>
            <p class="text-sm sm:text-base text-emerald-100 max-w-xl mx-auto leading-relaxed">
                Masuk sesuai peran Anda untuk mengelola jadwal, presensi harian, dan capaian formatif siswa dalam satu basis data madrasah.
            </p>
            <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-3">
                <a href="{{ route('portal') }}" class="w-full sm:w-auto min-h-[44px] px-7 py-3 bg-white text-[#003b27] hover:bg-emerald-50 font-bold text-sm rounded-xl shadow-xs transition-colors inline-flex items-center justify-center">
                    Buka Portal Pengguna
                </a>
                <a href="{{ \Illuminate\Support\Facades\Route::has('bantuan') ? route('bantuan') : url('/bantuan') }}" class="w-full sm:w-auto min-h-[44px] px-6 py-3 bg-brand hover:bg-brand-hover text-white font-bold text-sm rounded-xl border border-white/30 transition-colors inline-flex items-center justify-center">
                    Pusat Panduan &amp; FAQ
                </a>
            </div>
        </div>
    </section>
</x-public-layout>
