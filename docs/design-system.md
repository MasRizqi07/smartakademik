# Design System — Platform Operasional Akademik MAN 4 Jombang

**Stack:** Tailwind CSS 3 (`Vite 8`) + Blade + Livewire 3.8 + Laravel 13.24
**Prinsip:** mobile-first, data-density tinggi tapi tetap scannable, dipakai guru buru-buru di sela jam mengajar — bukan dashboard kontemplatif.

---

## 1. Prinsip Desain

1. **Kecepatan input di atas estetika.** Guru checklist absensi dalam <60 detik per kelas. Setiap elemen UI di flow absensi/nilai harus mengurangi tap, bukan menambah dekorasi.
2. **Mobile-first, bukan mobile-adapted.** Desain dari layar 375px ke atas, bukan desktop yang di-squeeze.
3. **Status visual instan.** Warna dan ikon untuk status kehadiran (hadir/izin/sakit/alfa) harus bisa dibaca sekilas tanpa membaca teks.
4. **Netral secara institusional.** Bukan web pemasaran sekolah — hindari ornamen islami/dekoratif berat yang sudah ada di website utama. Ini alat kerja, tampilan tenang dan fungsional.

## 2. Token Architecture (3-Tier Semantic Tokens)

Sistem token memakai arsitektur CSS variables **3-tier** di [`resources/css/app.css`](../resources/css/app.css) yang diekspos ke Tailwind melalui [`tailwind.config.js`](../tailwind.config.js). Komponen dilarang memakai warna Tailwind mentah (seperti `bg-emerald-600`, `text-slate-700`) maupun arbitrary hex inline.

1. **Tier 1 — Primitives (`:root` CSS internal):** skema warna mentah (`--color-slate-*`, `--color-emerald-*`, `--color-amber-*`, `--color-sky-500`, `--color-rose-500`, `--color-green-500`). Tidak direferensikan langsung di Blade.
2. **Tier 2 — Canonical Semantic Tokens + RGB Channels (`resources/css/app.css`):**
   - **Brand:** `brand` (`#059669`), `brand-hover` (`#047857`), `brand-dark` (`#064e3b`), `brand-surface` (`#ecfdf5`) beserta `--color-brand*-rgb` untuk dukungan alpha modifier (`/10`, `/15`, `/20`, `/40`).
   - **Surface & Text:** `surface-page` (`#f8fafc`), `surface` (`#ffffff`), `border` (`#e2e8f0`), `text-primary` (`#0f172a`), `text-secondary` (`#475569`).
   - **Status & Feedback:** `status-hadir` (`#22c55e`), `status-izin` (`#f59e0b`), `status-sakit` (`#0ea5e9`), `status-alfa` (`#f43f5e`), `danger` (`#e11d48`), `info` (`#2563eb`).
3. **Tier 3 — M3 Compatibility Aliases:** `--color-surface-container-*`, `--color-on-surface*`, `--color-outline*`, `--color-primary*` yang tetap terpetakan di `:root` dan `tailwind.config.js` agar seluruh modul lama maupun baru seragam.

## 3. Tipografi

- **Font:** `Inter` (`font-sans`, fallback `Plus Jakarta Sans`) untuk keterbacaan tabel/formulir kecil, dan `Outfit` (`font-display`) untuk judul KPI & display portal, dengan `tabular-nums` untuk seluruh angka statistik dan matrik.
- **Skala:**
  - `text-xs` (12px) — label sekunder, timestamp
  - `text-sm` (14px) — body default, isi tabel
  - `text-base` (16px) — form input (mencegah auto-zoom iOS saat fokus input)
  - `text-lg` / `text-xl` — judul halaman, angka ringkasan
- **Weight:** `font-medium` untuk label & nama siswa/mapel, `font-normal` untuk body, `font-semibold` / `font-bold` untuk judul & CTA.

## 4. Spacing & Layout

- Grid dasar: kelipatan 4px (Tailwind default).
- Touch target minimum **44×44px** — krusial untuk checklist absensi di HP, guru harus bisa tap tanpa salah pencet siswa sebelah.
- Container mobile: padding horizontal `px-4`, list item vertical gap `gap-2`.
- Breakpoint utama: `sm:` (≥640px, tablet) dan `lg:` (≥1024px, desktop Admin/TU & Waka Kurikulum). Guru & Siswa flow didesain cukup di breakpoint default (mobile).

## 5. Komponen Kunci

### 5.1 Status Badge (Absensi)
Pill kecil, warna solid dari token status, teks putih, ikon opsional:
- Hadir → hijau
- Izin → amber
- Sakit → sky blue
- Alfa → rose

Jangan pakai warna sama untuk dua status berbeda — ini satu-satunya sinyal visual yang guru baca sambil buru-buru.

### 5.2 Checklist Absensi (komponen paling sering dipakai)
- List siswa per kelas, 1 baris = 1 siswa: nama + 4 tombol status (bukan dropdown — dropdown terlalu banyak tap).
- Default state: belum ditandai (abu-abu netral), bukan default "hadir" — mencegah guru asal-submit tanpa cek.
- Livewire: update per-tap tanpa reload, optimistic UI dengan indikator saving kecil.
- Sticky submit button di bawah layar (mobile) supaya guru tidak perlu scroll ke atas.

### 5.3 Form Input (Nilai Formatif)
- Numeric input dengan `inputmode="numeric"` (munculkan keypad angka di HP, bukan keyboard penuh).
- Validasi range (0–100) inline, bukan setelah submit.

### 5.4 Tabel Data (Admin/TU, Waka Kurikulum — desktop-oriented)
- Untuk CRUD master data & rekap: tabel standar dengan sort/filter, boleh lebih dense karena role ini dominan akses dari desktop TU.
- Pagination, bukan infinite scroll — data akademik butuh referensi baris yang stabil (mis. saat cross-check dengan dokumen fisik).

### 5.5 Identitas Brand, Navigasi Mobile & Cetak
- **Brand Monogram (`M4J`):** Komponen [`<x-application-logo>`](../resources/views/components/application-logo.blade.php) dan [`public/favicon.svg`](../public/favicon.svg) menampilkan logo resmi buku terbuka & topi wisuda madrasah dengan monogram `M4J`.
- **Sticky Mobile Bottom Nav:** Pada `< md` (`<768px`), `<nav data-mobile-bottom-nav>` memetakan hingga 4–5 rute primer per peran dengan target sentuh $\ge 44\text{px}$. Sticky action bar (`Simpan Presensi`, `Simpan Nilai`) diposisikan di `bottom-16 md:bottom-4` agar tidak tertutup bottom bar.
- **Lonceng Agenda (`upcomingEvents`):** Lazy computed property di `navigation.blade.php` yang hanya menjalankan kueri saat popover dibuka (`$bellOpen`), menjaga 0 overhead SQL pada render normal.

## 6. Aksesibilitas & Motion Terarah

- Kontras teks minimum AA (4.5:1 body, 3:1 elemen UI besar).
- Semua badge status punya teks/label, tidak hanya warna (untuk guru/siswa dengan buta warna).
- Focus state terlihat jelas (`ring-2 ring-brand/40` / `focus:border-brand` `focus:ring-brand/20`) — mendukung navigasi keyboard/tab di sisi Admin/TU.
- **Purposeful Motion & Print Isolation:** Hanya primitif berbasis data dan loading yang digunakan: `.progress-ring-circle` (SVG radial ring siswa), `.chart-bar-fill` (`@keyframes chartBarGrow`), dan `.skeleton-shimmer`, dengan dukungan penuh `@media (prefers-reduced-motion: reduce)` serta `@media print` yang menyembunyikan sidebar, topbar, dan bottom navigation.

## 7. Yang Sengaja Tidak Dibangun (MVP)

- Dark mode toggle
- Animasi dekoratif tak bermakna (`backdrop-blur`, `animate-ping`, `animate-float`, `hover-lift`, `glass-card`, `shadow-glow`, `text-gradient`, shader WebGL)
- Custom illustration berlebih — ikon UI operasional menggunakan Heroicons konsisten plus `<x-application-logo>`.

## 8. Post-audit & Hardening Decisions

1. **Feature Flagging:** Marketing public pages are gated behind `config('features.public_marketing')` (`FEATURE_PUBLIC_MARKETING=false`). Toggle via `.env` + `php artisan route:clear`.
2. **Token Discipline:** Brand & status colors must use canonical tokens (`brand`, `status-{hadir,izin,sakit,alfa}`, `danger`, `info`). Alpha modifiers (`/10`, `/15`) require RGB channel variables (`--color-*-rgb`) in `app.css` and CSS output verified by `scripts/check-discipline.sh`.
3. **Absensi "Isi Sisa sebagai Hadir":** Mutasi lokal murni pada component state untuk siswa belum ditandai, tidak menimpa status yang ada, tanpa direct DB write, wajib `wire:confirm`, persistensi hanya via `save()`.
4. **Hardened Public Pages Policy:** Modul publik (`/`, `/tentang`, `/fitur`, `/prestasi`, `/kalender`, `/bantuan`, `/kontak`) telah diperkeras dengan data riil (`PrestasiSiswa`, `EventUjian`, `PengaturanAkademik`, `SupportTicket` + rate limit 5 tiket / 10 menit), penghapusan mutasi anonim & angka palsu, serta rute aman `Route::has()` sambil tetap mempertahankan `FEATURE_PUBLIC_MARKETING=false` secara default di produksi.

