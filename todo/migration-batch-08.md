# Batch 08 — Reconcile starter-kit schema/history

Status: owner approved scope; owner verified initial audit; page conversion owner verified; DB/seed reconciliation owner verified; fixture verification passed; carry-forward gates remain. Issue #2.

## Gate A — Read-only audit

- [x] Add project/audit-starter-kit and migration-batch-08-check.sql (metadata and aggregate results only, no record content).
- [x] Owner audit reports completed Batch 07 history, 1,114 users/profiles, 756 inactive, 358 active, zero missing/orphan profiles, username max 37, CASCADE/CASCADE profile FK. Commit 0faaa5ba lint and audit passed.
- [ ] Batch 07 targeted tests and controlled login remain unreported.
- [ ] Compare identity columns/types/defaults/indexes/FK and page metadata to a separately provisioned clean starter-kit schema.
- [x] Owner verified base migration execution and reconciliation at 8cd37024; independent fixture post-check passed at ba6ded15.

The owner confirmed Batch 07 history and resulting schema. The next legacy migration is now added; old fixture wrappers intentionally refuse the expanded inventory. Audit requires dev/test and a distinct TEST_DB target; no DDL or history creation. The SQL expects the post-Batch-07, pre-Batch-08 schema; failure is a stop signal, not permission to retry mutations.

## Gate B — Page

- [x] Implement project migration m261213_124000_expand_page_body for the approved LONGTEXT exception on a reconciled or fresh page table.
- [x] Audit: seven pages, no NULL titles, two NULL contents, two over TEXT limit, max 133473 bytes, zero populated file_name; integer timestamps; page types 1/2 counts 3/4. No declared page FK.
- [x] Implement in-place page migration and guarded project/reconcile-page; deterministic legacy-page-ID slugs, all draft, NULL body becomes empty string, refuse missing/blank title or attachment. Preserve original values in protected backup. UTF-8 target text fields; compare decoded content before and after dropping legacy-only columns. Owner verified 040150af: three lints, 4 tests/9 assertions, one migration, seven pages preserved and decoded content comparison passed.
- [x] Owner verified legacy page conversion and content comparison.
- [ ] Compare fresh schema separately. Do not run project-migrate yet on the converted fixture.

## Gates C–G — Remaining implementation

- [x] Owner reported all 16 historical DB migration versions reconciled; run missing effects in dependency order, skipping unsafe fixed-ID seed via explicit verified replacement.
- [x] Reconcile required seed effects without overwriting existing data or creating default-password users; omit demo ads. Inspect widget/runtime dependencies and about-page mapping.
- [x] Implement per-version verified history recording and guarded fixture orchestration. Never blanket mark or roll back baselined legacy tables.
- [x] Audit the three starter-kit RBAC migrations; never run removeAll or numeric-ID assignments on legacy users. Defer legacy roles/assignments and six orphan references to Batch 12.
- [ ] Add targeted tests and verify repeat execution, rejection, data preservation and no privilege changes.
- [x] Record owner runtime verification before Batch 09.

Historical starter-kit migrations and AppController remain unchanged. No production execution, app/setup, fresh, clear-db, or reimport. The original seed still runs on a fresh starter-kit installation; this batch does not alter that inherited behavior.

## Local audit

After syncing dev-template, lint the two PHP files, discover project/audit-starter-kit, then run it only after Batch 07 on the preserved fixture. Do not run a migration or history/new action yet. Restore ordinary test configuration before tests that write data.

## Page execution

After backup and local lint/tests, run `php console/yii project/reconcile-page` on the same isolated fixture. MySQL DDL is not transactional. Stop on failure; restore backup rather than manually marking history. The original audit SQL is pre-conversion only. Do not run base migrations, seed or project-migrate until the next reconciliation stage. A repeat command refuses completed history without writing.

## DB/seed reconciliation implementation

Guarded `project/reconcile-starter-kit` validates the post-page fixture and exact migration inventory, records only the verified user/page versions, invokes 13 historical DB migrations using Yii migration machinery, and replaces the unsafe seed with m261213_130000. Vendor log and RBAC DB targets are temporarily rebound to TEST_DB. The original timeline migration inserts three fictitious signups; remove only those verified newly created demo events. No legacy RBAC assignment changes. Required defaults: news category, empty frontend menu, welcome text, inactive carousel, five key-storage settings. Omit demo users, ads, carousel image and invented about page; identify real about page before publishing. Baseline seed only after replacement history is present. No rollback or automatic resume; restore backup on partial failure. Local fixture execution passed; fresh-schema comparison pending. Never run base down/redo on baselined data.

## Owner verification and RBAC prerequisites

Owner verified 8cd37024: four PHP lints, clean git check, two tests/seven assertions, 13 historical migrations executed, three verified baselines and one replacement seed migration; final reconciliation message succeeded. New RBAC tables are empty; do not run original role migration or mark RBAC history. Follow yii2-demographic project RBAC pattern in Batch 12: common\\rbac\\Migration, User::ROLE_* constants, module.action permissions, grouped action sets, DbManager transactions, collision checks, cache invalidation, rollback only owned permissions. Demographic grants are reference only; enrolment applicant ownership and least privilege need explicit mapping. Legacy six orphan child references remain for Batch 12.

`project/verify-starter-kit` checks post-reconciliation fixture metrics read-only, including exact expected history counts/versions, data aggregates, seed, selected indexes/FKs and empty target RBAC. Empty/large page body counts are lower bounds because source empty strings and UTF-8 conversion may change byte counts. No personal records printed. Run before Batch 09; repeat reconciliation is expected to refuse without writes. Fresh-schema comparison, controlled login and independent production isolation remain carry-forward gates.

## Closeout — owner verified ba6ded15

Final read-only verification passed all 40 reported metrics: 17 base history rows (16 versions), six legacy history rows (five versions), eight old history rows, 1,114 users and profiles, status 756 inactive/358 active/zero deleted, zero missing/orphan profiles, seven draft pages, two empty bodies and two large bodies, no duplicate slugs, LONGTEXT body, five expected settings, news/menu/welcome/carousel present, no carousel items/ads/timeline/user tokens, empty target RBAC and absent RBAC history, six legacy child orphans only, five required indexes, profile FK and four RBAC FKs. PHP lint and command discovery passed. Git check reported trailing whitespace at ProjectController.php:476; corrected in closeout. Batch 08 fixture scope complete. Repeat refusal, fresh schema comparison, controlled login, recovery and independent deployment isolation are unverified carry-forward gates; RBAC reconciliation remains Batch 12. No production approval.
