<x-public-layout>
    <x-slot:title>Modul Sistem Akademik | SmartAkademik MAN 4 Jombang</x-slot:title>

    <section class="relative pt-12 pb-16 bg-brand-surface border-b border-border-default">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
            <h1 class="text-3xl sm:text-5xl font-extrabold text-text-main tracking-tight font-display">
                Modul Akademik Terpadu <span class="text-brand">untuk Operasional Madrasah</span>
            </h1>
            <p class="text-base sm:text-lg text-on-surface-variant max-w-2xl mx-auto leading-relaxed">
                Setiap modul dirancang mengikuti alur kerja harian guru di kelas, waka kurikulum, staf tata usaha, dan siswa.
            </p>
        </div>
    </section>

    <section class="py-14 sm:py-20 bg-surface-container-lowest">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16 sm:space-y-20">
            <!-- Module 1: Presensi -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
                <div class="space-y-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-brand">Modul 01 &bull; Operasional Kelas</p>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-text-main font-display">Presensi Harian Per Jam Pelajaran</h2>
                    <p class="text-sm sm:text-base text-on-surface-variant leading-relaxed">
                        Guru mencatat status Hadir, Izin, Sakit, atau Alfa langsung dari ponsel, mengisi sisa hadir dalam satu ketukan, dan menyimpan catatan alasan ketidakhadiran siswa.
                    </p>
                    <ul class="space-y-2.5 text-sm text-on-surface-variant">
                        <li class="flex items-start gap-2.5">
                            <svg class="w-5 h-5 text-brand shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            <span>Tombol cepat <strong>Isi Sisa Hadir</strong> lalu konfirmasi lewat <strong>Simpan Presensi</strong>.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <svg class="w-5 h-5 text-brand shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            <span>Terhubung langsung ke laporan matriks harian 1 sampai 31 di panel Waka.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <svg class="w-5 h-5 text-brand shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            <span>Target sentuh minimal 44px untuk penggunaan satu tangan di ruang kelas.</span>
                        </li>
                    </ul>
                </div>
                <div class="bg-surface-page p-6 rounded-2xl border border-border-default shadow-card">
                    <div class="bg-surface-container-lowest rounded-xl p-4 border border-border-default space-y-3">
                        <div class="flex items-center justify-between pb-3 border-b border-border-default">
                            <span class="text-xs font-bold text-text-main">Alur Status Presensi</span>
                            <span class="text-xs text-brand font-semibold">Per Jam Mengajar</span>
                        </div>
                        <div class="flex items-center justify-between p-3 rounded-lg bg-surface-page border border-border-default">
                            <span class="text-xs font-bold text-text-main">Hadir / Izin / Sakit / Alfa</span>
                            <span class="px-2.5 py-1 rounded-full bg-status-hadir/15 text-status-hadir text-xs font-bold">Terkendali</span>
                        </div>
                        <div class="flex items-center justify-between p-3 rounded-lg bg-surface-page border border-border-default">
                            <span class="text-xs font-bold text-text-main">Catatan Izin / Sakit</span>
                            <span class="px-2.5 py-1 rounded-full bg-status-izin/15 text-status-izin text-xs font-bold">Opsional</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Module 2: Penilaian Formatif -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
                <div class="order-2 lg:order-1 bg-surface-page p-6 rounded-2xl border border-border-default shadow-card">
                    <div class="bg-surface-container-lowest rounded-xl p-5 border border-border-default space-y-4">
                        <div class="flex items-center justify-between pb-3 border-b border-border-default">
                            <span class="text-xs font-bold text-text-main">Kategori Formatif &amp; Skala KKM</span>
                            <span class="text-xs text-on-surface-variant tabular-nums">0 sampai 100</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                            <div class="p-3 rounded-lg bg-surface-page border border-border-default">
                                <span class="font-bold text-text-main block">Tugas Formatif</span>
                                <span class="text-on-surface-variant">Tersimpan per mapel dan tanggal</span>
                            </div>
                            <div class="p-3 rounded-lg bg-surface-page border border-border-default">
                                <span class="font-bold text-text-main block">Ulangan Harian</span>
                                <span class="text-on-surface-variant">Indikator Tuntas atau Remedial</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="order-1 lg:order-2 space-y-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-status-sakit">Modul 02 &bull; Asesmen Formatif</p>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-text-main font-display">Penilaian Formatif Tugas &amp; Ulangan Harian</h2>
                    <p class="text-sm sm:text-base text-on-surface-variant leading-relaxed">
                        Guru memasukkan nilai Tugas maupun Ulangan Harian dengan keypad numerik atau desimal di ponsel, disertai perhitungan rata-rata kelas otomatis dan perbandingan terhadap KKM madrasah.
                    </p>
                    <ul class="space-y-2.5 text-sm text-on-surface-variant">
                        <li class="flex items-start gap-2.5">
                            <svg class="w-5 h-5 text-brand shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            <span>Validasi rentang nilai ketat 0 sampai 100 pada semester aktif.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <svg class="w-5 h-5 text-brand shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            <span>Perhitungan ketuntasan klasikal sesuai pengaturan KKM.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <svg class="w-5 h-5 text-brand shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            <span>Hasil penilaian langsung terlihat pada dashboard masing-masing siswa.</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Module 3: Jadwal & Analitik Waka -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
                <div class="space-y-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-status-izin">Modul 03 &bull; Manajemen &amp; Supervisi</p>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-text-main font-display">Jadwal Anti-Bentrok &amp; Analitik Waka</h2>
                    <p class="text-sm sm:text-base text-on-surface-variant leading-relaxed">
                        Waka Kurikulum dan Admin TU menyusun jadwal mengajar lintas rombel tanpa bentrok guru maupun kelas, memantau tren kehadiran 6 minggu, dan mengekspor laporan CSV aman.
                    </p>
                    <ul class="space-y-2.5 text-sm text-on-surface-variant">
                        <li class="flex items-start gap-2.5">
                            <svg class="w-5 h-5 text-brand shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            <span>Deteksi bentrok otomatis dan tampilan grid mingguan Senin sampai Sabtu.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <svg class="w-5 h-5 text-brand shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            <span>Impor data massal Excel atau CSV untuk Siswa, Guru, Kelas, dan Mapel.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <svg class="w-5 h-5 text-brand shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            <span>Ekspor CSV laporan akademik dan rekap presensi bulanan siap cetak.</span>
                        </li>
                    </ul>
                </div>
                <div class="bg-surface-page p-6 rounded-2xl border border-border-default shadow-card">
                    <div class="grid grid-cols-2 gap-4 text-center">
                        <div class="p-4 rounded-xl bg-surface-container-lowest border border-border-default">
                            <div class="text-xl font-extrabold text-brand mb-1 font-display tabular-nums">&lt; 60 Detik</div>
                            <div class="text-xs text-on-surface-variant font-medium">Target Presensi Kelas</div>
                        </div>
                        <div class="p-4 rounded-xl bg-surface-container-lowest border border-border-default">
                            <div class="text-xl font-extrabold text-brand mb-1 font-display tabular-nums">4 Peran</div>
                            <div class="text-xs text-on-surface-variant font-medium">Admin, Waka, Guru, Siswa</div>
                        </div>
                        <div class="p-4 rounded-xl bg-surface-container-lowest border border-border-default">
                            <div class="text-xl font-extrabold text-brand mb-1 font-display tabular-nums">0 Konflik</div>
                            <div class="text-xs text-on-surface-variant font-medium">Validasi Bentrok Jadwal</div>
                        </div>
                        <div class="p-4 rounded-xl bg-surface-container-lowest border border-border-default">
                            <div class="text-xl font-extrabold text-brand mb-1 font-display">CSV &amp; Cetak</div>
                            <div class="text-xs text-on-surface-variant font-medium">Laporan Terstruktur</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-public-layout>
