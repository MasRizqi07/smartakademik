<x-public-layout>
    <x-slot:title>Tentang Platform & Profil Madrasah - MAN 4 Jombang</x-slot:title>
    @php
        $aboutSetting = \App\Models\PengaturanAkademik::current();
    @endphp

    <!-- Header Section -->
    <section class="relative pt-14 pb-16 bg-brand-surface border-b border-border-default">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-5">
            <div class="w-20 h-20 mx-auto rounded-2xl bg-surface border border-border-default p-1.5 shadow-card flex items-center justify-center overflow-hidden">
                <img src="{{ asset('images/man4jombang/logo-man4-jombang.jpg') }}" alt="Logo Resmi MAN 4 Jombang" class="w-full h-full object-contain" />
            </div>
            <span class="inline-block px-3.5 py-1 rounded-full bg-surface-container-lowest border border-border-default text-xs font-bold uppercase tracking-wider text-brand-dark">Profil &amp; Tata Kelola</span>
            <h1 class="text-3xl sm:text-5xl font-extrabold text-text-main tracking-tight font-display">
                Membangun Generasi Islami, <br class="hidden sm:block" />
                <span class="text-brand">Berdaya Saing &amp; Berbasis Digital</span>
            </h1>
            <p class="text-base sm:text-lg text-on-surface-variant max-w-3xl mx-auto leading-relaxed">
                {{ $aboutSetting->nama_madrasah ?: 'Madrasah Aliyah Negeri 4 Jombang' }} menghadirkan tata kelola akademik berbasis data melalui pencatatan presensi real-time, penilaian formatif terstruktur, dan penjadwalan terpadu.
            </p>
        </div>
    </section>

    <!-- Official Campus Architectural Photography -->
    <section class="py-12 bg-surface-container-lowest border-b border-border-default">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 gap-6">
            <figure class="bg-surface-page rounded-2xl p-3 border border-border-default shadow-card">
                <div class="aspect-[16/10] rounded-xl overflow-hidden bg-surface-container-low">
                    <img src="{{ asset('images/man4jombang/gerbang-man4-jombang.jpg') }}" alt="Gerbang Utama MAN 4 Jombang Komplek PP. Mamba'ul Ma'arif Denanyar" class="w-full h-full object-cover" loading="lazy" />
                </div>
                <figcaption class="pt-3 px-1">
                    <h2 class="text-sm font-bold text-text-main font-display">Gerbang Utama MAN 4 Jombang</h2>
                    <p class="text-xs text-on-surface-variant">{{ $aboutSetting->alamat_lengkap ?: "Jl. KH. Bisri Syansuri No. 21, Denanyar, Jombang" }}</p>
                </figcaption>
            </figure>
            <figure class="bg-surface-page rounded-2xl p-3 border border-border-default shadow-card">
                <div class="aspect-[16/10] rounded-xl overflow-hidden bg-surface-container-low">
                    <img src="{{ asset('images/man4jombang/gedung-pembelajaran-terpadu.webp') }}" alt="Gedung Pusat Pembelajaran Terpadu MAN 4 Jombang" class="w-full h-full object-cover" loading="lazy" />
                </div>
                <figcaption class="pt-3 px-1">
                    <h2 class="text-sm font-bold text-text-main font-display">Gedung Pusat Pembelajaran Terpadu</h2>
                    <p class="text-xs text-on-surface-variant">Pusat aktivitas pembelajaran tatap muka &amp; operasional akademik digital.</p>
                </figcaption>
            </figure>
        </div>
    </section>

    <!-- Visi Misi Section -->
    <section class="py-16 sm:py-20 bg-surface-container-lowest">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Visi Box -->
                <div class="bg-surface-page p-8 sm:p-10 rounded-3xl border border-border-default shadow-card space-y-5">
                    <div class="w-12 h-12 rounded-2xl bg-brand-surface text-brand-dark flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-text-main font-display">Visi Digitalisasi Madrasah</h2>
                    <blockquote class="text-base sm:text-lg font-semibold text-brand-dark italic border-l-4 border-brand pl-4 py-1">
                        "Terwujudnya Generasi Unggul, Berakhlakul Karimah, Mandiri, serta Tata Kelola Pendidikan yang Transparan dan Akuntabel."
                    </blockquote>
                    <div class="grid grid-cols-2 gap-3 pt-2 text-xs">
                        <div class="p-3 rounded-xl bg-surface-container-lowest border border-border-default">
                            <span class="text-on-surface-variant block">NPSN</span>
                            <span class="font-bold font-mono text-text-main tabular-nums">{{ $aboutSetting?->npsn ?: '-' }}</span>
                        </div>
                        <div class="p-3 rounded-xl bg-surface-container-lowest border border-border-default">
                            <span class="text-on-surface-variant block">NSM</span>
                            <span class="font-bold font-mono text-text-main tabular-nums">{{ $aboutSetting?->nsm ?: '-' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Misi Box -->
                <div class="space-y-4">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 rounded-xl bg-brand-surface text-brand-dark flex items-center justify-center font-bold">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </div>
                        <h2 class="text-2xl font-bold text-text-main font-display">Misi Utama</h2>
                    </div>

                    <div class="space-y-3">
                        <div class="flex gap-4 p-4 rounded-2xl bg-surface-page border border-border-default">
                            <span class="w-7 h-7 rounded-full bg-brand text-white text-xs font-bold flex items-center justify-center shrink-0 mt-0.5 tabular-nums">1</span>
                            <p class="text-sm text-on-surface-variant">Menyelenggarakan proses pembelajaran terstruktur dengan dokumentasi presensi harian yang presisi per jam pelajaran.</p>
                        </div>
                        <div class="flex gap-4 p-4 rounded-2xl bg-surface-page border border-border-default">
                            <span class="w-7 h-7 rounded-full bg-brand text-white text-xs font-bold flex items-center justify-center shrink-0 mt-0.5 tabular-nums">2</span>
                            <p class="text-sm text-on-surface-variant">Menerapkan tata kelola madrasah berbasis kontrol akses peran (Admin TU, Waka Kurikulum, Guru, dan Siswa) yang diaudit.</p>
                        </div>
                        <div class="flex gap-4 p-4 rounded-2xl bg-surface-page border border-border-default">
                            <span class="w-7 h-7 rounded-full bg-brand text-white text-xs font-bold flex items-center justify-center shrink-0 mt-0.5 tabular-nums">3</span>
                            <p class="text-sm text-on-surface-variant">Menyediakan rekapitulasi kehadiran dan hasil evaluasi formatif yang siap diekspor untuk kebutuhan supervisi akademik.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Nilai Utama Platform Section -->
    <section class="py-16 sm:py-20 bg-surface-page">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-14">
                <span class="text-xs font-bold uppercase tracking-wider text-brand mb-2 block">Prinsip Sistem</span>
                <h3 class="text-3xl font-extrabold text-text-main font-display">Empat Pilar Operasional SmartAkademik</h3>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-surface-container-lowest p-6 rounded-2xl border border-border-default shadow-xs">
                    <div class="w-10 h-10 rounded-xl bg-brand-surface text-brand-dark flex items-center justify-center font-bold mb-4">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" /></svg>
                    </div>
                    <h4 class="text-base font-bold text-text-main mb-2">Kecepatan &amp; Efisiensi</h4>
                    <p class="text-xs text-on-surface-variant leading-relaxed">Alur presensi di kelas dirancang selesai di bawah 60 detik melalui perangkat seluler guru.</p>
                </div>

                <div class="bg-surface-container-lowest p-6 rounded-2xl border border-border-default shadow-xs">
                    <div class="w-10 h-10 rounded-xl bg-brand-surface text-brand-dark flex items-center justify-center font-bold mb-4">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-2.18-5.75c-3.18 0-6.19 1.15-8.57 3.09a.75.75 0 0 0-.1 1.05l1.63 2.01c.26.32.73.37 1.05.11 1.77-1.42 4-2.26 6.44-2.26s4.67.84 6.44 2.26c.32.26.79.21 1.05-.11l1.63-2.01a.75.75 0 0 0-.1-1.05C21.44 8.15 18.43 7 15.25 7Z" /></svg>
                    </div>
                    <h4 class="text-base font-bold text-text-main mb-2">Akurasi &amp; Integritas</h4>
                    <p class="text-xs text-on-surface-variant leading-relaxed">Data kehadiran dan perubahan peran pengguna tercatat pada audit log berbasis kebijakan akses.</p>
                </div>

                <div class="bg-surface-container-lowest p-6 rounded-2xl border border-border-default shadow-xs">
                    <div class="w-10 h-10 rounded-xl bg-brand-surface text-brand-dark flex items-center justify-center font-bold mb-4">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 0 0 6 3.75v16.5a2.25 2.25 0 0 0 2.25 2.25h7.5A2.25 2.25 0 0 0 18 20.25V3.75a2.25 2.25 0 0 0-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" /></svg>
                    </div>
                    <h4 class="text-base font-bold text-text-main mb-2">Mobile-First Design</h4>
                    <p class="text-xs text-on-surface-variant leading-relaxed">Antarmuka responsif dengan target sentuh minimum 44px untuk kenyamanan navigasi di ponsel maupun desktop.</p>
                </div>

                <div class="bg-surface-container-lowest p-6 rounded-2xl border border-border-default shadow-xs">
                    <div class="w-10 h-10 rounded-xl bg-brand-surface text-brand-dark flex items-center justify-center font-bold mb-4">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" /></svg>
                    </div>
                    <h4 class="text-base font-bold text-text-main mb-2">Kolaborasi 4 Peran</h4>
                    <p class="text-xs text-on-surface-variant leading-relaxed">Menghubungkan Admin Tata Usaha, Waka Kurikulum, Guru Pengampu, dan Siswa dalam satu data terpusat.</p>
                </div>
            </div>
        </div>
    </section>
</x-public-layout>
