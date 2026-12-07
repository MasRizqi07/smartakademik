# V0 Teach-Back: Measure Before Cutting

A baseline run records the exact truth of a codebase before changing a single line of code.
Instead of trusting assumptions from memory or old notes, every command output is saved directly to disk so we know what already passes and what actually breaks.
For example, we assumed `php artisan route:cache` would fail on the closure in `routes/web.php:23`, yet running it proved Laravel 13.24 already caches it cleanly while revealing two silent defects nobody had logged: `composer audit` reports 45 advisories on `composer.lock` and `ProfilGuru.php:22` falls back to `Guru::first()` when a teacher has no profile row.
Recording failures without fixing them first separates discovery from surgery, so every change in later phases is measured against a known starting line.
