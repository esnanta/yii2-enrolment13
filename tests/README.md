# Testing

The repository uses Codeception 5 with Yii2. This guide describes how to prepare and run the existing suites. Run commands from the repository root unless stated otherwise.

For coding-agent instructions, see [AGENTS.md](AGENTS.md). For test design rationale, see [testing principles](../.agents/testing_principles.md).

## Suite layout

| Application | Available suites |
| --- | --- |
| common | unit |
| backend | unit, functional, acceptance |
| frontend | unit, functional, acceptance |
| api | functional |
| console | unit |

Each application has its own `codeception.yml` and suite configuration. Fixtures, support code, and shared application test configuration live under `tests/`. Database-backed integration tests also run within existing suites.

## Requirements

Prepare the application and install dependencies as described in the [project README](../README.md) and [installation guide](../docs/installation.md). Use the existing PHP, MySQL, Composer, and Codeception dependencies. Docker Compose is optional for host-based testing.

## Configure a dedicated test database

In `.env`, set the test connection independently of the development connection. For example, for a local MySQL server:

```dotenv
TEST_DB_DSN=mysql:host=localhost;port=3306;dbname=yii2_demographic_test
TEST_DB_USERNAME=root
TEST_DB_PASSWORD=
```

Use your actual database name, account, and password. For Docker, the hostname is normally `db`; this name is not normally resolvable from the host. Confirm the effective test database is separate from development and production before executing migrations or fixtures.

Create the empty database if it does not exist:

```bash
mysql -u root -p -e 'CREATE DATABASE IF NOT EXISTS `yii2_demographic_test` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;'
mysql -u root -p -e "SHOW DATABASES LIKE 'yii2_demographic_test';"
```

Replace the example name with the database in `TEST_DB_DSN`. If the database account does not have creation privileges, ask the database administrator to provision it. Do not copy development or production records into it.

Codeception's shared fixture helper resets tables. Use a separate disposable schema for functional
and acceptance tests. The helper refuses the application database and schemas containing the
legacy import or conversion history. Preserve the converted enrolment fixture for upgrade checks.
Fixtures use Yii table placeholders so the configured prefix applies.

## Local setup and execution

For an already initialized development workspace, build actors and apply the four migration streams:

```bash
vendor/bin/codecept build
php tests/bin/yii migrate/up --interactive=0 && \
php tests/bin/yii rbac-migrate/up --interactive=0 && \
php tests/bin/yii project-migrate/up --interactive=0 && \
php tests/bin/yii project-rbac-migrate/up --interactive=0
```

The test console uses the test configuration. The existing `app/setup` command creates tables through migrations, not the empty MySQL database; it also processes shared filesystem permissions and `.env` keys. The four direct migration commands avoid rerunning that shared setup.

Check applied migration histories:

```bash
php tests/bin/yii migrate/history
php tests/bin/yii rbac-migrate/history
php tests/bin/yii project-migrate/history
php tests/bin/yii project-rbac-migrate/history
```

Run a targeted test or suite:

```bash
vendor/bin/codecept run -c tests/common unit AuditBehaviorTest
vendor/bin/codecept run -c tests/common unit FamilyMemberTransferTest
vendor/bin/codecept run -c tests/common unit
php -d output_buffering=65536 vendor/bin/codecept run -c tests/backend functional
```

For functional suites, pass explicit PHP CLI output buffering. PHP CLI defaults to disabled buffering regardless of php.ini; Codeception output can otherwise prevent Yii session cookie headers from being set. Do not change global PHP settings. The same option applies to frontend functional tests and Docker manual execution.

Run all configured suites:

```bash
php -d output_buffering=65536 vendor/bin/codecept run
```

Alternatively, the maintained `make test-local` target builds actors, runs `app/setup` and the project migration streams, and runs Codeception. It assumes the test database already exists.

## Login and backend access

Use a dedicated synthetic test database with the starter-kit database and RBAC migrations applied.
The following tests submit the login form, restore identities on subsequent requests, and check
protected routes. When passing database overrides through the shell, include `variables_order=EGPCS`
so they survive Codeception's request resets.

```bash
php -d variables_order=EGPCS -d output_buffering=65536 vendor/bin/codecept run -c tests/backend functional --filter 'EnrolmentLoginCest|LoginCept|RbacAccessCest'
php -d variables_order=EGPCS -d output_buffering=65536 vendor/bin/codecept run -c tests/frontend functional LoginCept
```

## Frontend narrative unit verification

Frontend and backend unit suites reuse `tests/config/common/unit.php`, which loads the dedicated test connection from `tests/config/base.php` and configures a session-free user component. The frontend functional suite retains its separate web application configuration. Confirm the effective test database is separate from development and production before running either suite.

```bash
php vendor/bin/codecept run -c tests/frontend unit DemographicNarrativeServiceTest
php -d output_buffering=65536 vendor/bin/codecept run -c tests/frontend functional
```

## Family concurrency verification

Run the database-backed concurrency test in the existing common unit suite:

```bash
vendor/bin/codecept run -c tests/common unit FamilyConcurrencyTest --debug
```

Use a dedicated MySQL test database with InnoDB demographic tables and a database name different from `DB_DSN`. The common unit suite has automatic transactions disabled; this test commits synthetic fixtures so two independent database sessions can see them, uses a one-second session-level lock wait timeout, and physically removes only its fixture IDs in `finally`. Do not run against development or production data. Avoid parallel runs against the same test database. An interrupted process may require inspecting and removing only its synthetic fixtures. The test checks controlled lock contention, rollback, retry and stale operations; it does not force an actual deadlock.

## Docker execution

The maintained workflow is:

```bash
make test
```

This creates the starter-kit default database (`yii2-starter-kit-test`), builds actors, applies migrations, and runs Codeception in the console container. If using a custom database name, provision it separately and check `TEST_DB_DSN`; the Makefile does not dynamically derive the database name.

For manual setup, start the containers, create the test database using the configured MySQL credentials, and run the commands in the console container:

```bash
docker compose up -d
docker compose exec db mysql -u root -p -e 'CREATE DATABASE IF NOT EXISTS `yii2-starter-kit-test` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;'
docker compose exec -T console vendor/bin/codecept build
docker compose exec -T console php tests/bin/yii app/setup --interactive=0 && \
docker compose exec -T console php tests/bin/yii project-migrate/up --interactive=0 && \
docker compose exec -T console php tests/bin/yii project-rbac-migrate/up --interactive=0
docker compose exec -T console php -d output_buffering=65536 vendor/bin/codecept run
```

Use the database name specified in your environment. In an initialized workspace the four direct migration commands from the local workflow can also be run with the `docker compose exec -T console` prefix.

For targeted execution:

```bash
docker compose exec -T console vendor/bin/codecept run -c tests/common unit AuditBehaviorTest
docker compose exec -T console php -d output_buffering=65536 vendor/bin/codecept run -c tests/backend functional
```

Other existing Docker workflows:

```bash
taskctl docker:tests
composer run-script docker:tests
```

The taskctl workflow runs the test pipeline. The Composer workflow starts the acceptance HTTP server in the foreground and requires running Codeception from another terminal. Check the configured database name before using either workflow.

## Acceptance tests

Backend and frontend acceptance suites require an HTTP server at `127.0.0.1:8080` in the environment running Codeception. The `make test` and `make test-local` targets do not start it.

For local execution, start the server in another terminal:

```bash
php -S 127.0.0.1:8080 -t .
```

For Docker execution, start it in the console container instead:

```bash
docker compose exec console php -S 127.0.0.1:8080 -t /app
```

Keep the server running while executing the acceptance suites. CI and the taskctl workflow provide their own server setup.

## Console fixture command tests

Run `php vendor/bin/codecept run -c tests/console unit ProjectImportLegacyTest` and `php vendor/bin/codecept run -c tests/console unit ProjectClearDbTest` against the dedicated test configuration. These unit tests do not perform destructive database operations. Manual clearing/import verification requires a separate disposable schema as described in [project console documentation](../docs/project/console-project.md).

Run `php vendor/bin/codecept run -c tests/console unit ProjectLegacyFixtureRunnerTest` to check the replay order, two prompts, cancellation and failure handling with simulated steps. For full interactive verification, follow [the fixture replay procedure](../docs/project/console-project.md#interactive-fixture-replay) on a separate empty disposable target. Preserve any populated fixture awaiting RBAC verification.

## Troubleshooting

| Error | What to check |
| --- | --- |
| MySQL 2002 / `getaddrinfo for db failed` | Hostname resolution; use the appropriate host for local or Docker execution. |
| MySQL 2002 / connection refused | MySQL service, host, port, or socket. |
| MySQL 1049 / unknown database | Provision the empty test database before applying migrations. |
| MySQL 1045 / access denied | Database credentials and privileges; use an interactive password prompt for CLI commands. |
| MySQL 1146 / missing table | Effective test DSN, table prefix, and migration histories. |
| `User::identityClass must be set` | Common unit application user configuration in `tests/config/common/unit.php`. |
| `session_set_cookie_params(): Session cookie parameters cannot be changed after headers have already been sent` | Run functional tests with the explicit PHP CLI buffering option shown above. |
| `Unable to determine the path info of the current request` | Check the empty request baseUrl override in tests/config/common/functional.php; do not change deployment URLs in .env for functional tests. |
| HTTP connection refused at port 8080 | Start the acceptance server in the correct execution environment. |

Failure reports and screenshots are written to the output directory configured by the applicable Codeception suite. Read the first relevant exception and stack trace before modifying application code.

## Related documentation

- [Project console and migration workflows](../docs/project/console-project.md)
- [Test agent instructions](AGENTS.md)
- [Testing principles](../.agents/testing_principles.md)

## Resident import unit verification

The backend unit suite retains Yii2 module `transaction: true`. Template and reader tests run normally there. The database-backed ResidentImportBatchTest lives in the existing common unit suite alongside the other concurrency integration tests, where `transaction: false` is already configured. No runtime override or new suite is necessary. The batch test creates and removes only its own synthetic records and audit identity.

Run against the dedicated `TEST_DB_*` MySQL/InnoDB database, not the development or production database. Do not run concurrency tests in parallel against the same test database. An interrupted process may require inspecting and removing only its synthetic fixtures.

```bash
vendor/bin/codecept run -c tests/common unit ResidentImportBatchTest
vendor/bin/codecept run -c tests/backend unit ResidentImportReaderTest
vendor/bin/codecept run -c tests/backend unit ResidentImportTemplateTest
```

## Optional reference seed isolation (Batch 11D)

Run only on the explicitly cleared disposable TEST_DB named yii2_enrolment_test, distinct from DB_DSN. Stop all concurrent writers and verify a protected restorable post-Batch-10 backup before using the interactive project/clear-db command. The test leaves synthetic schema/data for inspection and refuses nonempty targets. Use the per-run transaction override because the migration owns its commit boundary; do not change the global console unit transaction configuration.

```bash
RUN_PROJECT_SEED_ISOLATION=1 php vendor/bin/codecept run -c tests/console unit ProjectReferenceSeedIsolationTest -o "modules: config: Yii2: transaction: false"
```

After verification, explicitly clear the synthetic objects and restore the protected converted fixture backup if retention is required. For the owner-approved disposable Batch 11D run, backup/restore was waived and the final clear verified TEST_DB empty. Rebuild the converted fixture before fixture-dependent work. Owner verified 8dc8abaf: 1 test/1152 assertions.

## Batch 13 isolated migration test

Use a dedicated disposable MySQL 8 instance. Configure TEST_DB_* for an empty database named
`enrolment_cleanup_test` with a different DSN from DB_DSN and prefix `t_`. Never point this test
at the imported fixture. It creates synthetic tables with representative columns, counts and foreign
keys, exercises refusal and removal, and leaves 48 synthetic tables. DDL requires transactions off.

```bash
RUN_LEGACY_CLEANUP_TEST=1 php -d variables_order=EGPCS vendor/bin/codecept run -c tests/console unit ProjectLegacyCleanupIsolationTest -o "modules: config: Yii2: transaction: false"
```

## Batch 14 setup and update test

Point `TEST_DB_*` at the dedicated empty MySQL database `enrolment_setup_test`. It must differ
from the application DSN. The suite applies schema and RBAC changes and leaves synthetic state.
Use a fresh disposable schema for each run.

```bash
php tests/bin/yii migrate/up --interactive=0 &&
php tests/bin/yii rbac-migrate/up --interactive=0 &&
RUN_PROJECT_SETUP_TEST=1 php -d variables_order=EGPCS vendor/bin/codecept run -c tests/console unit ProjectSetupIsolationTest -o "modules: config: Yii2: transaction: false"
```

## Batch 17 generator verification

The focused test uses synthetic schema metadata and temporary paths. It covers dry runs,
schema-owned regeneration, preservation of application-owned files, stale previews,
symlink refusal and resolution of both native console routes.

```bash
php vendor/bin/codecept run -c tests/console unit ProjectGeneratorTest
```

On an isolated test database with project migrations already applied, check both template
families with read-only previews.

```bash
php tests/bin/yii generator/model-all --dry-run --interactive=0
php tests/bin/yii generator/search-all --dry-run --interactive=0
```

## Generated foundation integration test

Create a dedicated empty MySQL database named `enrolment_foundation_test`. Configure the
`TEST_DB_*` connection for that schema and keep the application DSN separate. The test writes
the foundation into a temporary directory, creates one synthetic table, exercises instance
persistence, then removes the table and the generated files.

```bash
RUN_PROJECT_FOUNDATION_TEST=1 php -d variables_order=EGPCS vendor/bin/codecept run -c tests/console unit ProjectFoundationIsolationTest -o "modules: config: Yii2: transaction: false"
```

## Generated reference CRUD

Run the backend access and version tests. They substitute the user and request in the existing
unit suite without writing to a database.

```bash
php vendor/bin/codecept run -c tests/backend unit ReferenceCrudAccessTest
```

Use `php tests/bin/yii generator/crud-reference --dry-run --interactive=0` on the applied
test schema to check the generated controller, search model, and view plans.

## Data Master CRUD functional test

Use a fresh, dedicated `TEST_DB_*` database with the starter-kit and project schema migrations.
The functional suite replaces authentication fixtures, so use a disposable schema. The Cest loads
the Data Master grants after the starter-kit fixtures and tests all nine create, read, update, and
soft-delete paths. It also checks stale versions and manager and user restrictions.

```bash
php -d output_buffering=65536 vendor/bin/codecept run -c tests/backend functional EnrolmentMasterCrudCest
```

## Batch 20 enrolment model verification

Use a dedicated synthetic MySQL database named `enrolment_models_test`. Set the
`TEST_DB_*` variables for this schema and keep `DB_DSN` on a separate target.
Start with an empty schema and leave the optional project seeds unapplied. The
event test commits its synthetic fixtures to exercise a separate connection
and removes its own event rows afterward. The other persistence tests roll
back their changes.

```bash
php -d variables_order=EGPCS tests/bin/yii migrate/up --interactive=0
php -d variables_order=EGPCS tests/bin/yii rbac-migrate/up --interactive=0
php -d variables_order=EGPCS tests/bin/yii project-migrate/up --interactive=0
php -d variables_order=EGPCS tests/bin/yii project-rbac-migrate/up --interactive=0
RUN_ENROLMENT_MODEL_TEST=1 php -d variables_order=EGPCS vendor/bin/codecept run -c tests/common unit EnrolmentDomainModelTest
```

### Applicant record numbers

Use the migrated synthetic `enrolment_models_test` above with empty Applicant and
Counter tables. Export the same `TEST_DB_*` variables for both PHP processes or
configure them in the local environment file. The concurrency test requires
`proc_open` and starts a second PHP CLI process with an independent connection
while the first allocation is pending. It commits synthetic rows and removes
them in `finally`. Run it without other writers. After an interruption, check
for leftover synthetic rows before running it again.

```bash
RUN_ENROLMENT_MODEL_TEST=1 php -d variables_order=EGPCS vendor/bin/codecept run -c tests/common unit ApplicantRecordNumberTest
```

Switch `TEST_DB_*` to a separate disposable functional database with all four
migration streams applied before running the registration and backend cases.

```bash
php -d variables_order=EGPCS -d output_buffering=65536 vendor/bin/codecept run -c tests/frontend functional EnrolmentRegistrationCest
php -d variables_order=EGPCS -d output_buffering=65536 vendor/bin/codecept run -c tests/backend functional EnrolmentApplicantCest
```

## Batch 21 backend search verification

Use a separate synthetic MySQL database named `enrolment_search_test`. Point
`TEST_DB_*` to that schema and apply the same four migration commands listed in
the Batch 20 section. The tests roll back their fixtures.

```bash
RUN_ENROLMENT_SEARCH_TEST=1 php -d variables_order=EGPCS vendor/bin/codecept run -c tests/backend unit EnrolmentSearchModelTest
php -d variables_order=EGPCS vendor/bin/codecept run -c tests/backend unit ReferenceCrudAccessTest
```

## Batch 22 optimistic locking and audit verification

Use dedicated synthetic MySQL schemas through `TEST_DB_*`. The model test uses
`enrolment_models_test` with the four migrations from Batch 20 and no optional
seeds. Run the CRUD and access tests on a separate disposable schema with the
same migrations because the functional suite loads its own auth fixtures.
Run the generator foundation test on the empty `enrolment_foundation_test`
schema. Set the connection for each schema before running its group.

```bash
RUN_ENROLMENT_MODEL_TEST=1 php -d variables_order=EGPCS vendor/bin/codecept run -c tests/common unit EnrolmentDomainModelTest
```

```bash
php -d variables_order=EGPCS -d output_buffering=65536 vendor/bin/codecept run -c tests/backend functional EnrolmentMasterCrudCest
php -d variables_order=EGPCS vendor/bin/codecept run -c tests/backend unit ReferenceCrudAccessTest
```

```bash
RUN_PROJECT_FOUNDATION_TEST=1 php -d variables_order=EGPCS vendor/bin/codecept run -c tests/console unit ProjectFoundationIsolationTest -o 'modules: config: Yii2: transaction: false'
```

## Batch 28A Applicant screens

Set `TEST_DB_*` to a disposable MySQL schema with all four migrations from
Batch 20 applied. The functional test creates synthetic applicants and related
records and uses the starter-kit authentication fixtures.

```bash
php -d variables_order=EGPCS -d output_buffering=65536 vendor/bin/codecept run -c tests/backend functional EnrolmentApplicantCest
php -d variables_order=EGPCS vendor/bin/codecept run -c tests/backend unit EnrolmentSidebarTest
```

## Backend dashboard

Run on a disposable migrated MySQL schema with empty project Event and Applicant tables.
The dashboard test creates synthetic events and applicants and checks the backend home,
event filters, counts, date boundaries, and manager access.

```bash
php -d variables_order=EGPCS -d output_buffering=65536 vendor/bin/codecept run -c tests/backend functional EnrolmentDashboardCest
php -d variables_order=EGPCS vendor/bin/codecept run -c tests/backend unit EnrolmentSidebarTest
```

After CRUD template changes, rerun the Applicant and Data Master functional tests on a
disposable migrated schema. The index checks the Font Awesome actions and the collapsed
search panel. The detail check verifies that Update and the POST Delete form share a row.
Run `EnrolmentSearchModelTest` on the Batch 21 schema to check optional date bounds and
the inclusive final day in Jakarta. Use the generator dry run to inspect new dates and
confirm existing search models are preserved.

The generated Applicant detail CRUD test uses a disposable migrated schema with no
Applicant detail permissions. It grants the permissions temporarily inside the test
and verifies the four screens, both date ranges, lookup permissions, the selected applicant
and parent version changes after updating and deleting a grade.

```bash
php -d variables_order=EGPCS -d output_buffering=65536 vendor/bin/codecept run -c tests/backend functional EnrolmentApplicantDetailCrudCest
```

## Backend user profile

Use a disposable schema with the starter-kit and project migrations. The profile test
uses the starter-kit login fixtures and a temporary filesystem for avatar uploads.

```bash
php -d variables_order=EGPCS -d output_buffering=65536 vendor/bin/codecept run -c tests/backend functional EnrolmentUserProfileCest
php -d variables_order=EGPCS -d output_buffering=65536 vendor/bin/codecept run -c tests/backend functional EnrolmentLoginCest
php -d variables_order=EGPCS vendor/bin/codecept run -c tests/backend unit EnrolmentSidebarTest
```

## Event scheduling and deletion

Run the Event functional test on a dedicated TEST_DB with the Codeception transaction wrapper
disabled for this run. Event activation acquires the MySQL registration lock and commits its own
transaction. The test removes the synthetic event and applicant rows that it creates.

```bash
php -d output_buffering=65536 vendor/bin/codecept run -c tests/backend functional EnrolmentEventScheduleCest -o 'modules: config: Yii2: transaction: false'
```

## Applicant report

Run the report and sidebar tests with a dedicated TEST_DB. The cases verify the preview
dimensions, Excel filters, legacy grade calculation, archived record visibility, text cell
types for identifiers and formula-like strings, and administrator access.

```bash
php -d output_buffering=65536 vendor/bin/codecept run -c tests/backend functional EnrolmentApplicantReportCest
php vendor/bin/codecept run -c tests/backend unit EnrolmentSidebarTest
```
