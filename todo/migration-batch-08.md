# Batch 08 — Reconcile starter-kit schema/history

Status: owner approved scope; owner verified initial audit; page conversion implemented; runtime verification pending. Issue #2.

## Gate A — Read-only audit

- [x] Add project/audit-starter-kit and migration-batch-08-check.sql (metadata and aggregate results only, no record content).
- [x] Owner audit reports completed Batch 07 history, 1,114 users/profiles, 756 inactive, 358 active, zero missing/orphan profiles, username max 37, CASCADE/CASCADE profile FK. Commit 0faaa5ba lint and audit passed.
- [ ] Batch 07 targeted tests and controlled login remain unreported.
- [ ] Compare identity columns/types/defaults/indexes/FK and page metadata to a separately provisioned clean starter-kit schema.
- [ ] Verify actual history tables and migration effects; no baseline yet.

The owner confirmed Batch 07 history and resulting schema. The next legacy migration is now added; old fixture wrappers intentionally refuse the expanded inventory. Audit requires dev/test and a distinct TEST_DB target; no DDL or history creation. The SQL expects the post-Batch-07, pre-Batch-08 schema; failure is a stop signal, not permission to retry mutations.

## Gate B — Page

- [x] Implement project migration m261213_124000_expand_page_body for the approved LONGTEXT exception on a reconciled or fresh page table.
- [x] Audit: seven pages, no NULL titles, two NULL contents, two over TEXT limit, max 133473 bytes, zero populated file_name; integer timestamps; page types 1/2 counts 3/4. No declared page FK.
- [x] Implement in-place page migration and guarded project/reconcile-page; deterministic legacy-page-ID slugs, all draft, NULL body becomes empty string, refuse missing/blank title or attachment. Preserve original values in protected backup. UTF-8 target text fields; compare decoded content before and after dropping legacy-only columns. Targeted mapping tests added; execution pending.
- [ ] Verify fresh and legacy page schemas, row IDs and content equivalence. Do not run project-migrate yet on the converted fixture.

## Gates C–G — Remaining implementation

- [ ] Verify effects of all 16 historical DB migrations; run missing effects in dependency order, skipping unsafe fixed-ID seed via explicit verified replacement.
- [ ] Reconcile required seed effects without overwriting existing data or creating default-password users; omit demo ads. Inspect widget/runtime dependencies and about-page mapping.
- [ ] Implement per-version verified history recording and guarded fixture orchestration. Never blanket mark or roll back baselined legacy tables.
- [ ] Audit the three starter-kit RBAC migrations; never run removeAll or numeric-ID assignments on legacy users. Defer legacy roles/assignments and six orphan references to Batch 12.
- [ ] Add targeted tests and verify repeat execution, rejection, data preservation and no privilege changes.
- [ ] Record owner runtime verification before Batch 09.

Historical starter-kit migrations and AppController remain unchanged. No production execution, app/setup, fresh, clear-db, or reimport. The original seed still runs on a fresh starter-kit installation; this batch does not alter that inherited behavior.

## Local audit

After syncing dev-template, lint the two PHP files, discover project/audit-starter-kit, then run it only after Batch 07 on the preserved fixture. Do not run a migration or history/new action yet. Restore ordinary test configuration before tests that write data.

## Page execution

After backup and local lint/tests, run `php console/yii project/reconcile-page` on the same isolated fixture. MySQL DDL is not transactional. Stop on failure; restore backup rather than manually marking history. The original audit SQL is pre-conversion only. Do not run base migrations, seed or project-migrate until the next reconciliation stage. A repeat command refuses completed history without writing.
