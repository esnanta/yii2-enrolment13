# Batch 08 — Reconcile starter-kit schema/history

Status: owner approved scope; initial audit tooling and project page width migration implemented; local audit and remaining implementation pending. Issue #2.

## Gate A — Read-only audit

- [x] Add project/audit-starter-kit and migration-batch-08-check.sql (metadata and aggregate results only, no record content).
- [ ] Owner verify Batch 07 lint, tests, conversion and login compatibility; report the audit output.
- [ ] Compare identity columns/types/defaults/indexes/FK and page metadata to a separately provisioned clean starter-kit schema.
- [ ] Verify actual history tables and migration effects; no baseline yet.

The Batch 07 wrapper requires exactly three legacy files. Do not add Batch 08 legacy migrations until the owner verifies Batch 07, so the existing wrapper remains usable. Audit requires dev/test and a distinct TEST_DB target; no DDL or history creation. The SQL expects the post-Batch-07, pre-Batch-08 schema; failure is a stop signal, not permission to retry mutations.

## Gate B — Page

- [x] Implement project migration m261213_124000_expand_page_body for the approved LONGTEXT exception on a reconciled or fresh page table.
- [ ] Verify actual source metadata, date types, attachments and null/title handling before converting.
- [ ] Implement legacy page conversion preserving seven fixture IDs and contents; stable unique slugs, ambiguous status draft, no truncation. Preserve legacy-only metadata in verified protected backup; do not discard referenced attachments.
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
