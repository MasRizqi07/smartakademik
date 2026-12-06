# V3 Learning Notes

Enforcing domain invariants across both query scopes and mutation guards while preserving strict constant-query budgets were the core V3 lessons.
Filtering `AbsensiGuru::loadJadwals()` by today's weekday alone still left direct `set('selectedJadwalId', ...)` mutations open unless `jadwalOrFail()` also rejected off-day schedules with `422`.
In `NilaiGuru`, naively changing the schedule lookup to `where('guru_id', $guru->id)->first()` without checking whether another teacher owns that `(kelas, mapel)` pair would have turned `RBACTest`'s `403` into `404`; falling back only after the owner lookup kept multi-teacher classes working and preserved `403`.
Adding semester-window queries in `RekapAbsensi` and `RekapNilai` initially pushed them over `WakaTest`'s 6- and 7-query limits until combining the paginated rows query and summary aggregates with `toBase()->unionAll(...)`.
Fixing `'uh'` to `'ulangan_harian'` in `RekapNilai` finally surfaced recorded Ulangan Harian averages that had previously fallen back to `-`.
Updating existing test expectations (`SiswaDashboard` `viewData` vs `assertSet` and Monday `Carbon::setTestNow` in `SecurityHardeningTest`) showed why deterministic time control is essential for weekday-scoped tests.
