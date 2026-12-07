# Pedoman Desain & Sistem UI/UX — SmartAkademik MAN 4 Jombang

Dokumen ini mendefinisikan sistem desain, filosofi antarmuka pengguna (UI), arsitektur token semantik, standar komponen, dan aturan disiplin desain visual pada sistem **SmartAkademik**. Dokumen ini diperuntukkan bagi **UI/UX Designer, Frontend Engineer, QA Reviewer, dan Klien**.

---

## 1. Filosofi Desain (Design Philosophy)

SmartAkademik dirancang dengan prinsip **"Utilitarian Speed Over Frivolous Decoration"**:

1. **Efisiensi Input di Lapangan:**
   Seorang guru di ruang kelas harus mampu menyelesaikan presensi satu rombel (30–35 siswa) dalam waktu kurang dari 60 detik langsung dari ponsel pintar. Antarmuka harus meminimalkan jumlah tap, bukan menambahkan animasi atau dekorasi yang memperlambat alur kerja.
2. **Mobile-First Realitas Ruang Kelas:**
   Desain dibangun dari viewport terkecil **375px (lebar layar smartphone)** sebagai standar dasar, bukan antarmuka desktop yang sekadar dipersempit (*shrunk*).
3. **Keterbacaan & Sinyal Visual Instan:**
   Status absensi (*Hadir, Izin, Sakit, Alfa*) memiliki identitas warna dan ikonografi yang kontras dan langsung terbaca dalam sekali lirik (*instant scannability*).
4. **Netral & Profesional Institusional:**
   Sebagai alat kerja harian internal madrasah, antarmuka mengedepankan ketenangan visual, kontras yang memenuhi standar aksesibilitas WCAG AA, dan menghindari ornamen dekoratif berat.

---

## 2. Arsitektur Token Semantik (3-Tier Token System)

Sistem styling SmartAkademik mengadopsi **arsitektur token 3-tier** (`Tier 1 Primitives` di [`resources/css/app.css`](../resources/css/app.css), `Tier 2 Semantic Tokens` & RGB channels, serta `Tier 3 M3 Aliases`) yang terekspos di [`tailwind.config.js`](../tailwind.config.js).

```mermaid
graph TD
    Tokens[Sistem Token 3-Tier] --> Surfaces[Surface & Text Tokens]
    Tokens --> Brand[Brand & Feedback Tokens]
    Tokens --> Status[Status Kehadiran Siswa]
    Tokens --> Motion[Purposeful SVG & CSS Motion]

    Surfaces --> S1["surface-page (#f8fafc) & surface (#ffffff)"]
    Surfaces --> S2["surface-container-low (#f1f5f9) & surface-container (#e2e8f0)"]
    Surfaces --> S3["text-primary (#0f172a) & text-secondary (#475569)"]

    Brand --> B1["brand (Hijau Madrasah: #059669)"]
    Brand --> B2["brand-hover (#047857) & brand-dark (#064e3b)"]
    Brand --> B3["brand-surface (#ecfdf5) & danger (#e11d48)"]

    Status --> St1["status-hadir (Green: #22c55e)"]
    Status --> St2["status-izin (Amber: #f59e0b)"]
    Status --> St3["status-sakit (Sky: #0ea5e9)"]
    Status --> St4["status-alfa (Rose: #f43f5e)"]
```

### 2.1 Palet Warna Semantik Utama

| Token Semantik | Kode Hex | Peruntukan / Penggunaan |
|---|---|---|
| `bg-brand` / `--color-brand` | `#059669` | Warna identitas utama MAN 4 Jombang, tombol CTA primer, indikator aktif |
| `bg-brand-hover` | `#047857` | State hover pada tombol primer |
| `bg-brand-dark` / `text-brand-dark` | `#064e3b` | Badge kontras tinggi dan aksen gelap |
| `bg-brand-surface` | `#ecfdf5` | Latar highlight lembut dan item navigasi aktif |
| `bg-surface-page` / `bg-surface-container-low` | `#f8fafc` / `#f1f5f9` | Latar halaman aplikasi dan header tabel |
| `bg-surface` / `bg-surface-container-lowest` | `#ffffff` | Latar kartu (*card*), modal, topbar, dan tabel |
| `border-border` / `border-border-default` | `#e2e8f0` | Garis batas kartu, input, dan pembatas baris |
| `text-text-primary` / `text-text-main` | `#0f172a` | Warna teks utama untuk judul dan isi tabel |
| `text-text-secondary` / `text-on-surface-variant` | `#475569` | Teks sekunder, label formulir, timestamp |

### 2.2 Token Status Presensi Siswa

Warna status presensi tidak boleh dipertukarkan untuk menjaga refleks visual guru:

```
┌──────────────┬──────────────┬──────────────┬──────────────┐
│    HADIR     │     IZIN     │    SAKIT     │     ALFA     │
│   #22c55e    │   #f59e0b    │   #0ea5e9    │   #f43f5e    │
│ status-hadir │ status-izin  │ status-sakit │ status-alfa  │
└──────────────┴──────────────┴──────────────┴──────────────┘
```

---

## 3. Kebijakan "Zero Raw Hues" & Disiplin Desain

Untuk menjaga konsistensi identitas visual dan mencegah regresi desain yang berantakan, SmartAkademik menerapkan aturan ketat yang diverifikasi otomatis via script [scripts/check-discipline.sh](../scripts/check-discipline.sh):

1. **Larangan Penggunaan Raw Utility Hues:**
   Dilarang menggunakan utility warna arbitrary Tailwind seperti `bg-blue-600`, `text-indigo-500`, atau `bg-purple-700` pada view aplikasi aktif. Seluruh styling wajib menggunakan token semantik (`primary`, `secondary`, `status-*`, `surface-*`).
2. **Larangan Dekorasi Arbitrer:**
   Dilarang menggunakan efek animasi berlebih, backdrop blur berat yang mengorbankan performa perangkat *low-end*, atau border ornamen non-standar.
3. **Larangan Hardcoded Metric Literals:**
   Seluruh angka analitik pada dashboard (persentase kehadiran, rata-rata nilai, total siswa) wajib merupakan data komputasi riil atau fallback `-` jika data belum tersedia. Dilarang menempatkan angka statis palsu seperti `95.5%` atau `85.0%`.

---

## 4. Sistem Tipografi & Skala Teks

SmartAkademik memadukan **Inter** (`font-sans`, fallback `Plus Jakarta Sans`) untuk keterbacaan tabel dan formulir harian, serta **Outfit** (`font-display`) untuk judul KPI dan angka hero dengan `tabular-nums`:

| Skala / Kelas | Ukuran | Line Height | Penggunaan |
|---|---|---|---|
| `font-headline-lg` | 24px | 1.33 | Judul utama dashboard dan halaman modul |
| `font-headline-md` | 20px | 1.4 | Judul kartu seksi dan modal dialog |
| `font-label-md` | 14px | 1.43 | Teks tombol CTA, tab navigasi aktif |
| `font-body-default`| 14px | 1.43 | Teks isi default, sel tabel, keterangan |
| `text-xs` | 12px | 1.4 | Label formulir, pill status, timestamp |
| `text-[10px]` | 10px | 1.2 | Badge akronim, pill hari/jam kecil |

---

## 5. Standar Komponen Antarmuka (Component Library)

### 5.1 Identitas Brand (`M4J`) & Shell Navigasi
- Komponen [`<x-application-logo>`](../resources/views/components/application-logo.blade.php) dan [`public/favicon.svg`](../public/favicon.svg) dipakai seragam pada sidebar, topbar mobile, portal, login, dan tata letak publik.
- Sidebar desktop dilengkapi quick-filter (`navQuery`) untuk Admin/Waka, serta popover lonceng `upcomingEvents` berbasis Livewire `#[Computed]` lazy saat dibuka.
- Di bawah `md` (`<768px`), `<nav data-mobile-bottom-nav>` menyediakan navigasi jempol persisten sesuai peran pengguna.

### 5.2 Baris Checklist Presensi (Attendance Roster Row)
Komponen paling sering digunakan guru di ruang kelas:
- **Tampilan 1 Siswa = 1 Baris Jelas:** Menampilkan nomor urut, NISN, nama lengkap siswa, dan 4 tombol status (`H` / `I` / `S` / `A`) bertarget sentuh minimal $44\text{px}$.
- **Feedback Visual:** Tombol status yang aktif mendapatkan warna solid token status dengan teks kontras tinggi, sedangkan tombol tidak aktif menggunakan outline netral tipis.
- **Sticky Action Bar:** Tombol **Simpan Presensi** dan **Simpan Nilai** mengambang di `bottom-16 md:bottom-4` agar tetap mudah ditekan di atas mobile bottom navigation.

### 5.3 Visualisasi Data & Matriks Analitik (Purposeful Motion)
- **Siswa Dashboard:** Grafik progres kehadiran SVG radial (`.progress-ring-circle`) disertai kartu 4 status kehadiran dan penanda jadwal `Hari Ini`.
- **Waka Rekap & Laporan:** Mode **Matriks Bulanan (1–31)** dengan sticky kolom siswa, grafik batang tren kehadiran **6 Minggu** (`.chart-bar-fill`), widget *"Perlu Perhatian"* (`< 75%`), rincian ketuntasan **per Mata Pelajaran**, serta **Grid Jadwal Mingguan** (`Senin–Sabtu x Jam Ke-`).

### 5.4 Filter, Pagination & Empty State Reusable
- Pill selector hari (*Semua Hari, Senin–Sabtu*) dan filter terstruktur menggunakan komponen [`<x-pagination-summary>`](../resources/views/components/pagination-summary.blade.php) dan [`<x-empty-state>`](../resources/views/components/empty-state.blade.php).

### 5.5 Data Table Responsive
- Wadah tabel dibungkus dalam `overflow-x-auto` dengan garis batas halus `border-border-default/60`.
- Baris tabel memiliki state hover semantik lembut `hover:bg-surface-container-low`.
- Sel tabel aksi ditempatkan di sisi kanan dengan target sentuh tombol $\ge 44\text{px}$ atau tooltip jelas.

---

## 6. Spesifikasi Viewport Mobile (375px)

Untuk memastikan pengoperasian di smartphone kelas menengah bawah berjalan mulus:
- **Touch Target:** Semua elemen interaktif (tombol, input select, link menu) memiliki tinggi minimal `h-touch-target` ($44\text{px}$) atau padding seimbang.
- **Padding Container:** Menggunakan `p-4` atau `p-5` pada perangkat mobile agar ruang pandang data maksimal tanpa terbuang oleh margin kosong.
- **Sticky Actions Bar:** Tombol simpan utama presensi dan nilai tetap dapat diakses dengan mudah tanpa perlu scrolling panjang yang melelahkan.

---

## 7. Verifikasi Visual & Pengujian Kualitas Desain

Setiap perubahan tampilan antarmuka divalidasi dengan checklist berikut:
1. Menjalankan `scripts/check-discipline.sh` untuk memastikan 0 pelanggaran warna dan token.
2. Memeriksa responsivitas pada resolusi 375x812 (iPhone SE / Android Compact).
3. Menguji kontras teks terhadap latar belakang menggunakan rasio minimal 4.5:1 (WCAG AA).
4. Memastikan tidak ada pergeseran tata letak (*Cumulative Layout Shift*) saat Livewire memperbarui DOM.
