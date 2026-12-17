# Project Console Extensions

This guide covers Enrolment's migration and generator commands. Fresh installation and the full upgrade of the audited legacy fixture passed local verification, including a repeat update with no pending migrations. See the [verification checklist](../../todo/finalization.md#batch-38--fresh-installation-verification) and the [Starter Kit console guide](../console.md).

## Migration streams

| Route | Directory under common/migrations/ | History |
| --- | --- | --- |
| migrate | db/ | Existing starter-kit configuration |
| rbac-migrate | rbac/ | Existing starter-kit configuration |
| project-migrate | project/db/ | `{{%system_project_migration}}` |
| project-seed-migrate | project/seed/ | `{{%system_project_seed_migration}}` |
| project-rbac-migrate | project/rbac/ | `{{%system_project_rbac_migration}}` |
| project-legacy-migrate | project/legacy/ | `{{%system_project_legacy_migration}}` |

Use independent histories and the configured DB_TABLE_PREFIX (target t_). Schema, optional reference seed, RBAC and one-time legacy conversion remain separate. Required data corrections belong to schema or legacy migrations. Project schema must work on both a fresh base schema and a converted legacy database without replacing retained data.

## Project controllers

- ProjectController: setup/update orchestration and guarded legacy fixture import.
- ProjectMigrateController, ProjectSeedMigrateController, ProjectLegacyMigrateController: thin Yii console MigrateController extensions following yii2-demographic's ProjectMigrateController.
- ProjectRbacMigrateController: project RBAC stream using existing RBAC conventions.

The four project controllers and controllerMap entries are implemented. Each has exactly one migration directory and independent prefix-aware history; project RBAC inherits the existing RBAC controller and template. The project DB and legacy streams contain the Batch 06–10 migrations; the optional seed stream contains the Batch 11C candidate. The legacy SQL under seed/sql is not a PHP migration and is never applied automatically. Each project controller rejects fresh before database access. Default controllers and AppController are unchanged.

## New installation

Only run starter-kit setup on a new database. Verify every child step succeeded before proceeding.

For Taskctl, use the project's `taskctl.enrolment.yaml` tasks `setup-base`,
`setup-plan`, and `setup` in that order. The `update-plan` and `update`
tasks use the same Yii console commands for both ordinary updates and legacy
conversion. See the [README Quickstart](../../README.md#quickstart) for fresh
installation steps.

```bash
php console/yii app/setup
php console/yii project/setup --dry-run
php console/yii project/setup
```

Project setup applies project schema, project RBAC and validation. Optional reference data is a separate explicit operation:

```bash
php console/yii project-seed-migrate/up
```

## Legacy test fixture (implemented; owner-verified locally)

The authoritative schema and dataset is [zttrhcuc_psb.sql](../../common/migrations/project/seed/sql/zttrhcuc_psb.sql) on dev-template (38 tables, tx_ prefix). Earlier dumps are not a migration baseline.

```bash
php console/yii project/import-legacy
```

The command uses the existing TEST_DB_DSN, TEST_DB_USERNAME and TEST_DB_PASSWORD rather than the application database. Provision an isolated empty schema with a name ending in -test or _test, different from the DB_DSN database name, and a dedicated account restricted to that schema. Temporarily point TEST_DB_* to this disposable fixture target; do not reuse the regular populated test database. Both DSNs must use MySQL TCP host, optional port and dbname only. Run from an interactive terminal in dev/test and answer the Yii yes/no confirmation (default No). The command uses the existing Symfony Process and MySQL CLI (mysql on PATH) for both preflight and import; it rejects nonempty schemas, verifies the pinned fixture Git blob hash, and checks exact table names, 39 foreign keys and an aggregate row count afterward. The count is reported, not compared against an independently verified row-count baseline. The audited fixture has legacy foreign key violations (owner observed MySQL 1452 while adding tx_auth_item_child constraints). Import preserves the pinned SQL unchanged, wrapping it in session-only FOREIGN_KEY_CHECKS=0/1 and verifying restoration on the same connection. SQL diagnostic line numbers include one prepended line. Since re-enabling checks does not validate old data, a separate read-only audit checks all 39 declared single-column foreign keys with non-null references and reports aggregate orphan counts per affected constraint, not row values. Orphans are warnings, not an import failure; incomplete audit, unexpected metadata or SQL errors are failures. A successful import is fixture preparation only, not proof of relational integrity or readiness for operational use. Reconcile RBAC orphans in Batch 12 and other violations in the relevant mapping/conversion batches before operational use. Undeclared relationships (such as applicant.user_id) remain separate mapping checks. The database account must have visibility of all schema objects and sufficient privileges for the import; the name/environment checks are safeguards, not proof of isolation. No concurrent writers are allowed. The password is passed through the child process environment, not command arguments; run on a trusted host. Preserve tx_ names; import never automatically creates, drops or resets populated databases or applies migrations. The target database must be provisioned separately. Stop on import failure and inspect partial state before retrying. Failures distinguish SQL execution from schema verification; recognized MySQL errors report only numeric error code and SQL line, never raw error text. Never log credentials or personal records. This is not a migration stream and must never be run by setup/update or optional seeds. Protect the dump and prefer sanitized/private fixtures.

## Clear a disposable fixture database

```bash
php console/yii project/clear-db
```

This separate destructive command uses the same TEST_DB_* target guards and MySQL CLI connection as import. It refuses the DB_DSN schema, noninteractive execution, and cross-schema foreign keys visible to the account. It lists the target and object count, requires an explicit yes/no confirmation (default No), and rechecks the inventory before deleting events, triggers, views, routines and tables. It preserves the schema and grants, verifies emptiness, and does not run setup, migrations or import. Use a dedicated account restricted to the disposable schema with full object visibility; stop concurrent writers and schedulers, and ensure no external dependencies. MySQL DDL is not atomic: inspect partial failure before retrying. Never point the command at valuable data. If app/setup populated DB_DSN instead, provision a separate TEST_DB schema; this command intentionally refuses DB_DSN.

## Recorded fixture verification

Owner verified commit `3c350e06`: 17 unit tests, 23 assertions; clear of 38 objects, successful import with 38 tables, 39 foreign keys and 21,689 rows, six orphan references in `tx_auth_item_child_ibfk_2`, nonempty import refusal and clear cancellation. Preserve the populated fixture for Batch 04; do not run app/setup or clear-db against it. See [migration checklist](../../todo/migration.md) for remaining deployment safety gates.

## Prefix conversion (owner-verified)

`project/convert-prefix` uses the isolated TEST_DB connection, interactive confirmation and the Batch 06 legacy migration. Owner verified 24 renamed tables, 39 FKs and 21,689 preserved legacy rows. See [Batch 06](../../todo/migration-batch-06.md). Preserve the converted fixture; repeatability and recovery checks remain pending. Do not run setup or other streams on this intermediate schema.

## Existing installation

```bash
php console/yii project/update --dry-run
php console/yii project/update
```

The application commands use the configured database connection. The test console uses
`TEST_DB_*`. The plan names the target and lists pending files. A dry run reads schema and
history without creating migration tables. A regular update asks once before applying migrations.
It returns success without prompting when all four streams are current.

The order is starter-kit schema, starter-kit RBAC, project schema, then project RBAC.
Setup requires completed starter-kit histories and runs only the two project streams.
Both commands stop on a failed stage or inconsistent history. They leave application keys,
optional seeds, and fixture import to their existing commands. The preflight compares schema
and migration histories without fixed applicant or user totals for an installed database.

### One-time conversion of the known legacy source

Use `project/update --dry-run` on a restored copy of the audited legacy database first. The
legacy path works in dev, test, and production. It requires MySQL 8, a TCP DSN, the MySQL client, and the schema and
data preconditions from Batches 06–13. The existing stages were written against the known
legacy snapshot. Their fixture-specific checks still apply to this path. Run `project/update` with
the application database configured in `DB_*`. Standalone fixture commands use an isolated `TEST_DB_*`
database in dev/test.

The first confirmation covers the selected target, a verified restorable backup, and stopped
writers. The second identifies the active legacy administrator and covers the legacy account
mapping, RBAC rebuild, and the 12 obsolete tables listed in the plan. Both default to no.
Conversion starts after both approvals. It retains `tx_migration` and physical files.
Subsequent runs use the ordinary update path once the conversion history is complete.

MySQL can commit DDL before the corresponding history insert. On failure, inspect schema
and history. Restore the verified pre-conversion backup before retrying from the raw state.
A dry run is a preflight. Individual stages perform more detailed checks during conversion.

## Individual migration commands

Use native Yii up, history and new actions to inspect and apply each stream independently when troubleshooting a specific stream. The history/new actions may create history tables. Use project/update --dry-run for a read-only overview.

```bash
php console/yii project-migrate/history
php console/yii project-migrate/new
php console/yii project-migrate/up
php console/yii project-seed-migrate/up
php console/yii project-rbac-migrate/up
```

Use project/update for the known raw application database. Use project/replay-legacy for the separate disposable fixture workflow. Optional seeds must be reviewed before use on existing databases; no automatic overwrite or duplicate insertion. Use down only on verified disposable databases and migrations that support safe reversal, in reverse dependency order. Never use fresh on any project stream: it can drop the full schema. MySQL DDL is not fully transactional; inspect partial failures before retrying and restore from backup when necessary. Keep test databases separate.

## Verification

Before running project commands, verify implementation and console bootstrap. For the fixture import run php console/yii help project/import-legacy and the console unit test ProjectImportLegacyTest. Verify noninteractive rejection, negative/default confirmation, successful import on an isolated empty fixture schema and rejection on a repeat invocation. Restore TEST_DB_* before other tests. Test clean installation, populated legacy update, repeat update, optional seed isolation, failure propagation and preservation of record IDs, counts, foreign keys, passwords and permissions. Runtime verification is performed locally by the owner. No destructive reset on production. For general base console commands see [console.md](../console.md).

## Project code generation

The project console generator uses Yii Gii development dependencies and the configured database
connection. The controller, helpers and templates live in the
[console generator module](../../console/modules/generator/README.md). Existing `generator/...`
commands remain available through the Yii controller map. The native module route is
`code-generator/generator/...`. The model groups are `reference` and `applicant`. Select tables by logical name or by their
physical name with the configured prefix. Starter-kit and archive tables are outside the
allowlist.

```bash
php console/yii generator/base --dry-run --show-code
php console/yii generator/model-list
php console/yii generator/model applicant --dry-run --show-code
php console/yii generator/model-group reference --dry-run
php console/yii generator/model-all --tables=applicant,religion --dry-run
php console/yii generator/search applicant --dry-run --show-code
php console/yii generator/search-all --dry-run
php console/yii generator/crud religion --dry-run --show-code
php console/yii generator/crud-reference --dry-run
php console/yii generator/crud-transaction --tables=applicant --dry-run --show-code
php console/yii generator/crud-transaction --tables=applicant_almamater,applicant_document,applicant_family,applicant_grade --dry-run
```

Dry runs use schema metadata and print planned operations. Add `--show-code` to inspect
proposed PHP, including output for preserved files. The preview creates no files. The
`tests/bin/yii` entry point uses the separate test database.

Base models under `common/models/base/` can be regenerated after review and explicit
confirmation. Extended models under `common/models/`, queries under `common/models/query/`,
and search models under `backend/models/search/` use create-only writes. Existing files in
those groups are preserved. The command asks separately for each group with changes and
collects approvals before writing. Writes require an interactive terminal. Any declined
group cancels that invocation. Search scaffolds require the model and query before writing.

Run `php console/yii generator/base` to create the missing shared foundation after one
confirmation. This command needs no database connection. It creates `BaseActiveRecord`,
`BaseQuery` and `BaseController` under `common/base/` and the audit and UUID behaviors under
`common/behaviors/`. `BaseQuery` extends Yii's `ActiveQuery`. Existing foundation files stay
in place, including customized files.

Model generation previews the foundation alongside the requested schema models. After all
approvals it creates missing foundation files first and checks the shared record and query
contracts before writing the other groups. Search generation requires the model and query to
exist. The generated base models resolve relations against canonical models and exclude internal
fields from mass assignment. The counter's string key is assigned by domain code.

The backend CRUD generator uses the Yii2 Demographic CRUD generator and templates from
revision `612df79`. The project adapter supplies the Enrolment table and class mappings.
The copied controller and form use the Enrolment version field `expectedVersion` and native
model methods. The model command also uses the copied Demographic base, extended and query
templates. Existing application-owned files remain protected.

The backend CRUD generator creates missing controllers, search models and Bootstrap 4
views for nine simple reference tables. These are religion, residence, transportation,
occupation, income, educational stage, course, semester and document. Run
`generator/crud-reference` for the group or `generator/crud` with one logical table name.
Use `generator/crud-transaction` for the five Applicant tables and `--tables` to select specific
tables. The application implements the Applicant administrator list, detail and manual creation screens.
Manual creation stores a draft. Event selection is optional and the draft can be created before
any events exist. Self-registration uses the frontend workflow.

Backend files use create-only writes by default. To regenerate existing views,
run the appropriate CRUD command with `--overwrite-views --dry-run`, review the output,
then repeat without `--dry-run` and confirm. Use `--overwrite` to include existing
controllers in the reviewed replacement plan. Both options preserve existing search and form
models and files marked with `@generator-preserve`. Set the Enrolment table groups, grid columns and
filter timezone in `console/config/generator.php`. The generated actions check
`<resource>.index`, `view`, `create`, `update` and `delete` permissions on the server.
Update and POST delete require a submitted record version. Delete uses the model's
soft-delete contract.

Generated search panels start collapsed and open when filters are submitted. New search
models generate optional start and end fields for SQL date, datetime and timestamp columns.
Both calendar dates are inclusive. For dates stored as UTC timestamps, bounds use Jakarta
calendar dates. Existing search models are preserved.

The four Applicant detail CRUDs use per-resource permissions with the prefixes
`applicantAlmamater`, `applicantDocument`, `applicantFamily` and `applicantGrade`.
Apply the Applicant administration RBAC migration to grant these permissions and
`applicant.create` to administrators. Their sidebar links are under Enrolment → Applicant details
and each link requires its own index permission. The school history search ranges over
`date_graduation`; the family search ranges over `date_birth`.

The backend sidebar groups these routes under Enrolment → Master data. A link appears only
when its index permission is granted. Backend sign-in uses the starter-kit `loginToBackend`
permission. An administrator can sign in before the project schema and master permissions are
installed. The scaffold grants no role access. Apply the reference permission migration through
`project-rbac-migrate/up` or `project/update`. Administrators have CRUD, managers have
list and detail access, and the user role receives no Data Master grants. Applicant
self-registration belongs to the frontend. Authorized staff manage applicants through
a separate backend workflow. The administrator-only Registration events link appears directly
below Dashboard in the backend sidebar.

## Batch 08 starter-kit audit

`php console/yii project/audit-starter-kit` is a read-only dev/test command targeting the guarded isolated TEST_DB fixture after Batch 07. It prints metadata and aggregate counts from `todo/migration-batch-08-check.sql`, not page bodies or user records. It does not create history tables or apply migrations. See [Batch 08](../../todo/migration-batch-08.md) for remaining gates. The project page body width migration is intended for fresh or reconciled starter-kit page schemas; do not execute it on the intermediate legacy fixture.

`php console/yii project/reconcile-page` runs only the Batch 08 page conversion on the isolated fixture after completed Batch 07 history and interactive backup confirmation. It retains page IDs and decoded content (NULL becomes empty), uses stable legacy-page-ID slugs and draft status. Legacy-only fields are removed after mapping verification; preserve them in a protected restorable backup. No starter-kit history is written. Stop on partial failure.

`php console/yii project/reconcile-starter-kit` is the guarded one-time post-page fixture command for base DB migrations and required seed replacements. It refuses pre-existing base history or target tables, uses isolated TEST_DB for vendor log/RBAC DDL, records only verified baseline versions and never executes original fixed-ID seed or RBAC role assignments. Do not use base down/redo/mark on the converted database. Restore backup on partial failure. Runtime verification pending; see Batch 08 checklist.

`project/verify-starter-kit` performs the read-only post-Batch-08 fixture checks before Batch 09. The starter-kit RBAC history remains absent until Batch 12, which follows the yii2-demographic permission migration pattern (module.action, role constants, DbManager transaction, collision checks and cache invalidation). Do not run the original fixed-ID role migration on legacy users.

Batch 08 final fixture verification passed per owner report at ba6ded15. Preserve the fixture for Batch 09; do not run base rollback or RBAC streams. Fresh schema comparison and deployment safety remain outstanding.

## Batch 09 reference audit

`php console/yii project/audit-reference-tables` reads the isolated post-Batch-08 fixture using TEST_DB, validates t_ and utf8mb4 configuration and prints only metadata/aggregates. See [Batch 09](../../todo/migration-batch-09.md) for mapping and audit interpretation. It does not modify schema or history.

`project/preflight-references` checks the Batch 09 legacy conversion without mutation; the audited fixture is expected to report approved counter 2025-to-NULL mappings and UUID replacements; unexpected values still refuse. Do not run legacy or project migrations on the fixture before those gates. See Batch 09 checklist.

`project/reconcile-references` is the interactive post-Batch-08 fixture conversion for exactly 14 reference tables and 86 audited rows. Run preflight first and confirm a restorable backup; partial DDL requires recovery, not blind retry. Unknown counter creation/update timestamps become NULL; deletion ambiguity blocks conversion.

`project/verify-references` is read-only on the post-Batch-09 fixture. `project/reconcile-reference-history` runs exactly the existing username width, page width and reference schema project migrations on TEST_DB after verifying their effects, with backup confirmation. Expected history: four rows including base marker. No table creation on the converted fixture except project history; no blanket mark. Repeat with complete history verifies only. Fresh creation remains a separate test.

Batch 09 recovery accepts only the exact observed project history prefix (base marker, username width, page width), verifies the complete fixture and runs only the pending reference migration after backup confirmation. Other partial histories refuse. Reference migration explicitly overrides up()/down() to avoid the abstract-in-practice parent guard. No history deletion or manual mark.

Batch 09 legacy fixture closeout: owner verified d59fd18d, 14 schema contracts, 86 retained records, four project history rows and successful controlled history recovery. Preserve fixture for Batch 10. Fresh creation and parity remain separate verification gates.

## Batch 10 applicant audit

`project/audit-applicants` verifies the complete Batch 09 fixture and exact project DB history before running SELECT-only metadata and aggregate checks on TEST_DB. See [Batch 10](../../todo/migration-batch-10.md) for output interpretation and unresolved mapping decisions. No applicant schema or data changes are authorized in this audit.

The standing count in Batch 10 reads deferred `tx_applicant_standing`, not `t_applicant_standing`; the table remains unchanged until Batch 13.

`project/preflight-applicants` verifies the approved post-Batch-09 fixture mapping without writes. The applicant migration candidates require successful preflight and a subsequent guarded execution workflow; do not run project migration streams directly on the retained fixture. See Batch 10 contract.

`project/reconcile-applicants` is interactive dev/test only, revalidates the complete post-Batch-09 fixture and exact legacy migration inventory, requires verified backup and stopped concurrent writers, then runs one pending legacy migration. Run the revised read-only `project/preflight-applicants` first. Approved TINYTEXT-to-TEXT mapping covers all 12 applicant columns. On partial DDL restore backup; do not retry blindly.

`project/verify-applicants` and `project/reconcile-applicant-history` verify the converted Batch 10 fixture, exact eight legacy versions and four or five project versions. They reuse reference fixture checks without the earlier Batch 09 history guard. Reconciliation records only m261213_150000_create_applicant_tables through verified existing schema execution, with interactive backup confirmation. No legacy rerun or manual history marks. Earlier Batch 09 commands intentionally refuse later history.

Batch 10 legacy fixture closeout: owner verified 1680e7bd, 16735 applicant records, five schema contracts, 42 outgoing FKs and one standing FK, zero context mismatches/orphans, eight legacy and five project history rows. Preserve the fixture for Batch 11; fresh creation, parity and recovery remain separate gates.

## Batch 11 optional seed contract (owner verified)

See [Batch 11](../../todo/migration-batch-11.md). One optional seed migration covers eight reference tables and 62 curated rows. Only physically empty tables are eligible; populated and soft-deleted-only tables are skipped without modification. Use a stopped-writer maintenance window, one InnoDB DML transaction, auto-increment IDs, fresh unique UUIDs, UTC timestamps and NULL actors. No legacy dump runtime dependency, DDL, automatic rollback or setup/update execution. A successful all-skipped migration still records seed history. Owner approved deferring legacy fixed-ID refactoring to model/MVC batches; no code column added. Owner verified targeted tests and isolated runtime verification (17 tests/1346 assertions across verified commits). Fresh applicant operation is gated on resolving those dependencies. The companion SELECT-only audit is intended for the preserved isolated t_ fixture; do not run seed up/new/history on the preserved fixture before 11D.

Batch 11D adds an opt-in synthetic persistence test, ProjectReferenceSeedIsolationTest, requiring the explicitly cleared yii2_enrolment_test schema and explicit RUN_PROJECT_SEED_ISOLATION=1. It refuses nonempty schemas and never resets or copies the retained fixture. Owner approved sequential reuse and, for this disposable run only, waived backup/restore. At 8dc8abaf isolation passed (1 test/1152 assertions); final interactive project/clear-db removed 16 synthetic objects and verified TEST_DB empty. Rebuild the converted fixture before later fixture-dependent work. Preserve backups for non-disposable data. See [Batch 11](../../todo/migration-batch-11.md) for verification scope and carry-forward gates.

## Interactive fixture replay

Use `php console/yii project/replay-legacy` only on an empty, isolated disposable TEST_DB in dev/test. The command requires an interactive terminal, the approved fixture, prefix `t_` and utf8mb4. It rejects a populated target. It never clears or resumes a database and never runs optional seeds. Standalone commands retain their individual confirmations.

1. Check the displayed database, verify a protected restorable backup and stop concurrent writers. Confirm once to import the sensitive fixture and run conversions, history checks and audits through Batch 10 and the RBAC audit.
2. After the audit, protect the converted fixture backup. Check the detected active legacy administrator ID and username on the local terminal. Answer yes to grant administrator access and remove the four legacy auth tables. No or Enter stops before RBAC writes and returns a nonzero exit code. Continue later with `project/rebuild-rbac` after checking the fixture.

The default output summarizes eight stages. Use `php console/yii project/replay-legacy --verbose=1` for individual migration and audit output. Warnings and failures remain visible in either mode. Execution stops on the first failure. Inspect the reported step and restore the backup if necessary before retrying. MySQL DDL can commit independently. See the [individual command sequence](../../todo/migration-batch-12.md) for troubleshooting.

## Legacy RBAC fixture rebuild

The fixture commands validate the full approved migration file inventory and the history required by each stage. Later approved files may be present. Repeating prefix conversion with existing history is refused.

After the complete Batch 10 fixture has been rebuilt, use `project/audit-rbac` for the read-only checks. The interactive `project/rebuild-rbac` targets isolated TEST_DB in dev/test only. It asks one yes/no question using the same administrator confirmation as replay. Both write commands require terminal input and output. The ID and escaped username appear only in the interactive prompt. The command checks the approved identity and assignments again before history creation and under lock. A missing, ambiguous or inactive administrator blocks execution. Verify the backup and stop writers before approving. It replaces the fixed-ID role migration on this path, reuses both starter-kit permission migrations, verifies the hierarchy and assignments through authManager and records the three equivalent versions in the starter-kit RBAC history. A separate legacy migration then drops the four obsolete auth tables. Existing user and profile data stay in place. See [Batch 12](../../todo/migration-batch-12.md) for the replay sequence, irreversible step and recovery limits. The owner verified the standalone rebuild using the earlier manual ID prompt. Full single-command replay with the new confirmation remains pending.

## Batch 13 — obsolete fixture tables

Replay stops at Batch 12. Use this separate sequence only on the isolated MySQL 8 dev/test fixture.
Review the printed TEST_DB target and [eight candidates](../../todo/migration-batch-13.md).
Verify a restore of the pre-cleanup backup and stop all writers before answering yes.
The command asks once (default no). It cannot verify the backup or stop writers for you.

```bash
php console/yii project/audit-legacy-cleanup &&
php console/yii project/cleanup-legacy &&
php console/yii project/audit-legacy-cleanup
```

The audit is read-only and supports both states. Cleanup refuses a repeat or noninteractive execution.
Expect 56 tables before cleanup and 48 afterward, including 10 rows in the legacy migration history.
Use the Batch 13 audit after cleanup because the Batch 10 checks need the removed standing table.
MySQL commits the DROP separately from the Yii history insert. On failure inspect both schema and
history before further writes. Restore the verified backup to recover. There is no down migration.


3. Existing files in `backend/runtime/registration-documents` remain available. To move them, copy the existing `registration/` subdirectory into `storage/applicant/documents` and retain filenames.
4. To import an old `backend/web/uploads/document` archive, transfer it to a directory outside the web root and set `.env` to the directory containing the files:

   ```dotenv
   LEGACY_REGISTRATION_DOCUMENT_PATH=/home/account/private/enrolment/legacy-documents
   ```

5. As the PHP application account, audit the matches with Taskctl or the console.

   ```bash
   taskctl -c taskctl.enrolment.yaml run documents-audit
   # Direct console equivalent:
   php console/yii legacy-documents/import
   ```

6. Verify the database and match counts, then choose one import command.

   ```bash
   taskctl -c taskctl.enrolment.yaml run documents-import
   # Direct console equivalent:
   php console/yii legacy-documents/import --apply=1
   ```
