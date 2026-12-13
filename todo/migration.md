# Enrolment database migration checklist

See [roadmap](roadmap.md) and [console architecture](../docs/console_project.md). Planned work is not implemented until verified. Each batch requires approved scope, focused diff review and recorded local verification.

## Batch 01 — Audit legacy tables
- [x] Record revised 38-table inventory and FK dependencies in [Batch 01 audit](migration-batch-01.md).
- [x] Obtain owner retention decisions (see Batch 01 audit).
- [x] Record targeted source dependency findings.
- [x] Record targeted follow-up source and target configuration review.
- [ ] Verify remaining indirect references and runtime compatibility before destructive changes; imported schema checks deferred to Batch 03.

## Batch 02 — Update documentation and checklists
- [x] Record authoritative SQL, target prefix and approved roadmap.
- [x] Reconcile repository instructions, README, console architecture and roadmap with approved dependency policy and branch names.
- [x] Owner reported c9223b86 synchronized, git show --check clean, composer validate valid and Yii 2.0.55 console bootstrap successful.

## Batch 03 — Implement guarded fixture import and clearing
- [x] Add guarded action to ProjectController using MySQL CLI and the authoritative SQL; require explicit disposable empty target, interactive confirmation, dev/test only, distinct from production; no automatic drop or migrations.
- [x] Add console unit coverage for DSN guards and noninteractive rejection (execution pending).
- [x] Owner reported PHP lint, import command discovery, mysql availability and noninteractive refusal; six tests stopped before assertions due to missing tests/config/unit.php.
- [x] Correct console unit configuration and implement project/clear-db with shared target guards and focused unit coverage (runtime pending).
- [x] Owner reported clear-db verified an empty target (0 objects); import failed after confirmation, cause not yet verified.
- [x] Revise both confirmations to yes/no (default No) and add stage-specific import failure diagnostics with numeric MySQL error code/line only.
- [x] Owner verified 068c76fc: lint and git checks clean; console bootstrap fixed; import tests 7/10 assertions and clear tests 5/5 assertions passed; clear removed 38 objects and verified empty; yes/no confirmed.
- [x] Owner reported MySQL 1452 at fixture line 23415; static review identified tx_auth_item_child parent/child foreign keys.
- [x] Implement session-scoped foreign key checks suspension/restoration and explicit orphan audit for all 39 declared foreign keys; preserve source SQL and records (runtime pending).
- [ ] Verify cancellation, unsafe target refusal, empty-schema repeat and no changes outside target; rerun revised unit tests.
- [ ] Check bootstrap, rejection of nonempty/unsafe targets, import success/failure, 38 tables, aggregate counts and 39 constraints, restored session checks and all orphan audit counts; no secrets in logs. Record affected constraints and defer remediation to the relevant batches.

## Batch 04 — Map legacy and target schema
- [ ] Compare types/defaults/indexes/FKs/statuses, user/profile, audit/uuid and storage fields; define verified baseline and owner-approved retention.
- [ ] Verify imported schema and mapping; resolve office and other dependencies.

## Batch 05 — Configure migration streams
- [ ] Add thin project controllers/configuration and independent histories; preserve AppController.
- [ ] Verify discovery and bootstrap; separate seeds.

## Batch 06 — Convert prefix tx_ to t_
- [ ] Preflight collisions, rename retained tables in place, preserve FK/index/history evidence; explicitly resolve legacy prefix independently from target configuration.
- [ ] Verify repeatability, partial failure recovery and data counts.

## Batch 07 — Migrate user and user_profile
- [ ] Preserve IDs and compatible hashes; rename and adapt profile; map status and authentication metadata.
- [ ] Validate user references, profile uniqueness and login compatibility.

## Batch 08 — Reconcile starter-kit schema/history
- [ ] Resolve page and other collisions, fixed-ID seed and RBAC effects; baseline only verified effects.
- [ ] Verify pending base migrations and required seed equivalents.

## Batch 09 — Migrate reference tables
- [ ] Define fresh schema and in-place changes for approved reference tables.
- [ ] Verify constraints, verlock and retained rows.

## Batch 10 — Migrate applicant and details
- [ ] Define fresh schema and in-place alterations preserving relationships and metadata.
- [ ] Verify event/office/reference links and record integrity.

## Batch 11 — Optional project seed
- [ ] Create independent reference seed migrations; never use legacy dump as normal seed.
- [ ] Verify isolation and no unintended overwrite.

## Batch 12 — Migrate RBAC
- [ ] Map roles and assignments through authManager; reconcile audited legacy RBAC orphan references before assigning privileges; preserve least privilege.
- [ ] Verify no numeric-ID privilege escalation.

## Batch 13 — Remove obsolete legacy tables
- [ ] Obtain explicit approval and verify dependencies; remove only approved tables in dependency order.
- [ ] Verify backups and retained data.

## Batch 14 — Implement project/setup and project/update
- [ ] Orchestrate approved streams; no seed auto-run or key regeneration; stop on failure.
- [ ] Verify preflight, exit codes, repeat update and recovery.

## Batch 15 — Database migration closeout
- [ ] Test empty installation and populated fixture upgrade, compare schema and aggregate data.
- [ ] Record local verification and unresolved production prerequisites.
