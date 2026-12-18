# Project installation

This guide covers project-specific setup and database updates. Follow the
[Starter Kit installation](../installation.md) for inherited operations and the
[Installation and Deployment guide](../../scripts/README.md) for the complete Taskctl and hosting
workflows. Use the Starter Kit `make env` target to create `.env` only when missing. Run commands
from the project checkout unless specified otherwise, and stop if a step fails. Taskctl project
updates need the Linux `script` utility for interactive prompts; use the Console command in an
interactive terminal if it is unavailable. See the [README requirements](../../README.md#requirements)
and the [project console guide](console-project.md).

## Local development

### Local checkout and Apache VirtualHost

```bash
git clone --branch dev-template https://github.com/esnanta/yii2-enrolment13.git
cd yii2-enrolment13
make env
```

Create an empty MySQL database and account for a fresh installation. Set the database credentials and local URLs in `.env`, values below only as example.

```dotenv
DB_DSN=mysql:host=localhost;dbname=enrolment
DB_USERNAME=enrolment_user
DB_PASSWORD=change-me
DB_TABLE_PREFIX=t_

FRONTEND_HOST_INFO=http://enrolment.localhost
FRONTEND_BASE_URL=
BACKEND_HOST_INFO=http://enrolment.localhost
BACKEND_BASE_URL=/backend
STORAGE_HOST_INFO=http://enrolment.localhost
STORAGE_BASE_URL=/storage
```

Configure Apache VirtualHost [local VirtualHost](enrolment-apache.conf), it serves the frontend, backend, and storage using PHP 8.4 FPM. Before enabling it, set `ENROLMENT_ROOT` in the installed file to the absolute checkout path if it differs from the example.

```bash
sudo a2enmod rewrite proxy_fcgi alias &&
sudo install -m 0644 docs/project/enrolment-apache.conf /etc/apache2/sites-available/enrolment.conf
# If needed, run: sudoedit /etc/apache2/sites-available/enrolment.conf
sudo a2ensite enrolment.conf && sudo apache2ctl configtest && sudo systemctl reload apache2
```

`ENROLMENT_ROOT` sets the filesystem path Apache serves. For example, if your app directory is in `/home/user/yii2-enrolment13`, set `Define ENROLMENT_ROOT "/home/user/yii2-enrolment13"`. The same public URLs then serve files from the new directories.

| App | Apache serves from | Yii `HOST_INFO` | Yii `BASE_URL` | Public URL |
| --- | --- | --- | --- | --- |
| Frontend | `/home/user/yii2-enrolment13/frontend/web` | `http://enrolment.localhost` | empty | `http://enrolment.localhost/` |
| Backend | `/home/user/yii2-enrolment13/backend/web` | `http://enrolment.localhost` | `/backend` | `http://enrolment.localhost/backend/` |
| Storage | `/home/user/yii2-enrolment13/storage/web` | `http://enrolment.localhost` | `/storage` | `http://enrolment.localhost/storage/` |

Yii uses each app's `HOST_INFO` for the scheme and host and `BASE_URL` for the path prefix. Match `BACKEND_BASE_URL` and `STORAGE_BASE_URL` to the Apache aliases. On an existing installation, edit the aliases in `/etc/apache2/sites-available/enrolment.conf`, then run the config test and reload above. If you change the hostname, update Apache's `ServerName` and the matching `*_HOST_INFO` values. Keep `FRONTEND_BASE_URL` empty when serving the frontend at the domain root.

Both apps use a Yes/No dialog before submitting logout. When they share a hostname, the backend uses its own `_csrf-backend` cookie. Reload any backend tabs that were open before deploying this change so their forms use the updated CSRF token.

### Fresh local installation

First prepare the Starter Kit against a new, empty database:

```bash
make env
taskctl install
taskctl run local:build
```

Equivalent direct commands:

```bash
composer install
npm ci
php console/yii app/setup
npm run build
```

Then apply project-specific schema and RBAC:

```bash
taskctl -c scripts/taskctl.project.yaml run project:setup:plan
# Review the target and dry-run result before applying.
taskctl -c scripts/taskctl.project.yaml run project:setup
# If you need seed data
taskctl -c scripts/taskctl.project.yaml run project:seed
```

Equivalent Console commands:

```bash
php console/yii project/setup --dry-run
# Review the target and dry-run result before applying.
php console/yii project/setup
# If you need seed data
php console/yii project-seed-migrate/up
```

The `-c` option selects [scripts/taskctl.project.yaml](../../scripts/taskctl.project.yaml). These
project tasks do not install dependencies, run `app/setup`, or build assets. Run the optional seed
only when explicitly needed; it is not part of setup or updates.

## Database updates

### Manual local rehearsal from the legacy SQL fixture

Use this workflow before updating hosting. It tests the same `project/update` command used on hosting, rather than the separate `project/replay-legacy` fixture workflow. Run each step separately and stop on any failure.

#### 1. Prepare the local checkout

Read the [repository instructions](../../AGENTS.md). Work on `dev-template` only. Preserve local changes and the original private `.env` configuration before starting.

```bash
git branch --show-current
```

Confirm the output is `dev-template`, then synchronize the checkout:

```bash
git pull --ff-only origin dev-template
```

If dependencies or assets are not ready, prepare them without initializing the database:

```bash
composer install --prefer-dist --optimize-autoloader && npm ci && npm run build
```

Check console bootstrap and command availability:

```bash
php console/yii help
php console/yii help project/clear-db
php console/yii help project/import-legacy
php console/yii help project/update
```

In MySQL, prepare a separate disposable schema and a dedicated account with privileges limited to that schema. Do not reuse the normal application database or the automated Codeception test database. Use a local TCP connection. Configure the following values in `.env` (example names; use your actual local credentials):

```dotenv
YII_ENV=dev
DB_TABLE_PREFIX=t_
DB_CHARSET=utf8mb4
TEST_DB_DSN=mysql:host=127.0.0.1;port=3306;dbname=enrolment_rehearsal_test
TEST_DB_USERNAME=enrolment_rehearsal
TEST_DB_PASSWORD=your-local-password
```

Keep `DB_DSN`, `DB_USERNAME`, and `DB_PASSWORD` pointing to the original, different local application database for steps 2 and 3. The fixture commands require a distinct database name ending in `_test` or `-test`. Keep external environment overrides consistent with `.env`. Stop all web requests, background workers and automated tests that might write to the rehearsal schema.

#### 2. Clear the disposable database

**Destructive, local only.** Check the displayed host, port, database and object count before confirming. Back up anything that must be retained.

```bash
php console/yii project/clear-db
```

Expected: `Target verified empty.` Do not continue if the target is wrong, confirmation was declined or the command fails.

#### 3. Import the raw legacy database

```bash
php console/yii project/import-legacy
```

Confirm the same disposable target. The command imports the audited SQL file `common/migrations/project/seed/sql/zttrhcuc_psb.sql`, checks its identity, verifies the 38 tables and 39 foreign keys, then audits orphan references. Expected: `Fixture import and audit completed.` with exit status 0. Known orphan warnings are reported, not silently repaired by the importer. Keep this sensitive data private.

At this point the database is still the raw `tx_` schema. Do not run `app/setup`, `project/setup`, `project/replay-legacy`, optional seeds or individual migration streams.

#### 4. Update the imported legacy database in place

First make and verify a restorable backup of the imported raw database. Keep the backup and any related files outside the repository and public web directories. Do not proceed without it.

Now change the local application's `.env` configuration: copy the rehearsal target's DSN, username and password from `TEST_DB_*` to `DB_*`. For example:

```dotenv
DB_DSN=mysql:host=127.0.0.1;port=3306;dbname=enrolment_rehearsal_test
DB_USERNAME=enrolment_rehearsal
DB_PASSWORD=your-local-password
DB_TABLE_PREFIX=t_
DB_CHARSET=utf8mb4
```

Restore `TEST_DB_*` to the original separate automated-test configuration (or another isolated test schema). Do not point both configurations at the rehearsal database. The web application and `project/update` now use the imported database via `DB_*`; the fixture commands no longer target it. Do not run automated tests against the rehearsal database.

Preview the conversion:

```bash
php console/yii project/update --dry-run
```

Verify the displayed database and server, `State: raw legacy`, and the planned conversion and cleanup. Only after the plan succeeds, the backup is verified and writers are stopped, run the interactive update:

```bash
php console/yii project/update
```

Confirm the target and the detected active legacy administrator privately. Expected: `Legacy conversion and migration histories verified.` The conversion includes irreversible cleanup and may partially commit MySQL DDL on failure. Restore the verified raw backup and investigate before retrying; do not mark history manually.

#### 5. Validate the upgraded database

```bash
php console/yii project/update --dry-run
```

Expected: the same target, `State: converted legacy`, zero pending migrations for `migrate`, `rbac-migrate`, `project-migrate` and `project-rbac-migrate`, and `Database is up to date. No changes made.` This inspects the schema, history and pending migrations without creating migration history or applying changes. It is not a substitute for functional testing.

If local application keys still contain `<generated_key>` placeholders, generate them before opening the browser:

```bash
php console/yii app/set-keys
```

If testing legacy applicant documents, configure their private source and follow the [document import audit](console-project.md#legacy-registration-document-import). Database conversion alone does not restore physical files.

#### 6. Test the local application

Keep the application pointed at the converted rehearsal database. Open the [local frontend](http://enrolment.localhost/) and [backend](http://enrolment.localhost/backend/) with controlled test accounts. Verify the home page, authentication and logout, administrator access and ordinary-user restrictions, events, applicants and their details, reference data, registration and document handling, and Excel reports. Exercise create/update/delete only on disposable data. Keep the fixture and any personal information private.

Record the console and screen-test outcomes in the [migration checklist](../../todo/migration.md). Restore the original local database configuration after the rehearsal when appropriate.

#### 7. Proceed to hosting only after local acceptance

Follow [Hosting Existing Installation and Update](../../scripts/README.md#44-hosting-existing-installation-and-update). Rehearse on a private copy of the actual hosting database and verify a restorable backup, including files, before converting the live database. On hosting use the existing database directly; never run `project/clear-db` or `project/import-legacy` there. Verify the final dry-run and application screens before reopening access.

### Migrate the legacy database

The update commands are the same locally and on hosting. In the migration checkout, point `DB_DSN`, `DB_USERNAME`, and `DB_PASSWORD` in `.env` at the intended database and set `DB_TABLE_PREFIX=t_`.

For a raw `tx_` database, use a TCP MySQL DSN and run the commands in an interactive terminal with writers stopped. On hosting, use `YII_ENV=prod` and point `DB_DSN` at the old database to convert it in place. Verify the active legacy administrator when prompted. See [legacy conversion preconditions](console-project.md#one-time-conversion-of-the-known-legacy-source).

For a production checkout, use `composer install --no-dev --prefer-dist --optimize-autoloader`.
The reusable hosting guide documents the NVM-aware Node commands and host-specific tool setup.

**Taskctl**

```bash
taskctl -c scripts/taskctl.project.yaml run project:update:plan
# Review the target and dry-run result before applying.
taskctl -c scripts/taskctl.project.yaml run project:update
taskctl -c scripts/taskctl.project.yaml run project:update:plan
```

**Console**

```bash
composer install --prefer-dist --optimize-autoloader && npm ci && npm run build
php console/yii project/update --dry-run
# Review the target and dry-run result before applying.
php console/yii project/update
php console/yii project/update --dry-run
```

Do not run `app/setup` as part of this sequence. Rebuild assets with
`bash scripts/node.sh npm run build` when using NVM in a non-interactive shell. If the checkout
still has `<generated_key>` placeholders, use the inherited `php console/yii app/set-keys` command
before opening the application.


## Debug toolbar runtime

If the toolbar takes several seconds and returns 404 while the page loads, check for Yii
permission errors in `backend/runtime/debug`. A missing request tag can cause six one-second
retries.

If PHP-FPM runs as `www-data`, grant it access to the Debug runtime directory.

```bash
mkdir -p backend/runtime/debug &&
setfacl -m u:www-data:rwx,g::---,o::--- backend/runtime/debug
```

Keep the Debug IP allowlist and verify that both the backend page and toolbar load. Debug
profiles are local runtime files.

## Shared hosting

Follow [Installation and Deployment — Hosting Installation](../../scripts/README.md#3-hosting-installation)
for host requirements, Taskctl installation, tool setup, `.env`, application installation,
configuration checks, and publication. The hosting guide is the single source for those reusable
procedures.

For an existing or legacy database, complete the backup, rehearsal, update, and application
verification in [Database Updates](#database-updates) before deployment. Never run fixture import
or clear-database operations on hosting. Change the
[Starter Kit default account passwords](../installation.md#default-accounts) before production
access.
