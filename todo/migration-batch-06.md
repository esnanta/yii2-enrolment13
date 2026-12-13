# Batch 06 — Convert prefix tx_ to t_

Status: owner verified fixture conversion successfully; repeat invocation and deployment safety gates remain outstanding.

## Implementation

Migration m261213_120000_convert_legacy_prefix renames 24 retained/adapted tables in one MySQL RENAME TABLE statement. The other 14 tables retain tx_ names pending their respective batches. It checks inventory, collisions, row counts, column/index metadata, auto-increment and FK relationship semantics before/after. It does not disable FK checks, transform data, backfill UUIDs, repair RBAC or mark starter-kit history. Automatic down is unsupported; restore a verified backup if necessary.

## Owner verification

Commit 58d09c0d: Git check, PHP lint and command discovery passed. Prefix tests 6/13 assertions, stream tests 3/37, import tests 12/18 and clear tests 5/5; total 26 tests and 73 assertions.

Owner ran project/convert-prefix on localhost:3306/yii2_enrolment_test, confirmed yes, and reported native Yii 2.0.55 successful migration. The command created t_system_project_legacy_migration, renamed 24 tables and verified 38 legacy tables, 39 FKs and 21,689 legacy rows preserved. The migration history is separate from the legacy row count. These are owner-reported results, not independent database inspection or row-content checksums.

## Remaining gates

- [x] Implement and verify prefix conversion on the isolated fixture.
- [ ] Repeat invocation/no pending migration verified locally (only while Batch 06 is the sole legacy migration).
- [ ] Independently verify deployment isolation, backup, actual schema and recovery before production.
- [ ] Reconcile deferred profile (07), history (08), RBAC (12), authentication state and removal candidates (13).

Preserve the converted fixture. Do not run app/setup, clear-db, fresh or unrelated streams. No automatic rollback or manual history marking. Stop and inspect on any unexpected state.
