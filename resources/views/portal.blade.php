<x-public-layout title="Pilih Gerbang Portal Masuk">
    @php
        $portalSetting = \App\Models\PengaturanAkademik::current();
    @endphp
    <div class="bg-brand-surface min-h-[calc(100dvh-5rem)] py-8 sm:py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10 sm:space-y-12">
            <!-- Institutional Portal Header -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7 text-center lg:text-left space-y-4">
                    <div class="inline-flex items-center gap-3 px-4 py-2 rounded-xl bg-surface-container-lowest border border-border-default shadow-card mx-auto lg:mx-0">
                        <div class="w-11 h-11 rounded-lg bg-white border border-border-default p-1 flex items-center justify-center shrink-0 overflow-hidden">
                            <img src="{{ asset('images/man4jombang/logo-man4-jombang.jpg') }}" width="489" height="408" alt="Logo Resmi MAN 4 Jombang" class="w-full h-full object-contain" fetchpriority="high" />
                        </div>
                        <div class="text-left">
                            <span class="block text-[11px] font-bold uppercase tracking-wider text-brand">Gerbang Akses Multi-Peran</span>
                            <span class="block text-xs font-extrabold text-text-primary font-display">{{ $portalSetting->nama_madrasah ?: 'MAN 4 Jombang' }} &bull; Denanyar</span>
                        </div>
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-extrabold text-text-primary tracking-tight font-display leading-tight">
                        Pilih Ruang Kerja Akademik Anda
                    </h1>
                    <p class="text-sm sm:text-base text-text-secondary leading-relaxed max-w-2xl mx-auto lg:mx-0">
                        Pilih jenis akun yang sesuai untuk membuka formulir autentikasi resmi {{ $portalSetting->nama_madrasah ?: 'MAN 4 Jombang' }}.
                    </p>
                </div>

                <!-- Campus Photography Frames -->
                <div class="lg:col-span-5 grid grid-cols-2 gap-3">
                    <figure class="bg-surface-container-lowest rounded-xl p-2 border border-border-default shadow-card">
                        <div class="aspect-[16/10] rounded-lg overflow-hidden bg-surface-container-low">
                            <img src="{{ asset('images/man4jombang/gedung-pembelajaran-terpadu.webp') }}" width="1200" height="800" alt="Gedung Pusat Pembelajaran Terpadu MAN 4 Jombang" class="w-full h-full object-cover" fetchpriority="high" />
                        </div>
                        <figcaption class="text-[11px] font-bold text-text-primary mt-2 px-1 truncate">Gedung<span class="hidden sm:inline"> Pembelajaran</span> Terpadu</figcaption>
                    </figure>
                    <figure class="bg-surface-container-lowest rounded-xl p-2 border border-border-default shadow-card">
                        <div class="aspect-[16/10] rounded-lg overflow-hidden bg-surface-container-low">
                            <img src="{{ asset('images/man4jombang/gerbang-man4-jombang.jpg') }}" width="781" height="441" alt="Gerbang Utama MAN 4 Jombang Denanyar" class="w-full h-full object-cover" decoding="async" />
                        </div>
                        <figcaption class="text-[11px] font-bold text-text-primary mt-2 px-1 truncate">Gerbang Utama<span class="hidden sm:inline"> Madrasah</span></figcaption>
                    </figure>
                </div>
            </div>

            <!-- Role Entry Cards (Primary Classroom Role + Student + Management) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-6xl mx-auto">
                <!-- Guru Card (Primary Daily Role) -->
                <article class="bg-surface-container-lowest border-2 border-brand/30 hover:border-brand shadow-card rounded-2xl p-6 sm:p-7 flex flex-col justify-between transition-colors duration-150">
                    <div class="space-y-5">
                        <div class="flex items-center justify-between gap-2">
                            <div class="w-12 h-12 rounded-xl bg-brand text-white flex items-center justify-center shadow-xs">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" /></svg>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-brand-surface text-brand-dark text-[11px] font-bold uppercase tracking-wider">Guru</span>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-text-primary font-display">Tenaga Pendidik</h2>
                            <p class="text-xs text-text-secondary mt-2 leading-relaxed">
                                Khusus guru mata pelajaran untuk mencatat presensi per jam pelajaran, mengelola nilai formatif siswa, dan meninjau jadwal KBM harian.
                            </p>
                        </div>

                        <ul class="pt-4 border-t border-border-default space-y-2 text-xs text-text-secondary">
                            <li class="flex items-center gap-2 font-medium">
                                <svg class="w-4 h-4 text-brand shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                                <span>Presensi per jam mengajar (&lt;60 detik)</span>
                            </li>
                            <li class="flex items-center gap-2 font-medium">
                                <svg class="w-4 h-4 text-brand shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                                <span>Nilai formatif dan ambang batas KKM</span>
                            </li>
                        </ul>
                    </div>

                    <a href="{{ route('login', ['role' => 'guru']) }}" class="mt-7 min-h-[44px] inline-flex items-center justify-between px-5 py-3 bg-brand hover:bg-brand-hover text-white text-xs font-bold rounded-xl shadow-xs transition-colors duration-150">
                        <span>Masuk Portal Guru</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                    </a>
                </article>

                <!-- Siswa Card -->
                <article class="bg-surface-container-lowest border border-border-default hover:border-status-sakit/50 shadow-card rounded-2xl p-6 sm:p-7 flex flex-col justify-between transition-colors duration-150">
                    <div class="space-y-5">
                        <div class="flex items-center justify-between gap-2">
                            <div class="w-12 h-12 rounded-xl bg-status-sakit text-white flex items-center justify-center shadow-xs">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" /></svg>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-status-sakit/15 text-status-sakit text-[11px] font-bold uppercase tracking-wider">NISN</span>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-text-primary font-display">Siswa</h2>
                            <p class="text-xs text-text-secondary mt-2 leading-relaxed">
                                Akses portofolio siswa untuk memeriksa jadwal pelajaran harian, memantau rekap presensi mandiri, dan melihat nilai asesmen formatif.
                            </p>
                        </div>

                        <ul class="pt-4 border-t border-border-default space-y-2 text-xs text-text-secondary">
                            <li class="flex items-center gap-2 font-medium">
                                <svg class="w-4 h-4 text-status-sakit shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                                <span>Jadwal KBM dan rombel kelas</span>
                            </li>
                            <li class="flex items-center gap-2 font-medium">
                                <svg class="w-4 h-4 text-status-sakit shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                                <span>Rekapitulasi kehadiran dan nilai formatif</span>
                            </li>
                        </ul>
                    </div>

                    <a href="{{ route('login', ['role' => 'siswa']) }}" class="mt-7 min-h-[44px] inline-flex items-center justify-between px-5 py-3 bg-status-sakit hover:brightness-95 text-white text-xs font-bold rounded-xl shadow-xs transition-all duration-150">
                        <span>Masuk Portal Siswa</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                    </a>
                </article>

                <!-- Admin & Waka Card -->
                <article class="bg-surface-container-lowest border border-border-default hover:border-status-izin/50 shadow-card rounded-2xl p-6 sm:p-7 flex flex-col justify-between transition-colors duration-150">
                    <div class="space-y-5">
                        <div class="flex items-center justify-between gap-2">
                            <div class="w-12 h-12 rounded-xl bg-status-izin text-white flex items-center justify-center shadow-xs">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-status-izin/15 text-status-izin text-[11px] font-bold uppercase tracking-wider">Manajemen</span>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-text-primary font-display">Admin &amp; Waka</h2>
                            <p class="text-xs text-text-secondary mt-2 leading-relaxed">
                                Panel Waka Kurikulum dan Tata Usaha untuk mengelola master siswa, guru, jadwal, event ujian, peran RBAC, dan laporan analitik.
                            </p>
                        </div>

                        <ul class="pt-4 border-t border-border-default space-y-2 text-xs text-text-secondary">
                            <li class="flex items-center gap-2 font-medium">
                                <svg class="w-4 h-4 text-status-izin shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                                <span>Deteksi bentrok jadwal dan analitik sekolah</span>
                            </li>
                            <li class="flex items-center gap-2 font-medium">
                                <svg class="w-4 h-4 text-status-izin shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                                <span>Manajemen user RBAC dan master data</span>
                            </li>
                        </ul>
                    </div>

                    <div class="mt-7 grid grid-cols-2 gap-2">
                        <a href="{{ route('login', ['role' => 'waka']) }}" class="min-h-[44px] inline-flex items-center justify-center px-3 py-3 bg-surface-page border border-border-default hover:border-status-izin/50 text-text-primary text-xs font-bold rounded-xl transition-colors duration-150">
                            Portal Waka
                        </a>
                        <a href="{{ route('login', ['role' => 'admin']) }}" class="min-h-[44px] inline-flex items-center justify-center px-3 py-3 bg-status-izin hover:brightness-95 text-white text-xs font-bold rounded-xl shadow-xs transition-all duration-150">
                            Portal Admin
                        </a>
                    </div>
                </article>
            </div>
        </div>
    </div>
</x-public-layout>
