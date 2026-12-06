# V2 Learning Notes

Method-level RBAC in Livewire, database query budgets, and rate-limiter test isolation were the main lessons in V2.
Route middleware only protects initial GET visits, whereas Livewire components receive direct POST component calls that bypass route middleware unless each mutating method checks roles and locks record IDs with `#[Locked]`.
When adding `ensureWakaOrAdmin()` (`hasAnyRole()`) to `RekapAbsensi::mount()`, Spatie ran an extra `roles` query inside the `WakaTest` query budget, bumping constant queries from 6 to 7 and failing `WakaTest`.
Eliminating the redundant `with('kelas')` query by hydrating each `Siswa` relation from the already-loaded `$kelases` collection via `setRelation()` restored constant 6-query execution without triggering lazy-loading prevention.
Running sequential imports in one test also exposed a test-isolation detail: the 11th import hit our 10/min `RateLimiter` (`429`), teaching us to test rate limits in dedicated windows with explicit `RateLimiter::clear()`.
Finally, scanning every Livewire file caught three admin/waka managers (`KelasManager`, `MapelManager`, `EventUjianManager`) that had guards but still missed `audit()` calls before final verification.
