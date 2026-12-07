# V1 Teach-Back: Quality Gates and Static Baselines

A quality gate is an automated check in CI (Continuous Integration, the server script that runs on every push) that blocks broken formatting, type bugs, weak passwords, or N+1 queries before code reaches production.
Adding `phpstan-baseline.neon` at Larastan level 5 records the 50 pre-existing type issues in legacy files as a frozen snapshot so new code must be strictly type-clean without forcing a risky rewrite of untouched code.
Enabling `Model::preventLazyLoading(! $this->app->isProduction())` in `AppServiceProvider` causes Eloquent to throw a `LazyLoadingViolationException` in development/testing whenever a list of models fetches a missing relation one row at a time, as proved by `QualityGatesTest`.
Together with `Password::defaults()` and `composer audit` checking runtime packages, regressions fail fast in seconds instead of silently reaching the school server.
