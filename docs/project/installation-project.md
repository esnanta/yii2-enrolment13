# Project installation

This guide extends the [Starter Kit installation workflow](../installation.md). Use its existing Makefile targets for shared operations, including `make env` to create `.env` only when missing. Run the commands from the project checkout unless a step specifies another directory. Choose Taskctl or the direct console workflow, run one command at a time, and stop if a step fails. Taskctl updates need the Linux `script` utility for interactive prompts. Use the console update if it is unavailable. See the [README requirements](../../README.md#requirements) and the [project console guide](console-project.md).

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

**Use Taskctl**

```bash
taskctl -c scripts/taskctl.project.yaml run install:local
taskctl -c scripts/taskctl.project.yaml run build:assets
taskctl -c scripts/taskctl.project.yaml run app:setup
taskctl -c scripts/taskctl.project.yaml run project:setup:plan
# Review the target and dry-run result before applying.
taskctl -c scripts/taskctl.project.yaml run project:setup
# If you need seed data
taskctl -c scripts/taskctl.project.yaml run project:seed
```

**Or use console**

```bash
composer install --prefer-dist --optimize-autoloader && npm ci && npm run build
php console/yii app/setup
php console/yii project/setup --dry-run
# Review the target and dry-run result before applying.
php console/yii project/setup
# If you need seed data
php console/yii project-seed-migrate/up
```

The `-c` option selects [scripts/taskctl.project.yaml](../../scripts/taskctl.project.yaml). `run project:seed` executes the `project:seed` task defined there, which runs the Yii command shown above and keeps its confirmation prompt.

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

Follow [Hosting database updates](#hosting-database-updates). Rehearse on a private copy of the actual hosting database and verify a restorable backup, including files, before converting the live database. On hosting use the existing database directly; never run `project/clear-db` or `project/import-legacy` there. Verify the final dry-run and application screens before reopening access.

### Migrate the legacy database

The update commands are the same locally and on hosting. In the migration checkout, point `DB_DSN`, `DB_USERNAME`, and `DB_PASSWORD` in `.env` at the intended database and set `DB_TABLE_PREFIX=t_`.

For a raw `tx_` database, use a TCP MySQL DSN and run the commands in an interactive terminal with writers stopped. On hosting, use `YII_ENV=prod` and point `DB_DSN` at the old database to convert it in place. Verify the active legacy administrator when prompted. See [legacy conversion preconditions](console-project.md#one-time-conversion-of-the-known-legacy-source).

For a production checkout, use `install:hosting` instead of `install:local`, or add `--no-dev` to `composer install` in the direct sequence.

**Taskctl**

```bash
taskctl -c scripts/taskctl.project.yaml run install:local
taskctl -c scripts/taskctl.project.yaml run build:assets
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

If the checkout still has `<generated_key>` placeholders after conversion, use `taskctl -c scripts/taskctl.project.yaml run app:keys` or `php console/yii app/set-keys` before opening the application.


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

### Prepare the host

1. Use Linux hosting with PHP CLI/web 8.4+, Composer 2, Node.js 24+, Apache 2.4, Bash, make, and standard Linux utilities. Apache needs rewrite and symlink support. Configure a dedicated DocumentRoot and trusted TLS certificate through the hosting panel; allow `.htaccess` rules. See [Apache documentation](https://httpd.apache.org/docs/2.4/howto/htaccess.html).
2. Keep the private checkout at `$HOME/repositories/yii2-enrolment13`. The publisher prompts for a public directory relative to `$HOME`; it supports a subdomain root or a subdirectory under `public_html`. The API is not published.
3. Create the production database and account. Configure `.env` with `DB_DSN`, `DB_TABLE_PREFIX=t_`, `YII_ENV=prod`, `YII_DEBUG=0`, and `LINK_ASSETS=0`.
4. Set the public URLs for a root-domain deployment:

   ```dotenv
   FRONTEND_HOST_INFO=https://enrolment.example.net
   FRONTEND_BASE_URL=
   BACKEND_HOST_INFO=https://enrolment.example.net
   BACKEND_BASE_URL=/backend
   STORAGE_HOST_INFO=https://enrolment.example.net
   STORAGE_BASE_URL=/storage
   ```

   The frontend base URL must be empty, not `/`. For a subdirectory deployment, adjust each base URL to that public path.

### Install hosting tools

After checking out the project, follow [Hosting tools](../../scripts/README.md#hosting-tools) to install Composer, Taskctl, NVM and Node.js 24 without root. Select PHP CLI/web 8.4+ in the hosting panel first. The bootstrap does not edit shell profiles or configure the database.

### Fresh hosting installation

Prepare the private checkout, install hosting tools, and configure `.env` as shown under [Prepare the host](#prepare-the-host). The install check accepts `<generated_key>` placeholders. Starter Kit setup generates the keys and initializes the empty database.

```bash
mkdir -p "$HOME/repositories"
cd "$HOME/repositories"
git clone --branch dev-template https://github.com/esnanta/yii2-enrolment13.git
cd yii2-enrolment13
bash scripts/hosting/install-tools.sh
export PATH="$HOME/.local/bin:$PATH"
make env
```

Edit `.env` before continuing. For the direct console workflow, load NVM with `. "$HOME/.nvm/nvm.sh"` and `nvm use 24` first.

**Taskctl**

```bash
taskctl -c scripts/taskctl.project.yaml run install:hosting
taskctl -c scripts/taskctl.project.yaml run build:assets
taskctl -c scripts/taskctl.project.yaml run env:check-install
taskctl -c scripts/taskctl.project.yaml run app:setup
taskctl -c scripts/taskctl.project.yaml run project:setup:plan
# Review the target and dry-run result before applying.
taskctl -c scripts/taskctl.project.yaml run project:setup
```

**Console**

```bash
composer install --no-dev --prefer-dist --optimize-autoloader && npm ci && npm run build
php scripts/hosting/check-env.php install
php console/yii app/setup
php console/yii project/setup --dry-run
# Review the target and dry-run result before applying.
php console/yii project/setup
```

Confirm the migrations succeeded, change the [default account passwords](../installation.md#default-accounts), then [publish the application](#publish-the-application).

### Hosting database updates

After successful local acceptance and a rehearsal on a private copy of the actual hosting database, stop writers and verify a restorable database and files backup. Do not clear or import the fixture on hosting. Point the production `.env` at the hosting database and follow [Migrate the legacy database](#migrate-the-legacy-database). Use the same update sequence for a raw `tx_` database and for an existing Enrolment installation. If the old project has an applicant document archive, follow the [archive import procedure](console-project.md#legacy-registration-document-import) before publication.

### Publish the application

**Taskctl**

```bash
taskctl -c scripts/taskctl.project.yaml run env:check
taskctl -c scripts/taskctl.project.yaml run hosting:deploy
```

**Console**

```bash
php scripts/hosting/check-env.php && bash scripts/hosting/deploy.sh
```

Enter a dedicated DocumentRoot relative to `$HOME`, such as `/enrolment.example.com` or `/public_html/enrolment`. Confirm the target and calculated index depth when prompted. The publisher checks for conflicting rewrite rules, unexpected files, and symlinks. Inspect any failure before retrying. After publication, verify HTTPS, frontend and backend login, storage, and upload protection.
