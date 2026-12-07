# V0 Recon & Gap Analysis (Baseline `76be82b`)

Baseline verification run on branch `feat/v1-completion` (branched from `origin/main` at `76be82b`).
No application code was modified in V0.

## 1. STOP Gate G-V1 Verification

- **PASSED** (`gv1.txt`):
  - `git grep -n "take(3)" origin/main -- resources/views/guru/dashboard.blade.php` returned empty (`GREP_EXIT:1`).
  - `git ls-tree origin/main scratch` returned empty (`LSTREE_EXIT:0`).

## 2. Baseline Verification Loop Results

| Check | Outcome | Evidence File |
|---|---|---|
| `composer validate --strict` | PASS (`EXIT_CODE:0`) | `composer-validate.txt` |
| `composer install --no-interaction` | PASS (`EXIT_CODE:0`) | `composer-install.txt` |
| `vendor\bin\pint --test` | **FAIL (`EXIT_CODE:1`) — 41 files fail formatting** | `pint.txt` |
| `php vendor/phpunit/phpunit/phpunit --testdox` | PASS (`OK (96 tests, 380 assertions)`) | `tests.txt` |
| `php artisan route:list -v` | PASS (`Showing [42] routes`, `EXIT_CODE:0`) | `routes.txt` |
| `php artisan migrate:fresh --seed` (throwaway SQLite) | PASS (`EXIT_CODE:0`) | `migrate-fresh.txt` |
| `composer audit` | **FAIL (`EXIT_CODE:1`) — 45 advisories across 10 packages** | `composer-audit.txt` |
| `npm audit --omit=dev` | PASS (`found 0 vulnerabilities`, `EXIT_CODE:0`) | `npm-audit.txt` |
| `npm run build` | PASS (`vite v8.2.1`, `EXIT_CODE:0`) | `build.txt` |
| `scripts/check-discipline.sh` | PASS (`EXIT_CODE:0`) | `check-discipline.txt` |
| `php artisan route:cache` | PASS (`EXIT_CODE:0`, cleared immediately after) | `route-cache.txt` |

## 3. Confirmation / Refutation of Section 0 Items

1. **Seeders create default `bcrypt('password')` users unconditionally — CONFIRMED.**
   - `database/seeders/DatabaseSeeder.php:18` unconditionally runs `$this->call(RoleAndUserSeeder::class)`.
   - `database/seeders/RoleAndUserSeeder.php:27,34,41,52,63,95` seeds `@smartakademik.test` accounts with `bcrypt('password')`.
2. **Missing CI, Larastan, `preventLazyLoading`, `Password::defaults()`, `URL::forceScheme` — CONFIRMED.**
   - `.github/workflows` does not exist (`Test-Path` false).
   - `composer.json` only includes `laravel/pint`; no `larastan/larastan`.
   - `app/Providers/AppServiceProvider.php:25-29` only registers `Gate::policy(...)`; `git grep` for `Password::defaults|preventLazyLoading|forceScheme` returned 0 hits.
3. **Missing error views, security headers middleware, and `.env.example` production block — CONFIRMED.**
   - `resources/views/errors/` does not exist (`Test-Path` false).
   - `bootstrap/app.php:20-22` appends only `EnsurePasswordIsChanged`.
   - `.env.example:4,33,39` sets `APP_DEBUG=true`, `SESSION_ENCRYPT=false`, `QUEUE_CONNECTION=database` without a commented production block.
4. **CSV formula injection in `RekapAbsensi::exportCsv` and `LaporanAkademik::exportCsv` — CONFIRMED.**
   - `grep-csv.txt`: `app/Livewire/Waka/RekapAbsensi.php:115-125` and `app/Livewire/Waka/LaporanAkademik.php:96-104` write raw strings (`$siswa->nama`, `$siswa->kelas?->nama_kelas`, `$kls->nama_kelas`, `$kls->tingkat`) directly to `fputcsv`.
5. **G6 method-level authorization missing & `UserRoleManager` safeguards — CONFIRMED.**
   - Missing `hasRole`/`authorize` in mutating methods of:
     - `app/Livewire/Admin/UserRoleManager.php` (`openCreateModal`, `openEditModal`, `save`, `deleteUser`)
     - `app/Livewire/Admin/SiswaManager.php` (`create`, `edit`, `store`, `createUserAccount`, `generateMissingAccounts`, `delete`)
     - `app/Livewire/Admin/GuruManager.php` (`create`, `edit`, `store`, `delete`)
     - `app/Livewire/Admin/KelasManager.php` (`create`, `edit`, `store`, `delete`)
     - `app/Livewire/Admin/MapelManager.php` (`create`, `edit`, `store`, `delete`)
     - `app/Livewire/Admin/PengaturanManager.php` (`mount`, `saveSettings`)
     - `app/Livewire/Admin/ImportExcel.php` (`downloadTemplate`, `import`)
     - `app/Livewire/Admin/EventUjianManager.php` (`openAddModal`, `saveEvent`, `deleteEvent`)
     - `app/Livewire/Guru/ProfilGuru.php` (`mount`, `openEdit`, `updateProfile`)
     - `app/Livewire/Waka/RekapAbsensi.php` (`mount`, `exportCsv`)
   - `UserRoleManager::save` (`lines 56-84`) allows self-demotion and demoting the last `admin_tu`; `deleteUser` (`lines 86-98`) blocks self-delete (`$id === auth()->id()`) but does not block deleting the last `admin_tu`.
6. **Attendance picker shows jadwal of any weekday — CONFIRMED.**
   - `app/Livewire/Guru/AbsensiGuru.php:69-72` queries `where('guru_id', $guru->id)->orderBy('jam_ke')->get()` without filtering `hari` to today's weekday. `jadwalOrFail()` (`lines 35-42`) checks `$this->tanggal === today()->toDateString()` but does not reject a jadwal from another weekday.
   - `resources/views/guru/dashboard.blade.php:112` also omits `where('hari', $namaHariIni)`.
7. **UI defects in `guru/dashboard.blade.php` — CONFIRMED.**
   - `resources/views/guru/dashboard.blade.php:5` displays `Teacher Dashboard`.
   - `resources/views/guru/dashboard.blade.php:10` uses `{{ date('l, d F Y') }}` with `config/app.php:81` `locale => 'en'`.
   - `resources/views/guru/dashboard.blade.php:46,58,70,82,97,104,136,140,157,167` all reuse the 3-line SVG path `M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5` (107 occurrences across 18 Blade views).
   - `resources/views/guru/dashboard.blade.php:161` contains `"Pencatatan kehadiran Hadir/Izin/Sakit/Alfa touch target 44px"`.
8. **PRD §9 open questions (semester window, hosting target) — CONFIRMED.**
   - `database/migrations/2026_08_25_000002_create_pengaturan_akademik_table.php:14` already has `tahun_ajaran`, but lacks `tanggal_mulai` and `tanggal_selesai`. Reports mix all dates unless manually filtered.
   - No `docs/DEPLOYMENT.md` (`Test-Path` false).
9. **Missing indexes on hot queries — CONFIRMED.**
   - `2026_08_11_030500_create_absensi_table.php:22`: only `unique(['siswa_id', 'jadwal_id', 'tanggal'])`; missing `(jadwal_id, tanggal)` index.
   - `2026_08_11_030600_create_nilai_formatif_table.php`: no composite `(siswa_id, mapel_id, tanggal)` index.
   - `2026_08_11_030200_create_siswa_table.php:15`: `foreignId('kelas_id')` has no explicit index (MySQL creates FK index automatically, SQLite does not; explicit index ensures parity).
10. **`routes/web.php:23` `dashboard` closure vs `route:cache` — PARTIALLY REFUTED / CONFIRMED.**
    - `routes/web.php:23-37` is indeed a Closure, **but** `php artisan route:cache` currently succeeds (`route-cache.txt`, `EXIT_CODE:0`) in Laravel 13.24 via serializable closures; converting it to an invokable controller remains scheduled in V5.2.
11. **Missing `docs/DEPLOYMENT.md` and production preflight — CONFIRMED.**
    - `docs/DEPLOYMENT.md` does not exist; no `app:preflight` Artisan command exists.

## 4. Additional Defects Discovered in V0

- **D-V0-1 (`composer audit` failures, `composer-audit.txt`):** 45 advisories across 10 packages on locked versions (`laravel/framework v13.24.0`, `maatwebsite/excel 3.1.69`, `phpoffice/phpspreadsheet 1.30.6`, `league/commonmark 2.9.2`, `symfony/http-foundation v7.4.16`, etc.), including `critical` (`CVE-2026-114509`) and `high` advisories in runtime dependencies. Needs dependency resolution or explicit handling in V1 CI.
- **D-V0-2 (`pint --test` failure, `pint.txt`):** 41 existing PHP files fail Laravel Pint checks (`EXIT_CODE:1`). Needs cleanup before V1 CI can go green.
- **D-V0-3 (`app/Livewire/Guru/ProfilGuru.php:22,30`):** Falls back to `Guru::first()` when `auth()->user()` has no `Guru` row, exposing another teacher's profile and allowing `updateProfile()` to overwrite it; also hardcodes fallback NIP `198501012010011001`.
- **D-V0-4 (`app/Livewire/Guru/NilaiGuru.php:89,127,137-140`):** Lookup `JadwalPelajaran::where('kelas_id', $kelasId)->where('mapel_id', $mapelId)->first()` is not filtered by `$guru->id`; `save()` silently clamps values (`< 0` -> `0`, `> 100` -> `100`) instead of validating `numeric|min:0|max:100`.
- **D-V0-5 (`app/Livewire/Admin/UserRoleManager.php:33-34`):** Allows any arbitrary role string (`'role' => 'required|string'` without `exists:roles,name`) and accepts 6-char passwords (`min:6`) without `Password::defaults()`.
- **D-V0-6 (`resources/views/livewire/guru/nilai-guru.blade.php:6,42-43` & `resources/views/guru/dashboard.blade.php:170-171` & `resources/views/waka/dashboard.blade.php:10,118-120`):**
  - Copy refers to `Tujuan Pembelajaran (TP 1-5)`, `Asesmen Sumatif`, and `Laporan Rapor Nilai` / `cetak rapor`, which contradicts PRD §2/§8 and the actual `nilai_formatif` schema (`tugas`, `ulangan_harian`, no TP field).
  - `waka/dashboard.blade.php:10` hardcodes `"Semester Ganjil 2026/2027"`.
- **D-V0-7 (Docs mismatches flagged in PR #2 / R10):**
  - `README.md:90`: claims `Node.js >= 18.x`, while `package-lock.json` locks `vite v8.2.1` (requiring Node `^20.19.0 || >=22.12.0`).
  - `docs/USER_MANUAL.md:89-90`: instructs teachers to enter `Tujuan Pembelajaran (TP)` and choose `Kuis`, neither of which exists in `NilaiGuru` or `nilai_formatif`.
  - `README.md:202-205` & `docs/ARCHITECTURE.md` & `docs/DESIGN.md` & `docs/QA_REVIEW_GUIDE.md`: contain hardcoded local developer Windows links (`file:///d:/MY%20CODE/ANTIGRAVITY/PHP/...`).
