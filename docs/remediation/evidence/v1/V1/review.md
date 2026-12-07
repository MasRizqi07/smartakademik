# V1 Self Code Review

| File | Security | Performance | Correctness | Maintainability | Verdict |
|---|---|---|---|---|---|
| `.github/workflows/ci.yml` | Runs `composer audit` & blocks on `high`/`critical` advisories in `--no-dev` runtime packages; sets up PHP 8.3 & Node 22 | Uses `npm ci` cache and `--prefer-dist` | Matches local commands (`pint --test`, `phpstan`, `php artisan test`, `npm run build`, `check-discipline.sh`) | Single clean job | Needed |
| `phpstan.neon` | N/A | Bounded to `app`, `routes` at level 5 | Enforces level 5 static checks on all new/edited code | Baseline isolates pre-existing findings without mass edits | Needed |
| `phpstan-baseline.neon` | N/A | N/A | Captures 50 pre-existing Larastan findings (`errors: 0` on current codebase) | Auto-generated; shrink over time | Needed |
| `composer.json` / `composer.lock` | Adds `larastan/larastan` (`^3.16`); updates existing runtime dependencies within declared bounds to resolve all 45 advisories (0 advisories remaining) | `optimize-autoloader` preserved | Adds `lint` and `analyse` scripts | Standard Composer workflow | Needed |
| `phpunit.xml` | N/A | N/A | Sets `APP_TIMEZONE=Asia/Jakarta` for deterministic test clock | Single env line | Needed |
| `app/Providers/AppServiceProvider.php` | Enforces `Password::defaults()` (`min:8`, letters+numbers) and HTTPS in production (`URL::forceScheme`) | `Model::preventLazyLoading(! $this->app->isProduction())` catches N+1 loops early | Existing policies preserved | Minimal `boot()` additions | Needed |
| `app/Livewire/Forms/LoginForm.php` | Auth throttling unchanged | Eager loads `user` (`Guru::with('user')`, `Siswa::with('user')`) | Avoids lazy-load query on NIP/NISN login | 2-line change | Needed |
| `tests/Feature/QualityGatesTest.php` | Tests password policy and lazy-loading enforcement | Verifies `Guru::with('user')` avoids violation | Asserts `LazyLoadingViolationException` on un-eager-loaded collection | Focused 3-test file | Needed |
| `tests/Feature/Auth/{PasswordReset,PasswordUpdate,Registration}Test.php` | Sample test inputs changed from `'password'`/`'new-password'` to `'Password123'`/`'NewPassword123'` to satisfy `Password::defaults()`; added negative weak-password test | N/A | Existing assertions preserved unchanged | Minimal test-data update | Needed |
| Pint-formatted PHP files (41 files) | Style/import normalization only; zero runtime logic changes | N/A | Verified by full test suite | Satisfies `pint --test` gate in CI | Needed |

## Lazy-Loading Audit Summary
- Enabling `Model::preventLazyLoading(! $this->app->isProduction())` exposed 0 test failures in the existing 96 tests (existing collection queries in managers/dashboards/rekap already used `with(...)` or `setRelation(...)`).
- Proactively eager-loaded `user` in `LoginForm::authenticate()` (`Guru::with('user')`, `Siswa::with('user')`).
- Added explicit `QualityGatesTest` proving `LazyLoadingViolationException` triggers on collection lazy loads outside production and passes when eager loaded.

## CI Fix Attempt 1
- First CI run (`47644210212` on `0540e68`) failed at `Run test suite` because `public/build/` is gitignored and `npm ci && npm run build` ran after `php artisan test`, causing `ViteManifestNotFoundException` on view tests.
- Moved `Install JS dependencies and build assets` before `Run test suite` and added `gd` extension in `.github/workflows/ci.yml`.

