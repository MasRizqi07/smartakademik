<x-public-layout>
    <x-slot:title>Tentang Platform & Profil Madrasah | MAN 4 Jombang</x-slot:title>
    @php
        $aboutSetting = \App\Models\PengaturanAkademik::current();
    @endphp

    <section class="relative pt-12 pb-16 bg-brand-surface border-b border-border-default">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-5">
            <div class="w-20 h-20 mx-auto rounded-2xl bg-white border border-border-default p-1.5 shadow-card flex items-center justify-center overflow-hidden">
                <img src="{{ asset('images/man4jombang/logo-man4-jombang.jpg') }}" width="489" height="408" alt="Logo Resmi MAN 4 Jombang" class="w-full h-full object-contain" fetchpriority="high" />
            </div>
            <h1 class="text-3xl sm:text-5xl font-extrabold text-text-main tracking-tight font-display">
                Membangun Generasi Islami, <span class="text-brand">Tertib &amp; Akuntabel</span>
            </h1>
            <p class="text-base sm:text-lg text-on-surface-variant max-w-3xl mx-auto leading-relaxed">
                {{ $aboutSetting->nama_madrasah ?: 'Madrasah Aliyah Negeri 4 Jombang' }} mengelola operasional akademik melalui pencatatan presensi per jam pelajaran, penilaian formatif terstruktur, dan penjadwalan kelas terpusat.
            </p>
        </div>
    </section>

    <section class="py-12 bg-surface-container-lowest border-b border-border-default">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 gap-6">
            <figure class="bg-surface-page rounded-2xl p-3 border border-border-default shadow-card">
                <div class="aspect-[16/10] rounded-xl overflow-hidden bg-surface-container-low">
                    <img src="{{ asset('images/man4jombang/gerbang-man4-jombang.jpg') }}" width="781" height="441" alt="Gerbang Utama MAN 4 Jombang Komplek PP. Mamba'ul Ma'arif Denanyar" class="w-full h-full object-cover" loading="lazy" decoding="async" />
                </div>
                <figcaption class="pt-3 px-1">
                    <h2 class="text-sm font-bold text-text-main font-display">Gerbang Utama MAN 4 Jombang</h2>
                    <p class="text-xs text-on-surface-variant mt-0.5">{{ $aboutSetting->alamat_lengkap ?: "Jl. KH. Bisri Syansuri No. 21, Denanyar, Jombang" }}</p>
                </figcaption>
            </figure>
            <figure class="bg-surface-page rounded-2xl p-3 border border-border-default shadow-card">
                <div class="aspect-[16/10] rounded-xl overflow-hidden bg-surface-container-low">
                    <img src="{{ asset('images/man4jombang/gedung-pembelajaran-terpadu.webp') }}" width="1200" height="800" alt="Gedung Pusat Pembelajaran Terpadu MAN 4 Jombang" class="w-full h-full object-cover" loading="lazy" decoding="async" />
                </div>
                <figcaption class="pt-3 px-1">
                    <h2 class="text-sm font-bold text-text-main font-display">Gedung Pusat Pembelajaran Terpadu</h2>
                    <p class="text-xs text-on-surface-variant mt-0.5">Pusat kegiatan belajar tatap muka dan operasional akademik madrasah.</p>
                </figcaption>
            </figure>
        </div>
    </section>

    <section class="py-14 sm:py-20 bg-surface-container-lowest">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
                <div class="bg-surface-page p-6 sm:p-8 rounded-2xl border border-border-default shadow-card space-y-5">
                    <div class="w-11 h-11 rounded-xl bg-brand-surface text-brand-dark flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-text-main font-display">Visi Tata Kelola Madrasah</h2>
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

                <div class="space-y-4">
                    <h2 class="text-2xl font-bold text-text-main font-display">Misi Operasional</h2>
                    <ol class="space-y-3">
                        <li class="flex gap-4 p-4 rounded-xl bg-surface-page border border-border-default">
                            <span class="w-7 h-7 rounded-full bg-brand text-white text-xs font-bold flex items-center justify-center shrink-0 mt-0.5 tabular-nums">1</span>
                            <p class="text-sm text-on-surface-variant">Menyelenggarakan pembelajaran terstruktur dengan dokumentasi presensi harian per jam pelajaran.</p>
                        </li>
                        <li class="flex gap-4 p-4 rounded-xl bg-surface-page border border-border-default">
                            <span class="w-7 h-7 rounded-full bg-brand text-white text-xs font-bold flex items-center justify-center shrink-0 mt-0.5 tabular-nums">2</span>
                            <p class="text-sm text-on-surface-variant">Menerapkan kontrol akses berbasis peran (Admin TU, Waka Kurikulum, Guru, dan Siswa) yang tercatat dalam audit log.</p>
                        </li>
                        <li class="flex gap-4 p-4 rounded-xl bg-surface-page border border-border-default">
                            <span class="w-7 h-7 rounded-full bg-brand text-white text-xs font-bold flex items-center justify-center shrink-0 mt-0.5 tabular-nums">3</span>
                            <p class="text-sm text-on-surface-variant">Menyediakan rekapitulasi kehadiran dan hasil evaluasi formatif yang siap diekspor untuk supervisi akademik.</p>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="py-14 sm:py-16 bg-surface-page border-t border-border-default">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-10">
                <p class="text-xs font-bold uppercase tracking-wider text-brand">Prinsip Sistem</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-text-main font-display mt-1">Empat Pilar Operasional SmartAkademik</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <article class="bg-surface-container-lowest p-5 rounded-xl border border-border-default shadow-xs">
                    <h3 class="text-base font-bold text-text-main font-display mb-2">Kecepatan di Kelas</h3>
                    <p class="text-xs text-on-surface-variant leading-relaxed">Alur presensi dirancang selesai di bawah 60 detik melalui ponsel guru.</p>
                </article>
                <article class="bg-surface-container-lowest p-5 rounded-xl border border-border-default shadow-xs">
                    <h3 class="text-base font-bold text-text-main font-display mb-2">Akurasi &amp; Audit</h3>
                    <p class="text-xs text-on-surface-variant leading-relaxed">Perubahan peran dan pencatatan kehadiran mengikuti kebijakan akses yang diaudit.</p>
                </article>
                <article class="bg-surface-container-lowest p-5 rounded-xl border border-border-default shadow-xs">
                    <h3 class="text-base font-bold text-text-main font-display mb-2">Nyaman di Ponsel</h3>
                    <p class="text-xs text-on-surface-variant leading-relaxed">Target sentuh minimum 44px dengan ukuran input 16px agar nyaman di layar kecil.</p>
                </article>
                <article class="bg-surface-container-lowest p-5 rounded-xl border border-border-default shadow-xs">
                    <h3 class="text-base font-bold text-text-main font-display mb-2">Satu Basis Data</h3>
                    <p class="text-xs text-on-surface-variant leading-relaxed">Menghubungkan Admin TU, Waka Kurikulum, Guru Pengampu, dan Siswa secara langsung.</p>
                </article>
            </div>
        </div>
    </section>
</x-public-layout>
