# Phase V6 Self-Review — Deployment & Operations Documentation

## Changes Made
1. **Deployment Guide (`docs/DEPLOYMENT.md`):**
   - Authored full Indonesian production deployment manual covering PHP `^8.3` + 23 exact `composer.lock` PHP extensions, Node `>= 20.19` / `>= 22.12` (Vite `^8.0.0`), Nginx/PHP-FPM and cPanel/Apache `public/` web-root topologies, `.env` production config, first-deploy (`RoleSeeder` + `app:create-admin` + `app:preflight`), release update & rollback, `mysqldump` backup rotation, cron scheduler, and `audit_logs` / `laravel.log` monitoring.
2. **Documentation Alignment & Link Cleanup (`README.md`, `docs/ARCHITECTURE.md`, `docs/DESIGN.md`, `docs/USER_MANUAL.md`, `docs/QA_REVIEW_GUIDE.md`):**
   - Restored empty Tech Stack table in `README.md`, aligned Node version for Vite 8, updated active test count (`127 tests, 921 assertions`), clarified `DatabaseSeeder` production behavior, and removed obsolete `kuis`/`TP` references across docs.
   - Aligned `docs/ARCHITECTURE.md` ERD to actual migration schemas (`guru`, `siswa`, `nilai_formatif` `tugas|ulangan_harian`, `pengaturan_akademik`, `event_ujian`, `audit_logs`), documented `DashboardRedirectController`, and stripped all workstation-specific `file:///d:/...` links across all markdown docs.
   - Aligned `docs/USER_MANUAL.md` button labels (`Masuk ke Sistem`, `Isi Sisa sebagai Hadir`, `Simpan Presensi`, `Input Formatif`, `Simpan Nilai`).
   - Added 12-step End-to-End UAT script (`UAT-01`–`UAT-12`) and Sign-Off log table to `docs/QA_REVIEW_GUIDE.md`.

## Verification Scope
- Executed all locally-runnable production commands against an isolated SQLite DB under `APP_ENV=production` (`V6/deploy-check.txt`): 23 PHP extensions verified, `migrate --force`, `RoleSeeder`, `app:preflight` (7/7 PASS), and full `config/route/view/event:cache` cycle.
- Verified `scripts/check-discipline.sh` (`stale_version_claims_docs=0`), `composer lint`, `composer analyse`, `php artisan test`, and R5 non-vacuity (`nonvac-diff.txt`, `nonvac-red.txt`, `nonvac-green.txt`).
