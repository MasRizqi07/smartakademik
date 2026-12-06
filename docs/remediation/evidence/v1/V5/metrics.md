# Phase V5 Performance & Reliability Metrics

## Build & Asset Bundle (`V5/build.txt`)
- `vite v8.2.1` build duration: `584ms`
- `public/build/assets/app-BLqjg53G.css`: `71.25 kB` (`12.31 kB` gzip)
- `public/build/assets/app-DywH33HS.js`: `1.06 kB` (`0.35 kB` gzip)
- `public/build/manifest.json`: `0.33 kB` (`0.16 kB` gzip)

## Test Suite (`V5/tests.txt`)
- PHPUnit `12.5.47` (`RefreshDatabase` on SQLite `:memory:`): `127 tests, 921 assertions` passed (`EXIT_CODE:0`)
- Total suite duration: `15,753 ms` (~`15.8 s`)

## Query Budgets & Pagination (`tests/Feature/PerformanceAndReliabilityTest.php`)
- `admin.dashboard`, `waka.dashboard`, `guru.dashboard`, `siswa.dashboard`: verified `<= 25` (Admin) / `<= 20` (Waka, Guru, Siswa) SQL queries per request.
- Constant query scaling verified across small vs 25-row expanded datasets on `SiswaManager`, `LaporanAkademik`, and `EventUjianManager` (eliminated unused `Kelas::all()`, `Mapel::all()`, and deferred `Guru` list load to modal open).
- Pagination (`10` or `15` items/page) verified across `SiswaManager`, `GuruManager`, `KelasManager`, `MapelManager`, `UserRoleManager`, `JadwalManager`, `EventUjianManager`, `RekapAbsensi`, and `RekapNilai`.
- `Model::preventsLazyLoading()` guard verified active in non-production environments.

## Production Cache Smoke (`V5/cache.txt`)
- `php artisan config:cache`: passed
- `php artisan route:cache`: passed (verified after replacing closure route `/dashboard` with `DashboardRedirectController`)
- `php artisan view:cache`: passed
- `php artisan event:cache`: passed
- `php artisan optimize:clear`: restored clean uncached working tree
