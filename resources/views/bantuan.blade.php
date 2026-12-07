<x-public-layout>
    <x-slot:title>Pusat Bantuan & Dokumentasi - MAN 4 Jombang</x-slot:title>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-12" x-data="{
        searchQuery: '',
        openFaq: null,
        toggleFaq(id) {
            this.openFaq = this.openFaq === id ? null : id;
        }
    }">
        <!-- Hero Search Section -->
        <section class="bg-brand-surface p-8 sm:p-12 rounded-3xl border border-border-default shadow-card text-center flex flex-col items-center">
            <span class="inline-block px-3.5 py-1 rounded-full bg-surface-container-lowest border border-border-default text-brand-dark font-bold text-xs uppercase tracking-wider mb-3">Pusat Bantuan &amp; Panduan</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-text-main tracking-tight mb-4 font-display">Ada yang bisa kami bantu?</h1>
            <p class="text-base text-on-surface-variant max-w-xl mx-auto mb-8 leading-relaxed">
                Cari panduan operasional seputar presensi harian per jam pelajaran, nilai formatif, jadwal mengajar, atau bantuan akun portal Anda.
            </p>

            <div class="relative w-full max-w-xl">
                <label for="bantuan-search" class="sr-only">Cari kata kunci panduan</label>
                <svg class="w-5 h-5 text-on-surface-variant absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
                <input id="bantuan-search" x-model="searchQuery" class="w-full min-h-[48px] pl-12 pr-4 py-3.5 bg-surface-container-lowest rounded-xl border border-border-default focus:border-brand focus:ring-2 focus:ring-brand/20 text-sm shadow-xs transition-all placeholder:text-on-surface-variant outline-none" placeholder="Ketik kata kunci (contoh: presensi, nilai, jadwal, password)..." type="search" />
            </div>
        </section>

        <!-- Category Grid -->
        <section class="space-y-4">
            <h2 class="text-xl font-bold text-text-main font-display">Kategori Panduan</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Absensi Card -->
                <div class="bg-surface-container-lowest p-6 rounded-2xl border border-border-default shadow-xs flex flex-col justify-between hover:border-brand/40 transition-colors">
                    <div>
                        <div class="w-10 h-10 bg-brand-surface text-brand-dark rounded-xl flex items-center justify-center mb-4">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                        </div>
                        <h3 class="text-lg font-bold text-text-main mb-2 font-display">Presensi Kehadiran</h3>
                        <p class="text-xs text-on-surface-variant leading-relaxed mb-4">
                            Panduan mencatat presensi harian siswa per jam mengajar dan penggunaan tombol Isi Sisa Hadir.
                        </p>
                    </div>
                    <button type="button" @click="toggleFaq('faq-1')" class="min-h-[44px] text-xs font-bold text-brand flex items-center gap-1 hover:underline">
                        <span>Buka FAQ Presensi</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                    </button>
                </div>

                <!-- Nilai Card -->
                <div class="bg-surface-container-lowest p-6 rounded-2xl border border-border-default shadow-xs flex flex-col justify-between hover:border-brand/40 transition-colors">
                    <div>
                        <div class="w-10 h-10 bg-status-izin/15 text-status-izin rounded-xl flex items-center justify-center mb-4">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" /></svg>
                        </div>
                        <h3 class="text-lg font-bold text-text-main mb-2 font-display">Penilaian Formatif</h3>
                        <p class="text-xs text-on-surface-variant leading-relaxed mb-4">
                            Cara menginput nilai Tugas Formatif dan Ulangan Harian skala 0–100 beserta pemantauan KKM.
                        </p>
                    </div>
                    <button type="button" @click="toggleFaq('faq-3')" class="min-h-[44px] text-xs font-bold text-brand flex items-center gap-1 hover:underline">
                        <span>Buka FAQ Nilai</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                    </button>
                </div>

                <!-- Akun & Keamanan Card -->
                <div class="bg-surface-container-lowest p-6 rounded-2xl border border-border-default shadow-xs flex flex-col justify-between hover:border-brand/40 transition-colors">
                    <div>
                        <div class="w-10 h-10 bg-status-sakit/15 text-status-sakit rounded-xl flex items-center justify-center mb-4">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" /></svg>
                        </div>
                        <h3 class="text-lg font-bold text-text-main mb-2 font-display">Akun &amp; Sandi</h3>
                        <p class="text-xs text-on-surface-variant leading-relaxed mb-4">
                            Login memakai NIP/NUPTK/NISN/Email, pembaruan sandi, serta pengajuan tiket kendala ke IT Support.
                        </p>
                    </div>
                    <button type="button" @click="toggleFaq('faq-4')" class="min-h-[44px] text-xs font-bold text-brand flex items-center gap-1 hover:underline">
                        <span>Buka FAQ Akun</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                    </button>
                </div>
            </div>
        </section>

        <!-- FAQ Accordion Section (Live Alpine Filterable) -->
        <section class="space-y-4">
            <h2 class="text-xl font-bold text-text-main font-display">Pertanyaan Yang Sering Diajukan (FAQ)</h2>
            <div class="space-y-3">
                <div data-keywords="presensi absensi hadir guru isi sisa kelas" x-show="!searchQuery || $el.dataset.keywords.toLowerCase().includes(searchQuery.toLowerCase())" class="bg-surface-container-lowest rounded-2xl border border-border-default overflow-hidden transition-all">
                    <button type="button" @click="toggleFaq('faq-1')" class="w-full min-h-[48px] p-5 text-left flex items-center justify-between gap-4 font-semibold text-sm text-text-main hover:bg-surface-container-low transition-colors">
                        <span>Bagaimana cara guru mencatat kehadiran siswa dengan cepat?</span>
                        <svg class="w-5 h-5 text-on-surface-variant shrink-0 transition-transform duration-200" :class="openFaq === 'faq-1' ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg>
                    </button>
                    <div x-show="openFaq === 'faq-1'" x-cloak class="px-5 pb-5 text-xs text-on-surface-variant leading-relaxed border-t border-border-default pt-3">
                        Guru cukup masuk ke menu <strong>Input Presensi</strong>, memilih jadwal mengajar hari ini, lalu menandai siswa yang izin/sakit/alfa dan menekan tombol <em>"Isi Sisa Hadir"</em>. Periksa kembali lalu tekan <strong>Simpan Presensi</strong> agar seluruh status siswa tersimpan lengkap.
                    </div>
                </div>

                <div data-keywords="siswa nisn rekap kehadiran absensi nilai jadwal" x-show="!searchQuery || $el.dataset.keywords.toLowerCase().includes(searchQuery.toLowerCase())" class="bg-surface-container-lowest rounded-2xl border border-border-default overflow-hidden transition-all">
                    <button type="button" @click="toggleFaq('faq-2')" class="w-full min-h-[48px] p-5 text-left flex items-center justify-between gap-4 font-semibold text-sm text-text-main hover:bg-surface-container-low transition-colors">
                        <span>Apakah siswa bisa melihat rekapitulasi kehadiran dan nilai mereka?</span>
                        <svg class="w-5 h-5 text-on-surface-variant shrink-0 transition-transform duration-200" :class="openFaq === 'faq-2' ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg>
                    </button>
                    <div x-show="openFaq === 'faq-2'" x-cloak class="px-5 pb-5 text-xs text-on-surface-variant leading-relaxed border-t border-border-default pt-3">
                        Ya. Siswa dapat masuk menggunakan NISN dan kata sandi akun portal untuk melihat ringkasan kehadiran H/I/S/A, jadwal kelas mingguan, dan daftar nilai formatif lengkap dengan indikator ketuntasan KKM.
                    </div>
                </div>

                <div data-keywords="nilai formatif tugas ulangan harian kkm" x-show="!searchQuery || $el.dataset.keywords.toLowerCase().includes(searchQuery.toLowerCase())" class="bg-surface-container-lowest rounded-2xl border border-border-default overflow-hidden transition-all">
                    <button type="button" @click="toggleFaq('faq-3')" class="w-full min-h-[48px] p-5 text-left flex items-center justify-between gap-4 font-semibold text-sm text-text-main hover:bg-surface-container-low transition-colors">
                        <span>Bagaimana format penilaian formatif di SmartAkademik?</span>
                        <svg class="w-5 h-5 text-on-surface-variant shrink-0 transition-transform duration-200" :class="openFaq === 'faq-3' ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg>
                    </button>
                    <div x-show="openFaq === 'faq-3'" x-cloak class="px-5 pb-5 text-xs text-on-surface-variant leading-relaxed border-t border-border-default pt-3">
                        Penilaian menggunakan skala 0–100 untuk jenis <strong>Tugas Formatif</strong> dan <strong>Ulangan Harian</strong> pada rentang semester aktif. Nilai yang diinput akan otomatis dihitung rata-ratanya dan dibandingkan dengan standar KKM yang ditetapkan pada Pengaturan Akademik.
                    </div>
                </div>

                <div data-keywords="password sandi login lupa akun nip nisn reset" x-show="!searchQuery || $el.dataset.keywords.toLowerCase().includes(searchQuery.toLowerCase())" class="bg-surface-container-lowest rounded-2xl border border-border-default overflow-hidden transition-all">
                    <button type="button" @click="toggleFaq('faq-4')" class="w-full min-h-[48px] p-5 text-left flex items-center justify-between gap-4 font-semibold text-sm text-text-main hover:bg-surface-container-low transition-colors">
                        <span>Bagaimana jika saya lupa kata sandi akun portal?</span>
                        <svg class="w-5 h-5 text-on-surface-variant shrink-0 transition-transform duration-200" :class="openFaq === 'faq-4' ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg>
                    </button>
                    <div x-show="openFaq === 'faq-4'" x-cloak class="px-5 pb-5 text-xs text-on-surface-variant leading-relaxed border-t border-border-default pt-3">
                        Guru dan siswa dapat menghubungi Admin Tata Usaha untuk melakukan reset kata sandi melalui menu Manajemen User (RBAC), atau mengirimkan tiket kendala melalui halaman <a href="{{ \Illuminate\Support\Facades\Route::has('kontak') ? route('kontak') : url('/kontak') }}" class="text-brand font-bold hover:underline">Kontak &amp; Support</a>.
                    </div>
                </div>
            </div>
        </section>
    </div>
</x-public-layout>
