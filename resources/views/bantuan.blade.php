<x-public-layout>
    <x-slot:title>Pusat Bantuan & Dokumentasi | MAN 4 Jombang</x-slot:title>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12 space-y-10" x-data="{
        searchQuery: '',
        openFaq: null,
        toggleFaq(id, scroll = false) {
            this.openFaq = this.openFaq === id ? null : id;
            if (scroll && this.openFaq === id) {
                const el = document.getElementById(id);
                if (el) el.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }
    }">
        <!-- Hero Search Section -->
        <section class="bg-brand-surface p-6 sm:p-10 rounded-2xl border border-border-default shadow-card text-center flex flex-col items-center">
            <h1 class="text-2xl sm:text-4xl font-extrabold text-text-main tracking-tight mb-3 font-display">Pusat Bantuan &amp; Panduan Operasional</h1>
            <p class="text-sm sm:text-base text-on-surface-variant max-w-xl mx-auto mb-6 leading-relaxed">
                Cari panduan presensi harian per jam pelajaran, penilaian formatif, jadwal mengajar, atau kendala akun portal Anda.
            </p>

            <div class="relative w-full max-w-xl">
                <label for="bantuan-search" class="sr-only">Cari kata kunci panduan</label>
                <svg class="w-5 h-5 text-on-surface-variant absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
                <input id="bantuan-search" x-model="searchQuery" class="w-full min-h-[48px] pl-12 pr-4 py-3 bg-surface-container-lowest rounded-xl border border-border-default focus:border-brand focus:ring-2 focus:ring-brand/20 text-sm text-text-main shadow-xs transition-colors placeholder:text-on-surface-variant" placeholder="Ketik kata kunci (misal: presensi, nilai, jadwal, password)..." type="search" />
            </div>
        </section>

        <!-- Category Shortcuts -->
        <section class="space-y-4">
            <h2 class="text-xl font-bold text-text-main font-display">Topik Panduan</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="bg-surface-container-lowest p-5 rounded-2xl border border-border-default shadow-xs flex flex-col justify-between hover:border-brand/40 transition-colors">
                    <div>
                        <div class="w-10 h-10 bg-brand-surface text-brand-dark rounded-xl flex items-center justify-center mb-3">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                        </div>
                        <h3 class="text-base font-bold text-text-main mb-1.5 font-display">Presensi Kehadiran</h3>
                        <p class="text-xs text-on-surface-variant leading-relaxed mb-3">
                            Cara mencatat kehadiran siswa per jam mengajar dan memakai tombol Isi Sisa Hadir.
                        </p>
                    </div>
                    <button type="button" @click="toggleFaq('faq-1', true)" class="min-h-[44px] self-start text-xs font-bold text-brand hover:underline">
                        Buka FAQ Presensi
                    </button>
                </div>

                <div class="bg-surface-container-lowest p-5 rounded-2xl border border-border-default shadow-xs flex flex-col justify-between hover:border-brand/40 transition-colors">
                    <div>
                        <div class="w-10 h-10 bg-status-izin/15 text-status-izin rounded-xl flex items-center justify-center mb-3">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125" /></svg>
                        </div>
                        <h3 class="text-base font-bold text-text-main mb-1.5 font-display">Penilaian Formatif</h3>
                        <p class="text-xs text-on-surface-variant leading-relaxed mb-3">
                            Input nilai Tugas Formatif dan Ulangan Harian skala 0 sampai 100 serta pemantauan KKM.
                        </p>
                    </div>
                    <button type="button" @click="toggleFaq('faq-3', true)" class="min-h-[44px] self-start text-xs font-bold text-brand hover:underline">
                        Buka FAQ Nilai
                    </button>
                </div>

                <div class="bg-surface-container-lowest p-5 rounded-2xl border border-border-default shadow-xs flex flex-col justify-between hover:border-brand/40 transition-colors">
                    <div>
                        <div class="w-10 h-10 bg-status-sakit/15 text-status-sakit rounded-xl flex items-center justify-center mb-3">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" /></svg>
                        </div>
                        <h3 class="text-base font-bold text-text-main mb-1.5 font-display">Akun &amp; Sandi</h3>
                        <p class="text-xs text-on-surface-variant leading-relaxed mb-3">
                            Masuk menggunakan NIP, NUPTK, NISN, atau email serta pengajuan reset sandi ke Tata Usaha.
                        </p>
                    </div>
                    <button type="button" @click="toggleFaq('faq-4', true)" class="min-h-[44px] self-start text-xs font-bold text-brand hover:underline">
                        Buka FAQ Akun
                    </button>
                </div>
            </div>
        </section>

        <!-- Product-Specific FAQ Accordion -->
        <section id="faq-list" class="space-y-4">
            <h2 class="text-xl font-bold text-text-main font-display">Pertanyaan Operasional (FAQ)</h2>
            <div class="space-y-3">
                @php
                    $faqs = [
                        [
                            'id' => 'faq-1',
                            'keywords' => 'presensi absensi hadir guru isi sisa kelas',
                            'q' => 'Bagaimana cara guru mencatat kehadiran siswa dengan cepat?',
                            'a' => 'Masuk ke menu Input Presensi, pilih jadwal mengajar hari ini, tandai siswa yang Izin, Sakit, atau Alfa, lalu tekan tombol Isi Sisa Hadir. Periksa daftar kembali dan tekan Simpan Presensi agar seluruh status tersimpan.',
                        ],
                        [
                            'id' => 'faq-2',
                            'keywords' => 'siswa nisn rekap kehadiran absensi nilai jadwal',
                            'q' => 'Apakah siswa bisa melihat rekapitulasi kehadiran dan nilai mereka?',
                            'a' => 'Ya. Siswa dapat masuk menggunakan NISN dan kata sandi akun portal untuk melihat ringkasan kehadiran Hadir, Izin, Sakit, Alfa, jadwal kelas mingguan, dan daftar nilai formatif beserta status ketuntasan KKM.',
                        ],
                        [
                            'id' => 'faq-3',
                            'keywords' => 'nilai formatif tugas ulangan harian kkm',
                            'q' => 'Bagaimana format penilaian formatif di SmartAkademik?',
                            'a' => 'Penilaian menggunakan skala 0 sampai 100 untuk jenis Tugas Formatif dan Ulangan Harian pada semester aktif. Sistem menghitung rata-rata otomatis dan membandingkannya dengan standar KKM pada Pengaturan Akademik.',
                        ],
                        [
                            'id' => 'faq-4',
                            'keywords' => 'password sandi login lupa akun nip nisn reset',
                            'q' => 'Bagaimana jika saya lupa kata sandi akun portal?',
                            'a' => 'Hubungi Admin Tata Usaha untuk reset kata sandi melalui modul Manajemen User (RBAC), atau kirim tiket kendala melalui halaman Kontak & Support.',
                        ],
                    ];
                @endphp

                @foreach($faqs as $faq)
                    <div id="{{ $faq['id'] }}" data-keywords="{{ $faq['keywords'] }}" x-show="!searchQuery || $el.dataset.keywords.toLowerCase().includes(searchQuery.toLowerCase())" class="bg-surface-container-lowest rounded-xl border border-border-default overflow-hidden">
                        <button
                            type="button"
                            @click="toggleFaq('{{ $faq['id'] }}')"
                            :aria-expanded="(openFaq === '{{ $faq['id'] }}').toString()"
                            aria-controls="{{ $faq['id'] }}-panel"
                            class="w-full min-h-[48px] p-5 text-left flex items-center justify-between gap-4 font-semibold text-sm text-text-main hover:bg-surface-container-low transition-colors"
                        >
                            <span>{{ $faq['q'] }}</span>
                            <svg class="w-5 h-5 text-on-surface-variant shrink-0 transition-transform duration-150" :class="openFaq === '{{ $faq['id'] }}' ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg>
                        </button>
                        <div id="{{ $faq['id'] }}-panel" x-show="openFaq === '{{ $faq['id'] }}'" x-cloak class="px-5 pb-5 text-sm text-on-surface-variant leading-relaxed border-t border-border-default pt-3">
                            {{ $faq['a'] }}
                            @if($faq['id'] === 'faq-4')
                                <a href="{{ \Illuminate\Support\Facades\Route::has('kontak') ? route('kontak') : url('/kontak') }}" class="text-brand font-bold hover:underline ml-1">Buka Kontak &amp; Support</a>.
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
</x-public-layout>
