# SmartAkademik — MAN 4 Jombang

<p align="center">

  <img src="https://img.shields.io/badge/License-MIT-blue?style=flat-square" alt="License">
</p>

---

## 1. Tentang SmartAkademik

**SmartAkademik** adalah sistem informasi manajemen operasional akademik dan presensi kelas harian yang dirancang khusus untuk memfasilitasi kegiatan belajar mengajar (KBM) di **MAN 4 Jombang**.

### Posisi & Batasan Sistem (System Positioning)
> **PENTING:** SmartAkademik merupakan **layer operasional harian sekolah**, BUKAN pengganti sistem resmi Kementerian Agama (EMIS / SIMPATIKA / eRapor).

- **Fokus Utama:** Pencatatan kehadiran siswa per jam pelajaran (JP), pencatatan nilai formatif harian (`tugas` dan `ulangan_harian`), pemantauan jadwal pelajaran interaktif, dan rekap analitik waka kurikulum.
- **Nilai Formatif vs. eRapor:** Nilai yang terekam pada sistem ini adalah nilai formatif harian pendukung proses pembelajaran. Nilai akhir semester tetap diinput manual ke eRapor resmi Kemenag.
- **Ekosistem Digital Sekolah:** Tidak menduplikasi sistem lain yang sudah aktif di MAN 4 Jombang (CBT, Perpustakaan Digital, dan Website Profil Madrasah).

---

## 2. Fitur Utama Berdasarkan Peran (Role-Based Features)

SmartAkademik menerapkan Role-Based Access Control (RBAC) ketat berbasis 4 peran pengguna:

```mermaid
graph TD
    User([Pengguna Terautentikasi]) -->|Role Check| RBAC{Spatie RBAC}
    RBAC -->|admin_tu| Admin[Admin TU: Master Data, User Mgmt, Excel Bulk Import]
    RBAC -->|waka_kurikulum| Waka[Waka Kurikulum: Jadwal KBM, Deteksi Bentrok, Laporan & Rekap CSV]
    RBAC -->|guru| Guru[Guru: Presensi Hari Ini, Nilai Formatif, Jadwal Pribadi]
    RBAC -->|siswa| Siswa[Siswa: Dashboard Pribadi, Riwayat Kehadiran, Nilai Formatif]
```

### 1. Administrator Tata Usaha (`admin_tu`)
- **Master Data Management:** Pengelolaan data Siswa, Guru, Rombongan Belajar (Kelas), dan Mata Pelajaran (Mapel).
- **Import Massal Excel:** Import terstruktur data siswa, guru, kelas, dan mapel dengan validasi per baris, isolasi transaksi, dan pembuatan akun pengguna otomatis.
- **User, Role & Event Management:** Manajemen akun pengguna madrasah, penetapan role, reset kredensial, serta CRUD (buat, edit, filter, hapus) jadwal *Event Ujian* berjejak `AuditLog`.
- **Pengaturan Akademik:** Konfigurasi semester aktif, tahun ajaran, tanggal rentang semester, KKM bawaan, dan durasi KBM.

### 2. Waka Kurikulum (`waka_kurikulum`)
- **Manajemen Jadwal Pelajaran Terpadu (`Tabel` & `Grid Mingguan`):** Pengaturan jadwal KBM lintas rombel dan guru lengkap dengan tampilan tabel dan grid mingguan *Senin–Sabtu x Jam Ke-*.
- **Deteksi Bentrok Otomatis (Automated Conflict Detection):** Validasi real-time untuk mencegah jadwal guru bentrok pada slot waktu bersamaan dan jadwal kelas bentrok pada slot yang sama.
- **Rekap & Laporan Analitik Akademik ($O(1)$ Optimized):** Rekap presensi dengan mode **Matriks Bulanan (`1–31`)**, tren kehadiran **6 minggu**, daftar *Perlu Perhatian*, rincian ketuntasan per mata pelajaran, serta cetak/ekspor CSV tanpa $N+1$ query.
- **Export Rekap Presensi & Nilai (CSV):** Unduh rekapitulasi kehadiran dan nilai siswa siap cetak/olah dengan perlindungan injeksi formula.

### 3. Guru Pengampu (`guru`)
- **Presensi Kelas Hari Ini (Locked to Today):** Pencatatan absensi siswa (`H/I/S/A`) yang terkunci strictly pada hari KBM aktif, disertai kartu status sesi real-time (`BERLANGSUNG`, `AKAN DATANG`, `SELESAI`) dan tautan 1-tap ke kelas.
- **Batas Jadwal Mengajar Pribadi:** Guru hanya dapat mengakses dan mengabsen siswa pada jadwal kelas yang diampunya sendiri (`guru/jadwal` terisolasi).
- **Penilaian Formatif Terstruktur:** Input nilai tugas dan ulangan harian lengkap dengan kalkulasi rata-rata kelas & status KKM langsung.
- **Mobile-First UX:** Navigasi bawah persisten (*Bottom Nav*), bilah simpan lengket (*sticky*), dan tombol sentuh ($\ge 44\text{px}$) optimal untuk penggunaan langsung di ruang kelas via smartphone.

### 4. Siswa (`siswa`)
- **Dashboard Ringkasan Pribadi:** Grafik progres kehadiran radial SVG riil, kartu 4 status kehadiran, serta rata-rata nilai formatif.
- **Jadwal & Riwayat Presensi Transparan:** Penanda jadwal **Hari Ini** serta detail status kehadiran per tanggal dan jam pelajaran.
- **Kartu Nilai Formatif:** Akses transparan terhadap hasil evaluasi harian mata pelajaran terhadap KKM.

---

## 3. Arsitektur Teknologi (Tech Stack)

| Lapisan | Teknologi | Deskripsi |
|---|---|---|
| **Runtime & Backend** | PHP `^8.3` & Laravel `13.x` | Monolit web reaktif dengan middleware keamanan, otorisasi Policy, & perintah preflight CLI |
| **UI & Reaktivitas** | Livewire `3.x`, Volt, & Alpine.js | Interaksi real-time tanpa SPA API terpisah |
| **Desain & CSS** | Tailwind CSS `3.x` (Token Semantik) | Tata letak *mobile-first* dengan build Vite `8.x` |
| **RBAC & Keamanan** | Spatie Permission `8.x`, `AuditLog`, `SecurityHeaders` | Isolasi peran (`admin_tu`, `waka_kurikulum`, `guru`, `siswa`), sanitasi CSV, dan jejak audit |
| **Import / Export** | Maatwebsite Excel `3.x` & CSV UTF-8 BOM | Import massal Excel idempoten dengan batas 2 MB & ekspor stream berpelindung formula |
| **Database** | MySQL `>= 8.0` / MariaDB / SQLite | Constraint unik komposit & index performa lintas relasi akademik |


---

## 4. Persyaratan Sistem (Prerequisites)

Sebelum menjalankan aplikasi di lingkungan lokal atau server produksi, pastikan komponen berikut telah terpasang:

- **PHP** `^8.3` dengan ekstensi yang tercantum di [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md)
- **Composer** $\ge$ 2.6
- **Node.js** $\ge$ 20.19 atau $\ge$ 22.12 (diperlukan oleh Vite `^8.0.0`) dan **NPM** $\ge$ 10.x
- **Git**

---

## 5. Panduan Instalasi Lokal (Setup Guide)

Ikuti langkah-langkah berikut untuk menjalankan SmartAkademik secara lokal:

### 1. Kloning Repositori
```bash
git clone https://github.com/MasRizqi07/smartakademik.git
cd smartakademik
```

### 2. Instalasi Dependensi PHP & Node.js
```bash
composer install
npm install
```

### 3. Konfigurasi Lingkungan (`.env`)
Salin file template lingkungan dan buat kunci aplikasi:
```bash
cp .env.example .env
php artisan key:generate
```

Pastikan variabel timezone madrasah terpasang di `.env`:
```ini
APP_NAME=SmartAkademik
APP_ENV=local
APP_KEY=base64:...
APP_DEBUG=true
APP_URL=http://localhost:8000
APP_TIMEZONE=Asia/Jakarta
APP_LOCALE=id
APP_FALLBACK_LOCALE=id
APP_FAKER_LOCALE=id_ID

DB_CONNECTION=sqlite
# Jika menggunakan MySQL di production:
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=smartakademik
# DB_USERNAME=root
# DB_PASSWORD=secret
```

### 4. Migrasi Database dan Seeding Data Uji
Di lingkungan `local`/`testing`, `DatabaseSeeder` otomatis memanggil `RoleSeeder` dan `DemoSeeder`. Pada lingkungan `production`, `DatabaseSeeder` **hanya** menjalankan `RoleSeeder` tanpa membuat akun demo; gunakan `php artisan app:create-admin` (lihat [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md)):
```bash
# Untuk SQLite pastikan file database tersedia jika belum ada:
# Windows PowerShell:
New-Item -ItemType File -Path database\database.sqlite -Force

php artisan migrate:fresh --seed
```

### 5. Kompilasi Aset Frontend
```bash
# Untuk pengembangan lokal:
npm run dev

# Atau build untuk mode produksi:
npm run build
```

### 6. Menjalankan Server Lokal
```bash
php artisan serve
```
Akses sistem di browser: **[http://127.0.0.1:8000](http://127.0.0.1:8000)**

---

## 6. Akun Uji Coba Bawaan (Default Test Credentials)

Setelah menjalankan `php artisan db:seed`, sistem menyediakan kredensial pengujian berikut:

| Peran | Email Login | Password Default | Keterangan / Akses |
|---|---|---|---|
| **Admin TU** | `admin@smartakademik.test` | `password` | Akses penuh master data & import Excel |
| **Waka Kurikulum** | `waka@smartakademik.test` | `password` | Manajemen jadwal & rekap analitik |
| **Guru 1** | `guru@smartakademik.test` | `password` | Budi Santoso, S.Pd. (Mapel Matematika) |
| **Guru 2** | `guru2@smartakademik.test` | `password` | Siti Aminah, M.Pd. (Mapel Fisika) |
| **Siswa** | `siswa@smartakademik.test` | `password` | Siswa kelas X-A (Riwayat presensi & nilai) |

---

## 7. Pengujian & Kualitas Kode (Quality Assurance)

Proyek ini dilengkapi dengan suite pengujian otomatis yang komprehensif untuk memastikan reliabilitas dan kepatuhan sistem:

### Menjalankan Seluruh Test Suite (PHPUnit)
```bash
# Menjalankan seluruh pengujian unit & fitur (137 tests, 973 assertions)
php artisan test

# Pemeriksaan gaya kode, lint JS, & analisis statis
composer lint
composer analyse
npx eslint --max-warnings=0 resources/js

# Verifikasi kesiapan pra-produksi
php artisan app:preflight
```

### Menjalankan Audit Disiplin Desain UI
Script audit mendeteksi pelanggaran warna arbitrer, dekorasi non-standar, hardcoded metrics, dan dokumentasi usang:
```bash
# Git Bash / Linux:
bash scripts/check-discipline.sh

# Windows PowerShell:
& "C:\Program Files\Git\bin\bash.exe" scripts/check-discipline.sh
```
*Hasil yang diharapkan: `raw_hues_live=0`, `decoration_live=0`, `static_numeric_literals_live=0`, `stale_version_claims_docs=0`, `exit_code=0`.*

### Dokumentasi Terkait
- [Panduan Deployment Produksi (DEPLOYMENT.md)](docs/DEPLOYMENT.md)
- [Arsitektur Sistem (ARCHITECTURE.md)](docs/ARCHITECTURE.md)
- [Pedoman Sistem Desain UI/UX (DESIGN.md)](docs/DESIGN.md)
- [Panduan Pengujian untuk Tim QA (QA_REVIEW_GUIDE.md)](docs/QA_REVIEW_GUIDE.md)
- [Buku Panduan Pengguna (USER_MANUAL.md)](docs/USER_MANUAL.md)

---

## 8. Lisensi & Hak Cipta

Dikembangkan untuk lingkungan operasional pendidikan **MAN 4 Jombang PP. Mamba'ul Ma'arif Denanyar Jombang**. Hak Cipta &copy; 2026 SmartAkademik. Berlisensi di bawah [MIT License](LICENSE).
