<x-public-layout>
    <x-slot:title>Fitur & Keunggulan Platform - SmartAkademik MAN 4 Jombang</x-slot:title>

    <!-- Header Section -->
    <section class="relative pt-16 pb-20 bg-brand-surface border-b border-border-default">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="inline-block px-3.5 py-1 rounded-full bg-surface-container-lowest border border-border-default text-xs font-bold uppercase tracking-wider text-brand-dark mb-4">Fitur Operasional</span>
            <h1 class="text-3xl sm:text-5xl font-extrabold text-text-main tracking-tight mb-6 font-display">
                Ekosistem Digital Terintegrasi <br class="hidden sm:block" />
                <span class="text-brand">Untuk Operasional Madrasah</span>
            </h1>
            <p class="text-base sm:text-lg text-on-surface-variant max-w-3xl mx-auto leading-relaxed">
                Setiap modul dirancang untuk menyederhanakan alur kerja harian guru, waka kurikulum, staf tata usaha, dan siswa.
            </p>
        </div>
    </section>

    <!-- Detailed Modules Breakdown -->
    <section class="py-16 sm:py-20 bg-surface-container-lowest">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-20">
            <!-- Module 1: Presensi Real-Time -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="space-y-6">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-brand-surface text-brand-dark text-xs font-bold">
                        <span>Modul 01</span> &bull; <span>Operasional Kelas</span>
                    </div>
                    <h2 class="text-3xl font-extrabold text-text-main font-display">Presensi Harian Per Jam Pelajaran</h2>
                    <p class="text-base text-on-surface-variant leading-relaxed">
                        Sistem presensi berbasis Livewire 3 dengan aksi cepat di perangkat seluler. Guru dapat menandai status Hadir/Izin/Sakit/Alfa, mengisi sisa hadir dalam satu ketukan, dan menyimpan catatan alasan ketidakhadiran.
                    </p>
                    <ul class="space-y-3 text-sm text-on-surface-variant">
                        <li class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-brand shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            <span>Tombol cepat <strong>Isi Sisa Hadir</strong> lalu konfirmasi via <strong>Simpan Presensi</strong>.</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-brand shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            <span>Terhubung langsung ke laporan matriks harian 1–31 di panel Waka.</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-brand shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            <span>Tombol status sentuh minimal 44px agar nyaman dipakai di ponsel.</span>
                        </li>
                    </ul>
                </div>
                <div class="bg-surface-page p-6 sm:p-8 rounded-3xl border border-border-default shadow-card">
                    <div class="bg-surface-container-lowest rounded-2xl p-4 border border-border-default space-y-3">
                        <div class="flex items-center justify-between pb-3 border-b border-border-default">
                            <span class="text-xs font-bold text-text-main">Pratinjau Alur Status Presensi</span>
                            <span class="text-xs text-brand font-semibold">Per Jam Mengajar</span>
                        </div>
                        <div class="flex items-center justify-between p-3 rounded-xl bg-surface-page border border-border-default">
                            <span class="text-xs font-bold text-text-main">Hadir / Izin / Sakit / Alfa</span>
                            <span class="px-2.5 py-1 rounded-lg bg-status-hadir/15 text-status-hadir text-xs font-bold">Terkendali</span>
                        </div>
                        <div class="flex items-center justify-between p-3 rounded-xl bg-surface-page border border-border-default">
                            <span class="text-xs font-bold text-text-main">Catatan Izin / Sakit</span>
                            <span class="px-2.5 py-1 rounded-lg bg-status-izin/15 text-status-izin text-xs font-bold">Opsional</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Module 2: Penilaian Formatif -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="order-2 lg:order-1 bg-surface-page p-6 sm:p-8 rounded-3xl border border-border-default shadow-card">
                    <div class="bg-surface-container-lowest rounded-2xl p-5 border border-border-default space-y-4">
                        <div class="flex items-center justify-between pb-3 border-b border-border-default">
                            <span class="text-xs font-bold text-text-main">Kategori Formatif &amp; Skala KKM</span>
                            <span class="text-xs text-on-surface-variant">0 – 100</span>
                        </div>
                        <div class="grid grid-cols-2 gap-3 text-xs">
                            <div class="p-3 rounded-xl bg-surface-page border border-border-default">
                                <span class="font-bold text-text-main block">Tugas Formatif</span>
                                <span class="text-on-surface-variant">Tersimpan per mapel &amp; tanggal</span>
                            </div>
                            <div class="p-3 rounded-xl bg-surface-page border border-border-default">
                                <span class="font-bold text-text-main block">Ulangan Harian</span>
                                <span class="text-on-surface-variant">Indikator Tuntas / Remedial</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="order-1 lg:order-2 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-status-sakit/15 text-status-sakit text-xs font-bold">
                        <span>Modul 02</span> &bull; <span>Asesmen Formatif</span>
                    </div>
                    <h2 class="text-3xl font-extrabold text-text-main font-display">Penilaian Formatif Tugas &amp; Ulangan Harian</h2>
                    <p class="text-base text-on-surface-variant leading-relaxed">
                        Guru dapat menginput nilai Tugas maupun Ulangan Harian dengan keypad numerik/desimal di HP, disertai penghitungan rata-rata kelas langsung dan deteksi ketuntasan terhadap standar KKM madrasah.
                    </p>
                    <ul class="space-y-3 text-sm text-on-surface-variant">
                        <li class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-brand shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            <span>Validasi batas nilai ketat pada rentang 0 – 100 dan semester aktif.</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-brand shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            <span>Kalkulasi ketuntasan klasikal otomatis sesuai Pengaturan KKM.</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-brand shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            <span>Transparansi langsung pada dashboard portofolio masing-masing siswa.</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Module 3: Jadwal & Analitik Waka -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="space-y-6">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-status-izin/15 text-status-izin text-xs font-bold">
                        <span>Modul 03</span> &bull; <span>Manajemen &amp; Supervisi</span>
                    </div>
                    <h2 class="text-3xl font-extrabold text-text-main font-display">Jadwal Anti-Bentrok &amp; Analitik Waka</h2>
                    <p class="text-base text-on-surface-variant leading-relaxed">
                        Waka Kurikulum dan Admin TU memetakan jadwal mengajar lintas rombel tanpa bentrok guru maupun kelas, serta memantau tren kehadiran 6 minggu dan mengekspor laporan CSV bersih (CSV injection safe).
                    </p>
                    <ul class="space-y-3 text-sm text-on-surface-variant">
                        <li class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-brand shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            <span>Deteksi bentrok jadwal otomatis dan tampilan Grid Mingguan Senin–Sabtu.</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-brand shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            <span>Import data massal Excel/CSV untuk Siswa, Guru, Kelas, dan Mapel.</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-brand shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            <span>Export CSV laporan akademik dan rekap presensi bulanan siap cetak.</span>
                        </li>
                    </ul>
                </div>
                <div class="bg-surface-page p-6 sm:p-8 rounded-3xl border border-border-default shadow-card">
                    <div class="grid grid-cols-2 gap-4 text-center">
                        <div class="p-4 rounded-2xl bg-surface-container-lowest border border-border-default">
                            <div class="text-xl sm:text-2xl font-extrabold text-brand mb-1 font-display">&lt; 60 Detik</div>
                            <div class="text-xs text-on-surface-variant font-medium">Target Presensi Kelas</div>
                        </div>
                        <div class="p-4 rounded-2xl bg-surface-container-lowest border border-border-default">
                            <div class="text-xl sm:text-2xl font-extrabold text-brand mb-1 font-display">4 Peran</div>
                            <div class="text-xs text-on-surface-variant font-medium">Admin, Waka, Guru, Siswa</div>
                        </div>
                        <div class="p-4 rounded-2xl bg-surface-container-lowest border border-border-default">
                            <div class="text-xl sm:text-2xl font-extrabold text-brand mb-1 font-display">0 Konflik</div>
                            <div class="text-xs text-on-surface-variant font-medium">Validasi Bentrok Jadwal</div>
                        </div>
                        <div class="p-4 rounded-2xl bg-surface-container-lowest border border-border-default">
                            <div class="text-xl sm:text-2xl font-extrabold text-brand mb-1 font-display">CSV &amp; Cetak</div>
                            <div class="text-xs text-on-surface-variant font-medium">Laporan Terstruktur</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-public-layout>
