# No03 — Inactive User Batch

- **Source section:** `BATCH.Xóa user chưa kích hoạt`
- **Owner:** A
- **UI status:** No UI; CLI process only.

## Page boundary

Delete inactive users past the retention period and clean up their avatar files.

## Runtime boundary

The script runs only under PHP CLI, uses the shared database configuration and writes a dedicated batch log. It must not depend on a browser session.

## Acceptance

- The DELETE statement repeats the inactive-user condition so a newly activated user is not removed.
- Database rollback and logging behavior are defined.
- File cleanup cannot escape the configured avatar directory.
