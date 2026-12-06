# Phase V4 Visual & Responsive Audit (12 Screens x 2 Viewports)

- **Viewports audited:** `1280x900` (desktop) and `375x812` (mobile) via headless Chrome CDP against a seeded SQLite instance (`DemoSeeder` + active `PengaturanAkademik` `2026/2027` `Ganjil` + sample `Absensi` & `NilaiFormatif`).
- **Metrics source:** `docs/remediation/evidence/v1/V4/audit-metrics.json`
- **Global health:** `consoleErrors = 0`, `failedResponses = 0`, `brokenImages = 0`, `overflowX = false` on all 24 captures (`scrollWidth <= innerWidth`).

## Screened Routes
1. `/login` (`01-login-desktop.png`, `01-login-mobile.png`)
2. `/admin/dashboard` (`02-admin-dashboard-desktop.png`, `02-admin-dashboard-mobile.png`)
3. `/admin/siswa` (`03-admin-siswa-desktop.png`, `03-admin-siswa-mobile.png`)
4. `/admin/pengaturan` (`04-admin-pengaturan-desktop.png`, `04-admin-pengaturan-mobile.png`)
5. `/waka/dashboard` (`05-waka-dashboard-desktop.png`, `05-waka-dashboard-mobile.png`)
6. `/waka/jadwal` (`06-waka-jadwal-desktop.png`, `06-waka-jadwal-mobile.png`)
7. `/waka/rekap-absensi` (`07-waka-rekap-absensi-desktop.png`, `07-waka-rekap-absensi-mobile.png`)
8. `/waka/rekap-nilai` (`08-waka-rekap-nilai-desktop.png`, `08-waka-rekap-nilai-mobile.png`)
9. `/guru/dashboard` (`09-guru-dashboard-desktop.png`, `09-guru-dashboard-mobile.png`)
10. `/guru/absensi` (`10-guru-absensi-desktop.png`, `10-guru-absensi-mobile.png`)
11. `/guru/nilai` (`11-guru-nilai-desktop.png`, `11-guru-nilai-mobile.png`)
12. `/siswa/dashboard` (`12-siswa-dashboard-desktop.png`, `12-siswa-dashboard-mobile.png`)

## Visual Inspection Findings & Fixes

| # | Screen | Finding (Observed in Initial Capture) | Fix Applied | Verification (`before-after/`) |
|---|---|---|---|---|
| 1 | `/admin/siswa` (`375x812`) | Middle action button `Buat Akun Massal` hid its label via `hidden lg:inline`, leaving an icon-only button while `Import Excel` and `Tambah Siswa` wrapped onto 2 lines. | Removed `hidden lg:inline` and updated container/button layout to `w-full sm:w-auto whitespace-nowrap min-h-[44px]`. | `before-03-admin-siswa-mobile.png` -> `after-03-admin-siswa-mobile.png` |
| 2 | `/waka/jadwal` (`375x812`) | Weekday filter pills (`Semua Hari`..`Sabtu`) had height below 40px (`smallButtons: 7`). | Added `min-h-[44px] inline-flex items-center px-3.5 py-2` to day filter buttons. | `before-06-waka-jadwal-mobile.png` -> `after-06-waka-jadwal-mobile.png` (`smallButtons: 0`) |
| 3 | `/guru/absensi` & `/waka/dashboard` | Header copy mixed `Santri` (`(0 SANTRI)`, `bulanan santri`) and English (`automated conflict detector`) in operational modules. | Normalized operational labels to `Siswa` and `deteksi bentrok jadwal otomatis`. | `before-10-guru-absensi-desktop.png` -> `after-10-guru-absensi-desktop.png` |
| 4 | All icon-only table row actions & filter labels | Edit/Delete icon buttons (`p-1.5` / `p-2`), modal close buttons, and form `<label>` tags lacked 44px touch targets / `for`-`id` associations / `aria-label` / `wire:loading.attr="disabled"`. | Added `min-w-[44px] min-h-[44px]`, explicit `for`/`id`, `role="status"`, `aria-label`, and `wire:loading.attr="disabled"` across manager views. | Re-verified `mobile smallButtons: 0` across audited manager/dashboard screens |

## Residual Notes (Honest Observations)
- Desktop sidebar (`desktop` viewport) contains 4 small env-gated `switchRole` role-preview pills (`APP_ENV=local` only; hidden in `production`) plus header portal icon; mobile (`375x812`) reports `smallButtons: 0` on 11 of 12 screens (`04-admin-pengaturan` desktop/mobile retains its existing `Ganjil/Genap` segmented toggle pills).
- Wide data tables on mobile (`375px`) use horizontal scrolling inside `overflow-x-auto` card wrappers while preserving `scrollWidth = 375` page-level containment (`overflowX: false`).
