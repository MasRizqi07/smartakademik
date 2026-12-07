# Phase V4 Self-Review — UI/UX, Indonesian Locale, Error Pages & Accessibility

## Changes Made
1. **Indonesian Locale & Carbon:** Set `APP_LOCALE=id`, `APP_FALLBACK_LOCALE=id`, `APP_FAKER_LOCALE=id_ID` in `.env.example`, `.env`, and `config/app.php`; configured `Carbon::setLocale('id')` in `app/Providers/AppServiceProvider.php`; created `lang/id/{auth,pagination,passwords,validation}.php`.
2. **Custom Branded Error Pages:** Added `resources/views/errors/{layout,403,404,419,429,500,503}.blade.php` using design-system tokens, semantic Heroicons, and Indonesian recovery copy (`Kembali ke Beranda`).
3. **Fake/Hardcoded/Developer Copy Removed:**
   - Replaced admin dashboard fake activity entries with real `\App\Models\AuditLog::latest('created_at')->take(5)->get()`.
   - Replaced hardcoded `2026/2027`, `EMIS Terhubung & Aktif`, `Teacher Dashboard`, `Academic Portal`, `touch target 44px`, `TP 1-5`, `Asesmen Sumatif`, `Maksimal 10MB` (aligned to 2MB), and `ProfilGuru` placeholder fallbacks with dynamic `PengaturanAkademik::current()` / honest empty states (`-`).
   - Loaded `kelas.waliKelas` eagerly in `SiswaDashboard` so `preventLazyLoading` stays satisfied.
4. **Icons, Offline Banner & Accessibility:**
   - Replaced all 30+ misplaced hamburger SVGs (`M3.75 6.75h16.5...`) across dashboards, manager tables, and public Livewire views (`kontak-support`, `kalender-akademik`, `prestasi-galeri`) with semantic Heroicons; kept hamburger SVG exclusively on the two real mobile drawer toggles.
   - Added global `wire:offline` warning banner in `layouts/app.blade.php`, `wire:loading.attr="disabled"` on submit/export actions, `role="status"` / `aria-live="polite"` on flash alerts, explicit `<label for>` / `id` pairings, and `44px` minimum touch targets on manager action buttons and weekday pills.
5. **12-Screen Chrome Audit & Tests:** Added `tests/Feature/LocaleAndErrorViewsTest.php` and audited 12 key screens across `1280x900` and `375x812`, resolving mobile action wrapping and terminology issues (`V4/audit.md`).

## Verification Scope
- Checked in CI/local suite: `npm run build`, `scripts/check-discipline.sh`, `composer lint`, `composer analyse`, `php artisan test`, and R5 non-vacuity (`nonvac-diff.txt` / `nonvac-red.txt` / `nonvac-green.txt`).
- Risk check: `APP_LOCALE=id` in `.env.example` causes Laravel auth/validation assertions across the entire test suite to evaluate Indonesian strings; full PHPUnit suite confirms all existing tests pass without any relaxation.
