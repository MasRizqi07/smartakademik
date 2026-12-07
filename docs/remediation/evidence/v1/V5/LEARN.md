# Phase V5 Learnings

1. **Paginate(10) query count on 0 rows vs >0 rows:** Laravel skips the `SELECT ... LIMIT 10` query when `SELECT COUNT(*)` returns `0`, so constant-query scaling tests for paginated components must seed at least 1 baseline row before comparing small vs large query counts.
2. **LazyLoadingViolationException namespace & trigger:** In Laravel 13, `Illuminate\Database\LazyLoadingViolationException` (not `Eloquent\...`) only triggers when hydrating a multi-row collection (`count > 1`), preventing false positives on single-model lookups while blocking N+1 loops.
3. **Eliminating closures for `route:cache`:** Even a single role-redirect closure in `routes/web.php` prevents `php artisan route:cache` in production; moving it to a small invokable controller solves deployment caching cleanly without extra indirection.
