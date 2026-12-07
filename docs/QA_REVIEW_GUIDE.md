# Panduan Review & Pengujian QA — SmartAkademik MAN 4 Jombang

Dokumen ini disusun khusus sebagai acuan kerja bagi **QA Engineer, Reviewer Teknis, dan Auditor Klien** dalam memverifikasi integritas fungsional, keamanan, dan kepatuhan sistem **SmartAkademik**.

---

## 1. Rangkuman Hasil Pengujian Otomatis (Automated Test Suite)

Sistem SmartAkademik memiliki cakupan pengujian otomatis lengkap yang dapat dijalankan secara instan:

```bash
# Perintah eksekusi test suite standar:
php artisan test
```

### Metrik Pengujian Aktif
- **Total Pengujian:** 137 Tests
- **Total Assertion:** 973 Assertions
- **Tingkat Kelulusan:** 100% PASS (0 Failed, 0 Skipped)
- **Framework:** PHPUnit 12 / Laravel Testing Framework dengan SQLite In-Memory Isolation
- **Static Analysis & Lint:** Larastan PHPStan Level 5 (`composer analyse`) + Laravel Pint (`composer lint`) + ESLint (`--max-warnings=0`) + `scripts/check-discipline.sh`

---

## 2. Matriks Pengujian Fungsional per Role

### 2.1 Role: Admin / Tata Usaha (`admin_tu`)

| ID Skenario | Deskripsi Pengujian | File Tes Terkait | Kriteria Kelulusan (Expected Result) |
|---|---|---|---|
| **QA-ADM-01** | CRUD Master Data (Siswa, Guru, Kelas, Mapel) | [MasterDataCRUDTest.php](../tests/Feature/MasterDataCRUDTest.php) | Record berhasil dibuat, divalidasi, dan terhubung dengan relasi terkait di database. |
| **QA-ADM-02** | Pembuatan Akun Otomatis saat Siswa/Guru Dibuat | [MasterDataCRUDTest.php](../tests/Feature/MasterDataCRUDTest.php) | User record otomatis terbuat dengan email/NISN dan role yang tepat. |
| **QA-ADM-03** | Import Excel Siswa & User Provisioning | [ImportExcelTest.php](../tests/Feature/ImportExcelTest.php) | Baris valid diimport, akun dibuat, error baris invalid dilaporkan jelas tanpa crash. |
| **QA-ADM-04** | Pengaturan Semester & Durasi KBM | [PengaturanTest.php](../tests/Feature/PengaturanTest.php) | Perubahan semester dan jam KBM tersimpan persisten ke database. |
| **QA-ADM-05** | Manajemen & Edit Event Ujian + Audit Log | [EventUjianTest.php](../tests/Feature/EventUjianTest.php) | Admin dapat menambah, mencari, memfilter, mengedit (`openEditModal`, `peserta`, `status`), dan menghapus agenda ujian dengan jejak `audit_logs`. |

### 2.2 Role: Waka Kurikulum (`waka_kurikulum`)

| ID Skenario | Deskripsi Pengujian | File Tes Terkait | Kriteria Kelulusan (Expected Result) |
|---|---|---|---|
| **QA-WAK-01** | Input Jadwal & Deteksi Bentrok Guru | [JadwalCRUDTest.php](../tests/Feature/JadwalCRUDTest.php) | Sistem menolak input jika guru sudah terjadwal di rombel lain pada hari & JP yang sama (`error: guru_id`). |
| **QA-WAK-02** | Deteksi Bentrok Jadwal Rombel Kelas | [JadwalCRUDTest.php](../tests/Feature/JadwalCRUDTest.php) | Sistem menolak input jika rombel kelas sudah memiliki mapel lain pada hari & JP yang sama (`error: kelas_id`). |
| **QA-WAK-03** | Analitik Akademik Bebas Masalah $N+1$ | [LaporanAkademikTest.php](../tests/Feature/LaporanAkademikTest.php) | Jumlah kueri SQL tetap konstan ($O(1)$) saat memproses banyak kelas sekaligus. |
| **QA-WAK-04** | Integritas Perhitungan Math Analitik | [LaporanAkademikTest.php](../tests/Feature/LaporanAkademikTest.php) | Persentase presensi dan ketuntasan KKM akurat sesuai rumus matematika riil. |
| **QA-WAK-05** | Ekspor CSV Analitik & Rekap Absensi | [LaporanAkademikTest.php](../tests/Feature/LaporanAkademikTest.php), [WakaTest.php](../tests/Feature/WakaTest.php) | Berhasil men-download file CSV ber-BOM UTF-8 dengan status HTTP 200 stream. |
| **QA-WAK-06** | Matriks Bulanan (`1–31`), Tren 6 Minggu & Grid Mingguan | [WakaTest.php](../tests/Feature/WakaTest.php) | Matriks harian menampilkan status per tanggal, tren mingguan/perhatian/mapel dihitung dari DB riil, dan Grid Mingguan patuh pada isolasi peran. |

### 2.3 Role: Guru Pengampu (`guru`)

| ID Skenario | Deskripsi Pengujian | File Tes Terkait | Kriteria Kelulusan (Expected Result) |
|---|---|---|---|
| **QA-GRU-01** | Penguncian Tanggal Presensi ke Hari Ini | [AbsensiGuruTest.php](../tests/Feature/AbsensiGuruTest.php) | `$tanggal` dipaksa ke `today()` saat komponen mount; tanggal di UI bersifat read-only. |
| **QA-GRU-02** | Penolakan Manipulasi Tanggal Klien | [AbsensiGuruTest.php](../tests/Feature/AbsensiGuruTest.php) | Upaya memodifikasi properti `$tanggal` dari klien melempar `CannotUpdateLockedPropertyException`. |
| **QA-GRU-03** | Proteksi Pergantian Hari (Rollover Guard) | [AbsensiGuruTest.php](../tests/Feature/AbsensiGuruTest.php) | Seluruh aksi mutasi (`setPresence`, `markAllHadir`, `resetAll`, `saveNote`, `save`) mengembalikan status HTTP 422 jika hari telah berganti. |
| **QA-GRU-04** | Isolasi Jadwal Mengajar Pribadi | [JadwalCRUDTest.php](../tests/Feature/JadwalCRUDTest.php) | Guru A hanya melihat jadwal miliknya; mapel dan nama Guru B tidak muncul (`assertDontSee`). |
| **QA-GRU-05** | Penolakan Mutasi Jadwal oleh Guru | [JadwalCRUDTest.php](../tests/Feature/JadwalCRUDTest.php) | Panggilan `store` atau `delete` jadwal oleh guru dibatalkan dengan status HTTP 403 Forbidden. |
| **QA-GRU-06** | Input & Perhitungan Nilai Formatif | [NilaiGuruTest.php](../tests/Feature/NilaiGuruTest.php) | Guru dapat menyimpan nilai tugas/ulangan harian siswa yang diajarnya saja. |

### 2.4 Role: Siswa (`siswa`)

| ID Skenario | Deskripsi Pengujian | File Tes Terkait | Kriteria Kelulusan (Expected Result) |
|---|---|---|---|
| **QA-SIS-01** | Akses Dashboard Siswa | [SiswaDashboardTest.php](../tests/Feature/SiswaDashboardTest.php) | Siswa berhasil memuat dashboard pribadinya dengan status HTTP 200. |
| **QA-SIS-02** | Isolasi Data Antar Siswa | [SiswaDashboardTest.php](../tests/Feature/SiswaDashboardTest.php) | Dua siswa dengan data berbeda melihat data komputasi masing-masing, tidak tertukar. |
| **QA-SIS-03** | Penolakan Akses Siswa ke Modul Manajemen | [RBACTest.php](../tests/Feature/RBACTest.php) | Upaya siswa mengakses endpoint guru, waka, atau admin dibatalkan dengan 403 Forbidden. |

### 2.5 Modul Publik Terproteksi (`FEATURE_PUBLIC_MARKETING`)

| ID Skenario | Deskripsi Pengujian | File Tes Terkait | Kriteria Kelulusan (Expected Result) |
|---|---|---|---|
| **QA-PUB-01** | Persistensi Tiket Kontak & Rate Limiter | [PublicPagesHardeningTest.php](../tests/Feature/PublicPagesHardeningTest.php) | Tiket tersimpan ke `support_tickets`, status lookup tanpa PII, pembatasan laju 5 tiket / 10 menit aktif. |
| **QA-PUB-02** | Kalender, Prestasi & View Publik Tanpa Data Fiktif | [PublicPagesHardeningTest.php](../tests/Feature/PublicPagesHardeningTest.php) | Agenda & prestasi bersumber dari DB (`event_ujian`, `prestasi_siswa`), bebas mutasi anonim, metrik statis palsu, dan AI-slop CSS. |

---

## 3. Checklist Pengujian Keamanan & RBAC (Security Checklist)

QA Reviewer wajib memastikan skenario negatif berikut lolos verifikasi:

- [x] **Pemeriksaan Otorisasi Level Metode:** Guru 2 tidak dapat memanggil aksi `setPresence`, `resetAll`, atau `saveNote` pada jadwal milik Guru 1 (menghasilkan status HTTP 403).
- [x] **Pemeriksaan Siswa Luar Rombel:** Guru tidak dapat mengabsen `siswa_id` yang tidak terdaftar pada `kelas_id` jadwal tersebut (menghasilkan status HTTP 404).
- [x] **Whitelist Status Kehadiran:** Sistem menolak status di luar whitelist `['hadir', 'izin', 'sakit', 'alfa']` (misal: 'bolos' menghasilkan status HTTP 422).
- [x] **Non-Vacuity Cycle Testing:** Log bukti tes red/green untuk fitur penguncian tanggal dan isolasi jadwal tersimpan dan tervalidasi.

---

## 4. Prosedur Audit Disiplin Desain UI

Untuk memverifikasi bahwa tidak ada degradasi kualitas visual antarmuka:

```bash
# Jalankan script disiplin desain:
bash scripts/check-discipline.sh
```

### Nilai Ambang Batas Kelulusan:
1. `raw_hues_live = 0`: Tidak ada warna mentah Tailwind (contoh: `text-blue-500`, `bg-indigo-600`) pada view aktif.
2. `decoration_live = 0`: Tidak ada dekorasi arbitrer non-standar.
3. `static_numeric_literals_live = 0`: Tidak ada nilai metrik palsu/hardcoded pada kartu dashboard.
4. `exit_code = 0`: Seluruh aturan terpenuhi.

---

## 5. Prosedur Verifikasi Manual Cepat untuk QA & Klien

Jika tim QA ingin melakukan verifikasi manual melalui browser:

1. Jalankan aplikasi lokal:
   ```bash
   php artisan serve --port=8000
   ```
2. Buka browser pada resolusi smartphone (**375px width** via Chrome DevTools Mobile Emulation).
3. **Uji Kasus Guru 1:**
   - Login dengan `guru@smartakademik.test` / `password`.
   - Buka `/guru/absensi` $\rightarrow$ Pastikan tanggal hari ini terkunci dan tidak bisa diedit.
   - Buka `/guru/jadwal` $\rightarrow$ Pastikan hanya jadwal Matematika (Budi Santoso) yang tampil.
4. **Uji Kasus Guru 2:**
   - Login dengan `guru2@smartakademik.test` / `password`.
   - Buka `/guru/jadwal` $\rightarrow$ Pastikan hanya jadwal Fisika (Siti Aminah) yang tampil.
5. **Uji Kasus Waka Kurikulum:**
   - Login dengan `waka@smartakademik.test` / `password`.
   - Buka `/waka/jadwal` $\rightarrow$ Pastikan seluruh jadwal madrasah tampil lengkap.
   - Buka `/waka/laporan` $\rightarrow$ Klik tombol "Ekspor CSV" dan verifikasi file terunduh rapi.

---

## 6. Skenario User Acceptance Testing (UAT) End-to-End Madrasah

Gunakan skenario 12 langkah di bawah ini untuk uji terima resmi (*User Acceptance Test*) oleh Admin TU, Waka Kurikulum, Guru Pengampu, dan perwakilan Siswa sebelum go-live:

| ID | Aktor / Peran | Langkah Pengujian | Hasil yang Diharapkan | Status (Lulus / Gagal) |
|---|---|---|---|---|
| **UAT-01** | Admin Server | Jalankan `php artisan migrate --force`, `php artisan db:seed --class=RoleSeeder --force`, `php artisan app:create-admin`, dan `php artisan app:preflight`. | Akun admin terbuat tanpa error dan `app:preflight` keluar dengan kode `0` (`[PASS]` semua item). | `[ ]` |
| **UAT-02** | Admin TU | Login melalui `/login` dengan akun Admin TU produksi; cek menu *Pengaturan Akademik* dan atur `tahun_ajaran`, `semester_aktif`, `tanggal_mulai`, `tanggal_selesai`. | Login mengarahkan ke `/admin/dashboard`; periode & tanggal semester tersimpan dan tampil pada lencana header. | `[ ]` |
| **UAT-03** | Admin TU | Tambah/import Master Data (Kelas `X-A`, Guru, Mapel, Siswa) melalui UI `/admin/import` atau form CRUD masing-masing modul. | Data tersimpan, baris tidak valid ditolak dengan pesan Bahasa Indonesia jelas, import ulang tidak menduplikasi record. | `[ ]` |
| **UAT-04** | Admin TU | Uji manajemen akun di `/admin/users` (tambah akun baru password $\ge$ 8 huruf+angka, coba hapus akun sendiri atau demote admin terakhir). | Akun baru terbuat dan tercatat di `audit_logs`; sistem menolak penghapusan akun sendiri atau admin terakhir. | `[ ]` |
| **UAT-05** | Waka Kurikulum | Login sebagai Waka Kurikulum (`/waka/dashboard`), buka `/waka/jadwal`, buat 1 jadwal valid lalu coba buat jadwal bentrok guru/kelas di hari & jam sama. | Jadwal pertama tersimpan; jadwal bentrok ditolak dengan pesan validasi bahasa Indonesia. | `[ ]` |
| **UAT-06** | Guru Pengampu | Login sebagai Guru melalui smartphone (`375px`), buka `/guru/dashboard` & `/guru/absensi`. | Hanya jadwal hari ini milik guru yang muncul; tanggal terkunci ke hari ini (`Minggu/Senin/...`); seluruh tombol nyaman disentuh ($\ge 44\text{px}$). | `[ ]` |
| **UAT-07** | Guru Pengampu | Tandai status siswa (`Hadir`, `Izin` + catatan, `Sakit`, `Alfa`), lalu klik **Simpan Presensi**; muat ulang halaman. | Status berhasil tersimpan ke database dan tetap terpilih ketika halaman dimuat ulang; pada hari Minggu atau luar jadwal hari ini, tidak ada jadwal aktif yang dibuka paksa. | `[ ]` |
| **UAT-08** | Guru Pengampu | Buka `/guru/nilai`, pilih kelas/mapel, pilih `Tugas Formatif` atau `Ulangan Harian`, masukkan nilai valid `85.5`, lalu uji input `105` atau `-1`. | Nilai `85.5` tersimpan akurat; nilai `< 0` atau `> 100` ditolak validasi tanpa pemotongan angka diam-diam. | `[ ]` |
| **UAT-09** | Waka Kurikulum | Buka `/waka/rekap-absensi`, `/waka/rekap-nilai`, dan `/waka/laporan`; filter tanggal, lalu klik **Export CSV** / **Ekspor CSV**. | Angka agregasi sesuai data yang baru diinput; file CSV UTF-8 BOM terunduh bersih (nilai berawalan `=`, `+`, `-`, `@` tersanitasi). | `[ ]` |
| **UAT-10** | Siswa | Login sebagai Siswa (`/siswa/dashboard`), periksa tab *Jadwal Pelajaran*, *Riwayat Absensi*, dan *Nilai Formatif* serta info Wali Kelas. | Hanya data siswa bersangkutan yang tampil, angka kehadiran & nilai sesuai input guru, tab responsif di layar 375px. | `[ ]` |
| **UAT-11** | Semua / Penguji | Akses rute terlarang (misal Siswa ke `/admin/dashboard`) dan rute tidak dikenal `/tidak-ada-rute-uat`. | Halaman error `403` (*Akses Ditolak*) dan `404` (*Halaman Tidak Ditemukan*) berbahasa Indonesia tampil rapi tanpa *stack trace*. | `[ ]` |
| **UAT-12** | Admin Server | Jalankan `php artisan config:cache && php artisan route:cache && php artisan view:cache && php artisan event:cache` lalu muat ulang aplikasi. | Seluruh perintah cache selesai tanpa error closure/kompilasi dan aplikasi berjalan normal. | `[ ]` |

### Log Persetujuan UAT (Sign-Off)

| Peran Penilai | Nama | Tanggal Uji | Catatan / Temuan | Paraf |
|---|---|---|---|---|
| Kepala Madrasah / Wakamad | | | | |
| Waka Kurikulum | | | | |
| Admin TU / Operator EMIS | | | | |
| Perwakilan Guru Pengampu | | | | |
