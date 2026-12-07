# Phase V7 Learnings

1. **Report devDependency audits distinctly from runtime dependencies:** `npm audit` flags build-time tooling in `devDependencies` with exit code 1 even when zero JavaScript packages run in production PHP responses (`composer audit` clean at 0 advisories). Recording both raw outputs honestly prevents hiding advisories or breaking builds blindly.
2. **Evidence manifests simplify final audit review:** Generating sorted `MANIFEST.txt` and per-commit `git show --stat` snapshots in `final/stats/` gives reviewers fast cryptographic traceability between git commits and verification logs.
