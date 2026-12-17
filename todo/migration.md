# Enrolment database migration checklist

See [roadmap](roadmap.md) and [console architecture](../docs/project/console-project.md). Planned work is not implemented until verified. Each batch requires approved scope, focused diff review and recorded local verification.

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

## Batch 03 — Implement guarded fixture import and clearing (complete; remaining safety gates carried forward)
- [x] Add guarded action to ProjectController using MySQL CLI and the authoritative SQL; require explicit disposable empty target, interactive confirmation, dev/test only, distinct from production; no automatic drop or migrations.
- [x] Add console unit coverage for DSN guards and noninteractive rejection (execution pending).
- [x] Owner reported PHP lint, import command discovery, mysql availability and noninteractive refusal; six tests stopped before assertions due to missing tests/config/unit.php.
- [x] Correct console unit configuration and implement project/clear-db with shared target guards and focused unit coverage (runtime pending).
- [x] Owner reported clear-db verified an empty target (0 objects); import failed after confirmation, cause not yet verified.
- [x] Revise both confirmations to yes/no (default No) and add stage-specific import failure diagnostics with numeric MySQL error code/line only.
- [x] Owner verified 068c76fc: lint and git checks clean; console bootstrap fixed; import tests 7/10 assertions and clear tests 5/5 assertions passed; clear removed 38 objects and verified empty; yes/no confirmed.
- [x] Owner reported MySQL 1452 at fixture line 23415; static review identified tx_auth_item_child parent/child foreign keys.
- [x] Implement session-scoped foreign key checks suspension/restoration and explicit orphan audit for all 39 declared foreign keys; preserve source SQL and records (runtime pending).
- [x] Owner verified commit 3c350e06: git show --check and both PHP lints clean; ProjectImportLegacyTest 12 tests/18 assertions, ProjectClearDbTest 5 tests/5 assertions passed.
- [x] Owner verified clear of 38 objects, empty target, successful import of 38 tables, 39 FKs, 21,689 total rows; audit found six orphan references in tx_auth_item_child_ibfk_2 only. Session restoration check passed through successful import. No raw records in reported output.
- [x] Owner verified nonempty import refusal and negative clear confirmation; earlier empty clear succeeded. Unsafe DSN and noninteractive guards covered by unit tests.
- [x] Record observed counts as fixture baseline (not independently reconciled with SQL row counts); carry RBAC remediation into Batch 12 and undeclared relationships into Batch 04.
- [ ] Carry-forward safety gate (before destructive deployment operations): independently verify isolation/no changes outside target, live unsafe-target refusal where appropriate, actual deployment schema and backup. Do not treat fixture preparation as production approval.

## Batch 04 — Map legacy and target schema
- [x] Owner synchronized final Batch 03 documentation; git show --check and working tree clean.
- [x] Prepare [static mapping and proposed decisions](migration-batch-04.md), table inventory, baseline hazards and [read-only SQL checks](migration-batch-04-check.sql).
- [x] Owner reported imported metadata and aggregate checks; record findings in Batch 04 mapping.
- [ ] Carry forward target runtime schema verification and explicit mapping decisions before affected migrations; no destructive change authorized.

## Batch 05 — Configure migration streams
- [x] Implement four thin project controllers and controllerMap entries with independent histories and separate directories; preserve AppController and base streams; reject project fresh.
- [x] Add no-DDL configuration and fresh-refusal unit tests.
- [x] Owner verified 0706c2ed: git check, six PHP lints, four console help routes and 3 tests/37 assertions passed. No migration execution reported; fixture inventory will be checked in Batch 06.

## Batch 06 — Convert prefix tx_ to t_
- [x] Implement and owner-verify prefix conversion: 24 renamed tables, 38 legacy tables, 39 FKs, 21,689 rows preserved; 26 tests/73 assertions passed. See [Batch 06](migration-batch-06.md).
- [ ] Carry forward repeatability and recovery verification; no production execution authorized.

## Batch 07 — Migrate user and user_profile
- [x] Implement strict starter-kit identity migrations, status mapping tests and guarded fixture command; see [Batch 07](migration-batch-07.md).
- [x] Owner approved username VARCHAR(255); implement legacy and fresh-install width alignment.
- [ ] Owner verify lint and tests before migration.
- [ ] Validate user references, profile uniqueness and login compatibility.

## Batch 08 — Reconcile starter-kit schema/history
- [x] Owner approved scope; implement initial read-only audit and project page LONGTEXT migration; see [Batch 08](migration-batch-08.md).
- [x] Owner reported completed Batch 07 history and read-only audit; implement guarded page conversion and mapping tests.
- [x] Owner verified 040150af: 4 tests/9 assertions, seven pages preserved, migration successful.
- [x] Owner verified 8cd37024: four lints, 2 tests/7 assertions, 13 original migrations, 3 baselines and replacement seed.
- [x] Audit RBAC prerequisites; defer role/assignment and RBAC baseline to Batch 12 following yii2-demographic.
- [x] Implement read-only final fixture verification.
- [x] Owner verified ba6ded15: all 40 final fixture metrics passed; trailing whitespace corrected in closeout.
- [ ] Carry forward repeat refusal, fresh schema comparison, login, recovery and independent deployment isolation.
- [x] Resolve page and fixed-ID seed collisions; DB baseline verified; RBAC effects explicitly deferred to Batch 12.
- [x] Verify base migrations and required seed equivalents on fixture.

## Batch 09 — Migrate reference tables
- [x] Record owner-approved normalization and static 14-table contract; add guarded read-only audit. See [Batch 09](migration-batch-09.md).
- [x] Owner verified fixture audit; approved normalization contract.
- [x] Implement fresh and strict legacy reference migration candidates and read-only preflight.
- [x] Owner verified UUID normalization on legacy fixture.
- [x] Owner approved equivalent source date or NULL fallback; counter 2025 maps to NULL (no equivalent source field).
- [x] Owner verified c1be6b16 lint/tests and Batch 08 preservation; two additional unknown counter epochs reported.
- [x] Generalize approved fallback and implement guarded legacy execution.
- [x] Owner verified f36a51af: 7 tests/18 assertions, preflight and conversion passed; 86 rows, existing FKs and auto-increments preserved.
- [x] Define fresh schema and in-place changes for approved reference tables.
- [x] Verify constraints, verlock and retained rows during legacy migration.
- [x] Implement guarded final verification and project history reconciliation.
- [x] Owner verified final reference schema twice at 2b3441a7; history refused before mutation due to missing username migration in expected inventory.
- [x] Correct inventory to three migrations and verify username width before reconciliation.
- [x] Owner reported username/page applied but reference migration aborted; correct inherited up() dispatch and support exact verified partial prefix.
- [x] Owner verified d59fd18d: 8 tests/20 assertions, one pending migration applied, project history four rows, final 14 contracts and 86 rows verified twice.
- [x] Close out legacy fixture Batch 09.
- [ ] Carry forward fresh creation, parity, deployment isolation and recovery testing to Batches 15 and 38.

## Batch 10 — Migrate applicant and details
- [x] Owner approved 10A–10B; static mapping, shared contract and guarded read-only audit implemented. See [Batch 10](migration-batch-10.md).
- [x] Correct standing audit table name to deferred tx_applicant_standing after owner reported MySQL 1146 at line 77.
- [x] Owner verified ca62817f audit; approved office/event, user/approval and business-date decisions.
- [x] Implement pinned fresh and legacy applicant migration candidates and read-only preflight.
- [x] Owner verified lint and unit tests; preflight refused almamater text overflow.
- [x] Owner approved widening 12 TINYTEXT columns; implement target capacity and guarded conversion.
- [x] Owner verified d7594224: preflight and guarded legacy conversion succeeded; 16735 rows preserved.
- [x] Implement final verification and exact one-version project history reconciliation.
- [x] Owner verified 1680e7bd: final verification, one pending project migration applied, legacy history 8 and project history 5.
- [x] Define fresh schema and in-place alterations preserving relationships and metadata.
- [x] Verify event/office/reference links and record integrity on legacy fixture.
- [x] Close out legacy fixture Batch 10.
- [ ] Carry forward fresh creation, schema parity, recovery and deployment isolation to Batches 15 and 38–39.

## Batch 11 — Optional project seed
- [x] 11A: audit seed stream, reference datasets and owner-verified fixture baseline.
- [x] 11B: record owner-approved 62-row/eight-table dataset and technical contract; prepare [read-only audit](migration-batch-11-check.sql). See [Batch 11](migration-batch-11.md).
- [x] Owner verified read-only audit at 0ac1098f: 62 candidates, eight InnoDB tables, zero blank/duplicate titles/deleted rows, expected occupation sequence duplicate, no seed history; fixture intact.
- [x] 11C: implement independent seed candidate and record owner-approved fixed-ID deferral; no schema changes or runtime dump dependency.
- [x] Owner verified 7d8c49e7 lint, console discovery, reference tests 8/20, stream tests 3/37 and unchanged fixture; seed tests 5/134 had one missing-DSN setup error.
- [x] Correct seed rollback unit test connection with synthetic DSN and no-open expectation.
- [x] Owner verified f524489a: seed tests 5/137 passed.
- [x] 11D: implement guarded synthetic isolation test on the owner-approved reusable disposable yii2_enrolment_test target.
- [x] Owner verified populated-target refusal and interactive clear; per-run transaction:false resolved outer-transaction conflict; history assertion exposed direct-action lifecycle issue at 41375cb6.
- [x] Correct isolation test to dispatch native controller actions through runAction and check transaction state before schema writes.
- [x] Owner verified 8dc8abaf: isolation 1 test/1152 assertions; aggregate targeted verification 17 tests/1346 assertions.
- [x] Owner approved skipping backup/restore of the disposable fixture; final clear removed 16 synthetic objects and verified TEST_DB empty. Rebuild converted fixture before any batch requiring it.
- [x] 11E: close out recorded runtime verification and carry-forward gates; see Batch 11 record.

## Batch 12 — Migrate RBAC
- [x] Implement [Batch 12](migration-batch-12.md) fixture replay guards and owner-approved RBAC rebuild through authManager. Discard obsolete permissions and six orphan links during legacy cleanup.
- [x] Test synthetic access, numeric-ID escalation refusal, invalid admin confirmation and bounded migration selection.
- [x] Owner verified the individual replay through the RBAC audit. The Batch 10 fixture is populated.
- [x] Add two-prompt fixture replay with compact output and optional verbose mode.
- [x] Owner verified the standalone rebuild and removal of the four legacy RBAC tables.
- [x] Replace manual administrator ID input with one shared yes/no confirmation for the detected account.
- [x] Verify effective permissions on the converted fixture and controlled form access on a separate synthetic database.
- [ ] Verify repeat rebuild refusal and recovery. Verify single-command replay on a future empty fixture.

## Batch 13 — Remove obsolete legacy tables
- [x] Complete the [Batch 13 audit](migration-batch-13.md), obtain approval and test guarded cleanup on synthetic MySQL.
- [x] Owner ran the confirmed cleanup and verified 48 retained tables and 10 legacy history rows on TEST_DB.

## Batch 14 — Implement project/setup and project/update
- [x] Implement setup and update with read-only plans, ordered streams and failure propagation.
- [x] Verify fresh project setup, read-only preflight on the Batch 13 result, repeat update and retry after a refused migration.
- [x] Apply the four pending project schema migrations to local `yii2_enrolment` after confirming the starter-kit baseline and saving a private pre-setup backup.
- [ ] Verify the complete raw legacy conversion on an approved isolated source copy before operational use.

## Batch 15 — Database migration closeout
- [x] Verify new installation, repeat update and the converted fixture, then compare schema and aggregate data. See the [Batch 15 report](migration-batch-15.md).
- [x] Record remaining collation differences and prerequisites for an operational conversion.
- [ ] Rehearse the full raw conversion and recovery if the source cannot be recreated.
