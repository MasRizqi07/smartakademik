# Phase V3 Domain Acceptance Verification (`docs/PRD.md`)

Authority: `docs/PRD.md` locked MVP (Section 2, items 1-6).

| # | Locked MVP Item (`docs/PRD.md`) | Implementation & Rule | Status |
|---|---|---|---|
| 1 | Auth, RBAC, Profil & Manajemen Pengguna | Breeze + Spatie 4 roles (`admin_tu`, `waka_kurikulum`, `guru`, `siswa`), route `role:` middleware + method-level Livewire `abort_unless` + `#[Locked]` IDs, `must_change_password` redirect, `UserRoleManager`, `app:create-admin`, `ProfilGuru` self-only | PASS |
| 2 | Master Data Akademik & Jadwal Pelajaran | `SiswaManager`, `GuruManager`, `KelasManager`, `MapelManager`, `ImportExcel` (4 types, idempotent upserts + row errors), `JadwalManager` (conflict detection + DB unique constraints `(hari, jam_ke, guru_id)` & `(hari, jam_ke, kelas_id)`), `PengaturanManager` (`tahun_ajaran`, `semester_aktif`, `tanggal_mulai`, `tanggal_selesai` with `tanggal_selesai > tanggal_mulai`) | PASS |
| 3 | Input Presensi Harian (Real-Time) | `AbsensiGuru` enforces own schedule via `AbsensiPolicy`, today-only date (`tanggal === today()`), and today-only weekday (`hari === JadwalPelajaran::hariSekarang()`, empty on Sunday, 422 on non-today schedule); unique DB key `(siswa_id, jadwal_id, tanggal)`; `guru/dashboard` uses `scopeHariIni()` | PASS |
| 4 | Input Nilai Formatif | `NilaiGuru` scopes schedule lookup to `guru_id` first (preserving 403 when teacher does not own class/mapel), enforces `jenis` in `tugas` / `ulangan_harian`, accepts today or past dates within active semester window (`before_or_equal:today` + `[tanggal_mulai, tanggal_selesai]` when set) to allow teacher correction of same `(mapel_id, jenis, tanggal)`, and strictly validates scores `numeric|min:0|max:100` (decimals allowed, no clamping). `RekapNilai` correctly aggregates `ulangan_harian` (fixed `'uh'` mismatch); PTS/PAS columns stay `-` per PRD non-goals/G-V5 | PASS |
| 5 | Dashboard Siswa | `SiswaDashboard` scopes KPIs (`attendanceRate`, `avgGrade`) and tabs (`jadwal`, `absensi`, `nilai`) to active semester window when configured | PASS |
| 6 | Monitoring & Rekapitulasi Waka | `RekapAbsensi`, `RekapNilai`, `LaporanAkademik`, and `EventUjianManager` enforce `admin_tu`/`waka_kurikulum` access, constant query counts (`<= 6` / `<= 7`), active semester window defaults with explicit historical `startDate`/`endDate` filter, sanitized + rate-limited CSV exports, and added DB indexes (`absensi_jadwal_tanggal_idx`, `nilai_siswa_mapel_tanggal_idx`, `siswa_kelas_idx`) | PASS |

## Clarification on Editability Window (`NilaiGuru`)

Unlike daily real-time attendance (`AbsensiGuru`, which is locked to both today's date and today's weekday), formative assignments and tests (`NilaiGuru`) are commonly graded after collection. Therefore, `NilaiGuru` accepts dates `<= today()` within the active semester bounds (`tanggal_mulai..tanggal_selesai` when configured) and allows the owning subject teacher to update existing entries for the same `(siswa_id, mapel_id, jenis, tanggal)`. Future dates and out-of-window dates are rejected.
