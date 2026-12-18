# Project Console Command Reference

This page lists project-specific console commands, their purpose, and when to use them. Run commands from the repository root. For standard Yii2 Starter Kit commands, see the [Starter Kit console guide](../console.md); for installation steps, see the [project installation guide](installation-project.md).

```bash
php console/yii help
php console/yii help project
php console/yii help project/update
```

In Docker, prefix a command with `docker compose exec console`. For example:

```bash
docker compose exec console php console/yii project/update --dry-run
```

## Setup and updates

| Command | Purpose |
|---|---|
| `php console/yii app/setup` | Initialize a new empty database with starter-kit files, keys, schema, and RBAC. Use only for a new installation. |
| `php console/yii project/setup --dry-run` | Preview project schema and RBAC setup after `app/setup`. Does not apply changes. |
| `php console/yii project/setup` | Apply project schema and RBAC to a new installation. Requires interactive confirmation. |
| `php console/yii project/update --dry-run` | Inspect the configured database and preview pending migrations; also preflights the known raw legacy schema. |
| `php console/yii project/update` | Update an existing database or run the guarded in-place conversion of the known `tx_` legacy schema. Requires interactive confirmation. |
| `php console/yii project-seed-migrate/up` | Apply optional reference seed data. This is separate from setup and update. |
| `php console/yii app/set-keys` | Generate application keys if `.env` still contains `<generated_key>` placeholders. |

Review the target and dry-run output before applying changes. Back up existing databases and stop concurrent writers. `project/setup` and `project/update` manage project schema and RBAC in the required order; do not substitute `fresh` on project migration streams.

The matching project Taskctl shortcuts are defined in
[`scripts/taskctl.project.yaml`](../../scripts/taskctl.project.yaml): `project:setup:plan`,
`project:setup`, `project:update:plan`, `project:update`, and `project:seed`. Legacy document
audit/import tasks are also available there. Starter Kit operations such as `app/setup` and
`app/set-keys` remain direct inherited Console commands, not project tasks. `project:update`
needs the Linux `script` utility through Taskctl; run the Console command directly in an
interactive terminal if that utility is unavailable. See the
[installation and deployment guide](../../scripts/README.md) for Taskctl and hosting commands.

## Migration streams

The project keeps each migration category in a separate directory and history table:

| Command | Migration directory | History table | Use |
|---|---|---|---|
| `migrate` | `common/migrations/db/` | `system_db_migration` | Starter-kit database schema |
| `rbac-migrate` | `common/migrations/rbac/` | `system_rbac_migration` | Starter-kit permissions |
| `project-migrate` | `common/migrations/project/db/` | `system_project_migration` | Project schema |
| `project-seed-migrate` | `common/migrations/project/seed/` | `system_project_seed_migration` | Optional reference data |
| `project-rbac-migrate` | `common/migrations/project/rbac/` | `system_project_rbac_migration` | Project permissions |
| `project-legacy-migrate` | `common/migrations/project/legacy/` | `system_project_legacy_migration` | One-time legacy conversion stages |

History table names are logical names; Yii applies the configured `DB_TABLE_PREFIX`. Use the project orchestrators for normal installation and updates. To inspect or run a stream directly while troubleshooting, Yii migration actions include `history`, `new`, `up`, `down`, and `create`:

```bash
php console/yii project-migrate/history
php console/yii project-migrate/new
php console/yii project-migrate/up
```

Direct `down` or `create` operations do not replace the project setup/update workflow. Never run `fresh` on a project stream: it can drop the application schema. Use the configured `DB_TABLE_PREFIX`; migrations refer to tables with Yii's `{{%table_name}}` syntax.

## Known legacy database conversion

### One-time conversion of the known legacy source

`project/update` converts the known raw `tx_` application database in place. It is not a general-purpose importer. Test on a restorable copy first, use a TCP MySQL DSN, stop writers, and run in an interactive terminal. Production conversion is supported only for this known source; confirm the target, backup, and active legacy administrator when prompted.

The update preflight uses the MySQL driver and required database capabilities rather than a
server-version gate. It verifies the target schema and server fingerprint across Yii and the
mysql client. The fingerprint includes the hostname, port, server ID, data directory and
selected database, plus a server UUID or UID when available. Without a native unique ID it
is a best-effort identity check, not a globally unique identifier. Rehearse on the same database
engine as hosting before approving production conversion. Schema contracts compare integer
storage types independently of display widths (preserving signedness and ZEROFILL), normalize
InnoDB NO ACTION/RESTRICT synonyms, and accept MariaDB's unquoted NULL metadata for nullable
columns without accepting a literal string default. Column sizes, nullability, keys, collations,
and data verification remain enforced.

Preview first, then apply:

```bash
php console/yii project/update --dry-run
php console/yii project/update
```

The conversion includes irreversible cleanup of obsolete tables. MySQL may commit DDL before migration history is recorded. If a stage fails, inspect the schema and history and restore the verified backup; do not blindly retry. See the [conversion preconditions and recovery notes](console-project.md#one-time-conversion-of-the-known-legacy-source).

### Disposable legacy fixture commands

These commands use `TEST_DB_*`, not the configured application database. Use only a separate, isolated disposable schema in `dev` or `test`; do not point them at production or the regular test database.

| Command | Purpose |
|---|---|
| `project/import-legacy` | Import the pinned legacy SQL fixture into an empty test schema. Interactive; imported data is sensitive and has known orphan references. |
| `project/clear-db` | Remove all objects from the confirmed disposable test schema. Destructive and interactive. |
| `project/replay-legacy` | Orchestrate the fixture import, approved conversion stages, and audits. Interactive; requires an empty isolated target. |
| `project/convert-prefix`, `project/convert-identity` | Run the initial legacy fixture conversion stages individually. |
| `project/audit-starter-kit`, `project/reconcile-page`, `project/reconcile-starter-kit`, `project/verify-starter-kit` | Inspect or reconcile the starter-kit portion of the fixture. |
| `project/audit-reference-tables`, `project/preflight-references`, `project/reconcile-references`, `project/verify-references`, `project/reconcile-reference-history` | Audit, preflight, convert, or verify reference data in the fixture. |
| `project/audit-applicants`, `project/preflight-applicants`, `project/reconcile-applicants`, `project/verify-applicants`, `project/reconcile-applicant-history` | Audit, preflight, convert, or verify applicant data in the fixture. |
| `project/audit-rbac`, `project/rebuild-rbac` | Audit or rebuild permissions for the converted fixture. Rebuild requires interactive approval of the administrator account. |
| `project/audit-legacy-cleanup`, `project/cleanup-legacy` | Audit or remove approved obsolete fixture tables. Cleanup is destructive and interactive. |

For a local rehearsal of the hosting `project/update` command, use the [step-by-step installation procedure](installation-project.md#manual-local-rehearsal-from-the-legacy-sql-fixture). It clears and imports via `TEST_DB_*`, then explicitly points `DB_*` at the same imported schema and restores a separate `TEST_DB_*` configuration before running the update. `project/update --dry-run` validates the converted schema and migration histories without applying changes. Never clear or import a fixture on hosting.

Prefer `project/replay-legacy` when testing the standalone fixture runner. Run individual stages only when following their exact prerequisites and recovery procedure in the [fixture procedure](#manual-fixture-replay). Verify the displayed target and a restorable backup, and stop concurrent writers before any write command.

For the orchestrated fixture workflow, see [Interactive fixture replay](console-project.md#interactive-fixture-replay). For the final obsolete-table cleanup, see [Batch 13](console-project.md#batch-13--obsolete-fixture-tables).

### Interactive fixture replay

Run only against an empty, isolated disposable `TEST_DB` in `dev` or `test`:

```bash
php console/yii project/replay-legacy
```

The command requires an interactive terminal, `DB_TABLE_PREFIX=t_`, and `utf8mb4`. It checks the target before import, requests confirmation for the conversion, then asks separately before granting administrator access and removing legacy authentication tables. Read each displayed target and prompt; a declined prompt stops the workflow. Use `--verbose=1` to print individual stages. MySQL DDL is not fully transactional; restore the backup after partial failure. The [fixture replay notes](#manual-fixture-replay) describe the sequence and recovery limits.

### Manual fixture replay

Use [project/replay-legacy](#interactive-fixture-replay) for a new empty disposable TEST_DB. For troubleshooting, the individual sequence below stops at the audit. Choose one path. Never run app/setup, raw migration streams or optional seeds on this fixture.

```bash
(
set -e
php console/yii project/import-legacy
php console/yii project/convert-prefix
php console/yii project/convert-identity
php console/yii project/audit-starter-kit
php console/yii project/reconcile-page
php console/yii project/reconcile-starter-kit
php console/yii project/verify-starter-kit
php console/yii project/audit-reference-tables
php console/yii project/preflight-references
php console/yii project/reconcile-references
php console/yii project/reconcile-reference-history
php console/yii project/verify-references
php console/yii project/audit-applicants
php console/yii project/preflight-applicants
php console/yii project/reconcile-applicants
php console/yii project/reconcile-applicant-history
php console/yii project/verify-applicants
php console/yii project/audit-rbac
)
```

Expect eight legacy and five project history rows including base markers, 86 reference rows, 16,735 applicant/detail rows, empty target RBAC and no RBAC histories. Verify the active legacy administrator identity privately before execution. Do not paste personal data or credentials into reports.

#### Standalone RBAC rebuild after a successful audit

Only after the above checks, verify a restorable Batch 10 backup and stop all writers. Verify the detected ID and username in the local terminal. One yes/no confirmation authorizes the administrator assignment and removal of only tx_auth_assignment, tx_auth_item_child, tx_auth_item and tx_auth_rule. No manual ID entry is required.

```bash
php console/yii project/rebuild-rbac
```

Expect three roles, two starter-kit permissions, one ownership rule, six direct hierarchy links, 1,114 assignments, four starter-kit RBAC history rows and nine legacy history rows including base markers. The project RBAC history remains absent. The pre-rebuild audit should now refuse. Check login with controlled accounts. Verify that ordinary users cannot access the backend. The administrator inherits manager access.

MySQL history creation and table drops commit independently. A failed transaction may leave the base history marker. Failed cleanup may leave committed RBAC and partial DDL. Inspect and restore the protected backup before another attempt. Do not mark history manually or run down/redo.

### Batch 13 — obsolete fixture tables

This maintenance sequence applies only to the isolated, backed-up legacy fixture after RBAC rebuild. Run the read-only audit before and after cleanup:

```bash
php console/yii project/audit-legacy-cleanup
php console/yii project/cleanup-legacy
php console/yii project/audit-legacy-cleanup
```

Cleanup requires interactive confirmation and cannot be rolled back. The pinned fixture contains these eight candidates.

| Table | Rows | Audit finding |
| --- | ---: | --- |
| tx_import_attribute | 18 | Child of tx_import_data, listed first in the DROP |
| tx_import_data | 1 | One file reference lost on cleanup. Preserve it in the backup. |
| tx_applicant_standing | 0 | Earlier fixture check only, references applicant |
| tx_dashblock | 0 | Unused legacy dashboard |
| tx_notification | 0 | Unused legacy notification store |
| tx_social_account | 0 | References user. Current OAuth uses user fields. |
| tx_session | 367 | All expired |
| tx_token | 825 | References user. Current application uses UserToken. |

No current application runtime consumer was found in the checked branch. The four foreign keys above
include no retained child referencing a candidate. External file availability was not checked.
Physical files remain untouched. Keep tx_migration (8 historical rows) and all 47 target tables,
including assets, 1,114 users and profiles, 1,114 role assignments, 86 reference rows and
16,735 applicant and detail rows.

The migration rechecks table definitions and data checksums against the in-memory snapshot after
confirmation. It executes one multi-table InnoDB DROP with foreign key checks enabled,
then compares all retained tables before Yii records the new version. On MariaDB, the full
multi-table DROP is not atomic; a failure or crash can leave partial cleanup. Restore the
verified backup and investigate before retrying an incomplete conversion. A later audit checks inventory,
counts and history without access to the original snapshot. A failed history insert cannot roll back
the DROP. Do not retry blindly or manually mark a failed migration complete.

## Legacy registration document import

Set `LEGACY_REGISTRATION_DOCUMENT_PATH` to the private directory containing the old files. The command audits by default; review the target and counts before importing:

```bash
php console/yii legacy-documents/import
php console/yii legacy-documents/import --apply=1
```

It matches exact filenames, validates PDF/JPEG/PNG files, copies them to private storage, and updates database references. Resolve duplicate names, missing files, or invalid files before importing. Run as the PHP application account. For `TEST_DB`, use `php tests/bin/yii`. Run the audit before applying and keep the source archive outside public web directories.

## Project code generation

The Gii-based `generator` controller previews project model and backend CRUD files. Use `--dry-run` for every generation plan; add `--show-code` to print generated PHP. Writes require an interactive terminal and confirmation. Existing application-owned files are protected by default.

| Command | Purpose |
|---|---|
| `generator/base` | Preview or create shared base classes and persistence behaviors. |
| `generator/model-list` | List logical tables eligible for generation. |
| `generator/model <table>` | Generate model files for one table. |
| `generator/model-all [--tables=...]` | Generate models for all or selected tables. |
| `generator/model-group <reference\|applicant> [--tables=...]` | Generate models in a configured group. |
| `generator/search <table>` | Generate a backend search model. |
| `generator/search-all [--tables=...]` | Generate search models for all or selected tables. |
| `generator/search-group <reference\|applicant> [--tables=...]` | Generate search models in a configured group. |
| `generator/crud <table>` | Generate backend CRUD for a reference table. |
| `generator/crud-reference [--tables=...]` | Generate CRUD for configured reference tables. |
| `generator/crud-transaction [--tables=...]` | Generate CRUD for configured applicant tables. |

Examples:

```bash
php console/yii generator/model-list
php console/yii generator/model applicant --dry-run --show-code
php console/yii generator/crud-reference --dry-run
```

`--overwrite-views` and `--overwrite` apply only to CRUD generation and require a reviewed dry run. Existing search models remain protected. Transaction CRUD keeps the main Applicant workflow intact and prompts separately for each changed detail resource. See [transaction overwrite](../../console/modules/generator/README.md#transaction-overwrite) for the exact legacy versions eligible for replacement despite their original `@generator-preserve` markers. The module route `code-generator/generator/...` calls the same actions. For file ownership, options, and target application configuration, see the [generator module guide](../../console/modules/generator/README.md).

## Other starter-kit commands

For `app/*`, standard `migrate` and `rbac-migrate`, message, queue, and other inherited Yii commands, see the [Starter Kit console guide](../console.md). Do not use starter-kit destructive commands such as `app/truncate` or `app/drop` on databases containing data.
