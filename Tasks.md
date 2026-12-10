# Tasks

## 2026-12-07
- [x] T-001: Check git remote/identity for `C:\wamp64\www\steveautoparts` (origin pointed to `steveautoparts.git`; local commits not pushed).
- [x] T-002: Verify both GitHub URLs point to the same repo (`steveautoparts.git` redirects to `steveauto-parts.git`).
- [x] T-003: Connect local repo to `https://github.com/jasaramocius-sketch/steveauto-parts.git` (remote updated; no push).
- [x] T-004: Verify connection with `git ls-remote --heads origin` (remote `main` = `2f68be0`).
- [x] T-005: Update `.gitignore` to exclude `-.git.zip` and `steavauto_new_full_backup.sql`.
- [x] T-006: Set upstream tracking: `git branch --set-upstream-to=origin/main main` (done; `git branch -vv` shows `* main d86008c [origin/main]`).
- [x] T-007: Resolve unrelated histories by merging remote `main` into local `main` with `--allow-unrelated-histories` (merge commit `d86008c Merge remote main history`).
- [x] T-008: Commit project code (`cd4fcd0 Refactor code structure for improved readability and maintainability`).
- [x] T-009: Push `main` to GitHub (`git ls-remote` confirms remote `main` = `d86008cd04589221fcde5e088f51a7674381d959`).
- [ ] T-010: Fix VS Code Source Control label showing `steveautoparts` (folder name)  -  rename folder to `steveauto-parts` or use a workspace folder alias.

## 2026-12-08
- [x] T-011: Import `steavauto_new_full_backup.sql` into MySQL DB `steveautoparts` (completed 2026-12-09; streamed PHP import with DB-name rewrite, exit=0, 15,229,309,185 bytes / 103 tables).

## 2026-12-09
- [x] T-012: Retry DB import correctly (previous attempt wrote partial data to wrong DB `steavauto_new` because dump contains `USE \`steavauto_new\`;`; `steveautoparts` is still empty).
  - [x] T-012.1: Tune MySQL for import (`max_allowed_packet` set to 1GB global for import; `innodb_redo_log_capacity`/`innodb_buffer_pool_size` not permanently changed).
  - [x] T-012.2: Imported into clean `steveautoparts` target (dump `CREATE DATABASE`/`USE` rewritten to `steveautoparts`).
  - [x] T-012.3: Ran import with stream rewrite (`CREATE DATABASE`/`USE` -> `steveautoparts`) via PHP script.
  - [x] T-012.4: Verified import (103 tables; key counts: products 761,107; products_copy 1,428,968; product_vehicle_large 8,094,211; product_vehicle_old_20261001 43,981,900; categories 21,300; on-disk DB 24.01 GB; `information_schema` reports 8.43 GB).
- [ ] T-013: Update `.env` `DB_DATABASE` from `steavauto_new_copy` to `steveautoparts`, then run `php artisan config:clear`.
- [ ] T-014: Confirm app connects to imported `steveautoparts` DB.
- [x] T-015: Update homepage "Featured Categories" + "Top Brands" headings to Best Sellers-style header (eyebrow + uppercase title + subtitle + right-side link) in `resources/views/frontend/index.blade.php`.
- [x] T-016: Footer - hide About description wrapper when `about_us_description` is empty/null/empty-HTML (`resources/views/frontend/inc/footer.blade.php`; content check added).
- [x] T-017: Header logo size tweak (`h-80px` -> `h-60px`) in `resources/views/frontend/inc/nav.blade.php`.
- [x] T-018: Mobile top-menu sidebar UI tweak - close-button positioning + user-info top spacing (`resources/views/frontend/inc/nav.blade.php`, `public/assets/css/custom-style.css`).
- [x] T-019: Footer contact email UI tweak - icon + inline flex layout (`resources/views/frontend/inc/footer.blade.php`).
- [x] T-020: Homepage mobile vehicle-finder spacing tweak (`.vehicle-finder` padding on small screens) in `resources/views/frontend/index.blade.php`.
- [x] T-021: Featured Categories carousel image alignment tweak (fixed-size flex container for image) in `resources/views/frontend/index.blade.php`.
- [x] T-022: Home categories section - add divider `<hr>` between category blocks except last (`resources/views/frontend/partials/home_categories_section.blade.php`).
- [x] T-029: Footer contact email icon spacing refinement (`pr-1`) in `resources/views/frontend/inc/footer.blade.php`.
- [x] T-030: Mobile header left menu button spacing tweak (`pr-2`, commented flex rule) in `resources/views/frontend/inc/nav.blade.php`.
- [x] T-031: Top Brands grid item spacing tweak (`mb-2` -> `mb-4`) in `resources/views/frontend/index.blade.php`.

### Uncommitted git changes (2026-12-09)
- [ ] T-023: Review and commit pending working-tree changes (current):
  - `Tasks.md` (task tracking updates)
  - `resources/views/frontend/inc/footer.blade.php` (hide empty about-description block + contact email icon/layout tweak)
  - `resources/views/frontend/inc/nav.blade.php` (mobile left menu button spacing tweak)
  - `resources/views/frontend/index.blade.php` (Featured Categories/Top Brands Best Sellers-style headings + mobile vehicle-finder padding + featured-category image alignment + Top Brands spacing)
  - `resources/views/frontend/partials/home_categories_section.blade.php` (divider between category blocks)
- [ ] T-032: Handle untracked `live-steavauto_new_full_backup07122026.sql` (15,229,309,185 bytes) - add to `.gitignore` or move out of repo; do not commit.

### Git history / repo state (2026-12-09)
- [x] T-024: Verify remote URL is canonical `https://github.com/jasaramocius-sketch/steveauto-parts.git` for fetch + push.
- [x] T-025: Confirm `origin/main` and local `main` match at `d86008c` (push verified via `git ls-remote`).
- [x] T-026: Confirm large files stay ignored (`-.git.zip`, `steavauto_new_full_backup.sql`) and are not in git status.
- [ ] T-027: Optional cleanup: local branches `07-12` and `07/12` still point to old `eb71cc1` (remote `07/12` = `2f68be0`); delete/rename after confirming they are not needed.
- [ ] T-028: After T-023 commit, push the UI tweaks to `origin/main` (only on user confirmation).
