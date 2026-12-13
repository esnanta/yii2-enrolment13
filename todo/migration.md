# Enrolment database migration checklist

**Branch:** dev-template. **Status:** Batch 01 preliminary static audit recorded; review and live verification pending.

## Decisions

- Upgrade the existing database in place. Prefer ALTER for unchanged table names, RENAME + ALTER for renamed tables; preserve IDs, compatible password hashes and retained data. No legacy data transfer to a new production database.
- Preserve `user`, `profile` (rename to `user_profile`), `applicant`, `applicant_family`, `applicant_grade`, `applicant_document`, `religion`, `occupation`, `income`, `semester`, `course`. Keep `document` and `educational_stage` pending dependency evaluation. Evaluate all other tables before deletion. Blog, theme, product, pricing and album data need not be retained, subject to dependency checks.
- Preserve default AppController and historical migrations. Separate six migration streams; optional project seeds have their own history and never run automatically. Use project/setup for fresh project setup after app/setup, project/update for existing installations. See [console architecture](../docs/console_project.md).
- Backup, test on a disposable copy, maintain existing prefix, validate dependencies and stop on failures. No destructive fresh command on existing databases. Baseline only verified migration effects; resolve fixed seed IDs and RBAC assignment conflicts without granting privileges by ID.
- Use native Yii2 optimistic locking (verlock) for project domain tables; no Mootensai. Audit/soft-delete columns only where justified.

## Preparation (before Batch 01)

- [x] Agree migration architecture and data retention scope.
- [x] Update agent, console and installation documentation.
- [ ] Review documentation commit locally.

## Batch 01 — Audit and classify legacy tables
- [x] Inspect legacy SQL, foreign keys and targeted source usage.
- [x] Provisionally classify every dump table in [Batch 01 audit](migration-batch-01.md).
- [ ] Complete source dependency checks for unresolved modules and verify actual database schema.
- [ ] Review recommendations for document, educational_stage, almamater, residence, transportation, event and other dependencies; obtain owner decisions before removal.

## Batch 02 — Map legacy and target schema
- [ ] Compare columns, types, defaults, indexes, keys, status values and data constraints.
- [ ] Define target schema, user/profile mapping and verified baseline plan.
- [ ] Review mapping with owner.

## Batch 03 — Refine documentation and project rules
- [ ] Record audit decisions and approved target schema.
- [ ] Resolve conflicting inherited project-specific guidance.

## Batch 04 — Configure console migration streams
- [ ] Add project controllers and separate paths/history configuration.
- [ ] Verify bootstrap and migration discovery without modifying default controllers.

## Batch 05 — Legacy user/profile migration
- [ ] Preserve IDs and compatible hashes; map status and required fields.
- [ ] Rename profile and align schema; verify applicant references.

## Batch 06 — Base schema and migration baseline
- [ ] Resolve existing schema collisions, fixed seed IDs and all baseline effects.
- [ ] Verify starter-kit history and authorization prerequisites.

## Batch 07 — Reference tables
- [ ] Define fresh schema and in-place alterations.
- [ ] Validate retained data and dependencies.

## Batch 08 — Applicant and detail tables
- [ ] Define fresh schema and in-place alterations; preserve records and relations.
- [ ] Verify verlock and required constraints.

## Batch 09 — Optional seed migrations
- [ ] Create independently executable reference seeds.
- [ ] Verify seed isolation and no unintended overwrite or duplication.

## Batch 10 — RBAC
- [ ] Map legacy roles and permissions using configured authManager.
- [ ] Verify least privilege and existing account access.

## Batch 11 — Legacy cleanup
- [ ] Review dependencies and owner-approved removal list.
- [ ] Back up and remove only approved obsolete tables.

## Batch 12 — Project orchestrators
- [ ] Implement project/setup and project/update.
- [ ] Verify preflight, sequencing, exit codes, failure recovery and seed exclusion.

## Batch 13 — Fresh installation verification
- [ ] Verify base and project setup on empty disposable database.
- [ ] Verify optional seeds separately.

## Batch 14 — Existing database upgrade verification
- [ ] Test on populated disposable copy; compare IDs, row counts, foreign keys and login/RBAC.
- [ ] Verify repeated update and interrupted migration recovery.

## Batch 15 — Closeout
- [ ] Review diffs, runtime results and full regression suite.
- [ ] Finalize installation/upgrade documentation and report remaining risks.
- [ ] Obtain owner approval for integration into dev.

Each batch requires owner-approved scope, focused changes, diff review and recorded local verification before advancing. Do not mark unexecuted tests as passed.
