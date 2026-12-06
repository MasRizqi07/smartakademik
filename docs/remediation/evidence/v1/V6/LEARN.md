# Phase V6 Learnings

1. **Derive deployment requirements strictly from lockfiles & code:** Cross-checking `composer.lock`, `package.json`, and `app/Console/Commands/*` prevented listing missing PHP extensions or stale Node `18.x` prerequisites (Vite 8 requires Node `>=20.19` / `>=22.12`).
2. **Audit docs against actual migrations & rendered UI:** Existing docs contained stale ERD fields (`tujuan_pembelajaran`, `kuis`, `guru.jenis_kelamin`), empty markdown tables (`README.md`), and local `file:///d:/...` links that break for any other developer or auditor.
3. **PowerShell SQLite file creation gotcha:** Creating an empty SQLite DB on Windows with PowerShell `"" | Out-File` writes a 2-byte CRLF header that `PDO_SQLITE` rejects as `"file is not a database"`; using `[System.IO.File]::WriteAllBytes($path, [byte[]]@())` creates a valid 0-byte database file cleanly.
