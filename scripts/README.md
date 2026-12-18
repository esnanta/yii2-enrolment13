# Installation and Deployment

Run commands from the repository root. The root `Makefile` and `taskctl.yaml` are inherited from
Yii2 Starter Kit and remain unchanged. `scripts/taskctl.project.yaml` adds project operations;
`scripts/taskctl.hosting.yaml` adds hosting preparation and publication.

## 1. Yii2 Starter Kit Installation

### 1.1 Requirements

Use the versions in the repository [requirements](../README.md#requirements). Local development
uses PHP 8.4+, Composer 2, Node.js/npm 24+, and MySQL 8.4+. Docker Compose v2 is needed only for
the Docker workflow. Hosting-specific requirements are listed in
[Hosting Requirements](#31-hosting-requirements).

### 1.2 Environment Configuration

Create `.env` with the inherited Make target. It creates the file only when missing and preserves
an existing configuration:

```bash
make env
```

Edit `.env` with the local database credentials and application URLs before running setup. Do not
copy `.env.dist` over an existing file. Do not use the inherited Taskctl `start` pipeline to
prepare a project environment; use `make env`.

### 1.3 Install Dependencies

From the repository root, install the Starter Kit dependencies:

```bash
taskctl install
```

Equivalent direct commands:

```bash
composer install
npm ci
```

On a production host, omit Composer development packages:
`composer install --no-dev --prefer-dist --optimize-autoloader`. Run npm through Node.js 24.
When Node comes from NVM, load NVM in an interactive shell before running Taskctl. For
non-interactive shells (including Taskctl subprocesses), wrap the inherited command so its child
tasks inherit the selected Node environment:

```bash
bash scripts/node.sh taskctl install
```

`scripts/node.sh` uses NVM Node 24 when installed and otherwise requires Node.js 24+ on `PATH`.

### 1.4 Application Setup

For a **new, empty database only**, the inherited `local:build` task runs `app/setup` and builds
assets:

```bash
taskctl run local:build
```

Equivalent Console and Bash commands:

```bash
php console/yii app/setup
npm run build
```

On a host using NVM, run the Taskctl command through `scripts/node.sh` as shown above, or load NVM
before invoking it. For Docker, use the inherited `make build` workflow. Do not run `app/setup`
against an existing or legacy database; follow [Existing Installation and Legacy Update](#22-existing-installation-and-legacy-update).

### 1.5 Build Assets

`taskctl run local:build` already builds assets after `app/setup`. To rebuild assets alone, use:

```bash
npm run build
```

The equivalent Bash command on a host using NVM is:

```bash
bash scripts/node.sh npm run build
```

There is deliberately no project or hosting asset-build task: asset compilation belongs to the
Starter Kit's Node/npm toolchain.

## 2. Project Installation

Project tasks call the existing project Console commands; they do not install dependencies, run
Starter Kit setup, generate keys, or build assets. Use Taskctl 1.4.2 and run these tasks from the
repository root.

### 2.1 Fresh Installation

First complete [Yii2 Starter Kit Installation](#1-yii2-starter-kit-installation), including
`make env`, dependency installation, and `app/setup` for the empty database. Then preview project
schema and RBAC changes:

```bash
taskctl -c scripts/taskctl.project.yaml run project:setup:plan
```

Equivalent Console command:

```bash
php console/yii project/setup --dry-run
```

Review the target database and plan. Only then run the interactive project setup:

```bash
taskctl -c scripts/taskctl.project.yaml run project:setup
```

Equivalent Console command:

```bash
php console/yii project/setup
```

Do not run project setup on an existing or legacy database. It preserves the Console
confirmation and applies project schema and RBAC after the Starter Kit baseline.

### 2.2 Existing Installation and Legacy Update

Use this workflow for an existing Enrolment database or the known legacy `tx_` database. Never
run `app/setup`, a fresh installation, or optional seeds against it. Back up the database and
files, verify that the backup can be restored, stop writers, and rehearse against a private copy
before changing production. See [the detailed project update procedure](../docs/project/installation-project.md#database-updates)
for legacy conversion preconditions and recovery.

Preview the update:

```bash
taskctl -c scripts/taskctl.project.yaml run project:update:plan
```

Equivalent Console command:

```bash
php console/yii project/update --dry-run
```

After confirming the target and reviewing the plan, run the interactive update:

```bash
taskctl -c scripts/taskctl.project.yaml run project:update
```

Equivalent Console command (run in an interactive terminal):

```bash
php console/yii project/update
```

Taskctl uses the Linux `script` utility to preserve the interactive prompt. If it is unavailable,
use the Console command directly in a terminal. The update does not import fixture data or run
optional seeds.

For an application release that also needs refreshed dependencies and assets, use the Starter Kit
commands in [Install Dependencies](#13-install-dependencies) and [Build Assets](#15-build-assets)
before the project update. Do not invoke Starter Kit `app/setup` for an existing database.

### 2.3 Optional Seed Data

Project seeds are independent of setup and update, and must be requested explicitly. Review the
seed migrations and target before applying:

```bash
taskctl -c scripts/taskctl.project.yaml run project:seed
```

Equivalent Console command:

```bash
php console/yii project-seed-migrate/up
```

The operation is interactive. Never include it in deployment or an automatic setup/update flow.

### 2.4 Legacy Documents

Set `LEGACY_REGISTRATION_DOCUMENT_PATH` to the private archive directory and run the audit first:

```bash
taskctl -c scripts/taskctl.project.yaml run project:documents:audit
```

Equivalent Console command:

```bash
php console/yii legacy-documents/import
```

Review the target and audit results. To apply the import, use:

```bash
taskctl -c scripts/taskctl.project.yaml run project:documents:import
```

Equivalent Console command:

```bash
php console/yii legacy-documents/import --apply=1
```

This imports verified document matches; it is separate from database conversion and publication.
Keep the archive private and outside public web directories. See
[Legacy registration document import](../docs/project/console-project.md#legacy-registration-document-import)
for supported formats and recovery details.

## 3. Hosting Installation

Hosting tools prepare the account environment; deployment only publishes an already-installed
application. Neither hosting task installs project dependencies or changes the database.

### 3.1 Hosting Requirements

Use a Linux hosting account with PHP CLI and web PHP 8.4+, `intl`, `gd`, `pdo_mysql`, `fileinfo`,
and `zip`; Composer 2; Node.js/npm 24+; Make; Bash; and the standard utilities used by the
publisher. The hosting panel must provide Apache 2.4 with rewrite and symlink support, HTTPS, and
a private database and user. The MySQL client is useful for database administration; the
`script` utility is needed only by the interactive Taskctl project-update wrapper (Console can be
run directly in an interactive terminal). No MySQL/MariaDB compatibility check is performed.

The scripts install account-local tools without root and do not replace system PHP, configure the
database, or edit shell startup files.

### 3.2 Install Taskctl

Install and verify Taskctl separately from Composer, NVM, and Node:

```bash
bash scripts/hosting/install-taskctl.sh
export PATH="$HOME/.local/bin:$PATH"
taskctl --version
```

The script reuses Taskctl 1.4.2 when present, rejects an unexpected version instead of replacing
it, and otherwise verifies the release archive checksum before installing to
`$HOME/.local/bin`. It never uses root. Add the PATH export to the hosting account's login
environment if desired; no shell profile is modified automatically. The equivalent manual
alternative is to install Taskctl 1.4.2 from its official release and verify `taskctl --version`.

### 3.3 Install Hosting Tools

Once Taskctl is available, install/check Composer, NVM, Node.js, npm, and required host tools with:

```bash
taskctl -c scripts/taskctl.hosting.yaml run tools:install
```

Equivalent Bash command:

```bash
bash scripts/hosting/install-tools.sh
```

The script requires PHP 8.4+ and the listed PHP extensions, reuses Composer 2 or installs it under
`$HOME/.local/bin`, installs NVM under `$HOME/.nvm` when missing, and uses NVM to select or install
Node.js 24 and its bundled npm. It checks for Make and reports availability of the MySQL client
and `script`; it does not install system utilities or change system configuration. It is
idempotent and does not replace compliant tools.

Use this in a new shell to expose the account-local tools and NVM:

```bash
export PATH="$HOME/.local/bin:$PATH"
export NVM_DIR="$HOME/.nvm"
. "$NVM_DIR/nvm.sh"
nvm use 24
```

For non-interactive Starter Kit npm tasks, use `bash scripts/node.sh taskctl <arguments...>` so
Taskctl's child commands inherit NVM's Node/npm paths. This supports commands such as
`bash scripts/node.sh taskctl install` and `bash scripts/node.sh taskctl run local:build`.

### 3.4 Check Hosting Tools

Check installed versions and availability independently of the application's `.env`:

```bash
taskctl -c scripts/taskctl.hosting.yaml run tools:check
```

Equivalent Bash command:

```bash
bash scripts/hosting/check-tools.sh
```

The check reports PHP/extensions, Composer, Taskctl, NVM, Node/npm, Make, MySQL client, and
`script`. It fails for missing required runtime tools; the MySQL client and `script` are reported
as optional (the Taskctl wrapper for project updates requires `script`).

### 3.5 Configure Hosting Environment

Keep the private checkout outside the document root, conventionally at
`$HOME/repositories/yii2-enrolment13`. Create the database and a dedicated database user using
the hosting panel. Choose a dedicated HTTPS DocumentRoot, such as
`$HOME/enrolment.example.net` or `$HOME/public_html/enrolment`; do not expose the repository.

Create `.env` without overwriting an existing file:

```bash
make env
```

Set production mode, database credentials, the configured table prefix, and the public URLs.
For a root-domain layout:

```dotenv
YII_ENV=prod
YII_DEBUG=0
LINK_ASSETS=0
DB_TABLE_PREFIX=t_
FRONTEND_HOST_INFO=https://enrolment.example.net
FRONTEND_BASE_URL=
BACKEND_HOST_INFO=https://enrolment.example.net
BACKEND_BASE_URL=/backend
STORAGE_HOST_INFO=https://enrolment.example.net
STORAGE_BASE_URL=/storage
```

Configure `DB_DSN`, `DB_USERNAME`, `DB_PASSWORD`, and all required application keys in the same
file. For a subdirectory DocumentRoot, use matching frontend, backend, and storage base URLs.
Enable HTTPS and Apache rewrite/symlink support in the hosting panel and allow the project's
`.htaccess` rules. Do not place `.env`, `vendor`, runtime, or source files under the public root.

The publisher sets private runtime permissions, restricts `.env`, publishes only the frontend,
backend, and storage web assets, and links `storage/web/source` to private storage. Confirm PHP
can write the required runtime and upload directories before publication. Review
[hosting configuration checks](#37-check-hosting-configuration) before deploying.

### 3.6 Application Installation

After tools and hosting configuration are ready, complete [Yii2 Starter Kit Installation](#1-yii2-starter-kit-installation),
then choose either [Project Fresh Installation](#21-fresh-installation) or
[Existing Installation and Legacy Update](#22-existing-installation-and-legacy-update). These
procedures are not repeated here.

On production, install Composer dependencies without development packages and run the inherited
Console setup only for an empty database. For an existing/legacy database, install dependencies
and build assets as needed, then run `project/update`; do not run `app/setup`.

### 3.7 Check Hosting Configuration

Before fresh installation, verify production settings and database connectivity while generated
application-key placeholders are still allowed:

```bash
taskctl -c scripts/taskctl.hosting.yaml run env:check-install
```

Equivalent Console command:

```bash
php scripts/hosting/check-env.php install
```

Before deployment, verify the same settings and database plus generated keys:

```bash
taskctl -c scripts/taskctl.hosting.yaml run env:check
```

Equivalent Console command:

```bash
php scripts/hosting/check-env.php
```

Neither check changes `.env`, installs dependencies, initializes the application, nor runs
migrations. The deployment check is also run by the publisher.

### 3.8 Deploy Application

Deployment only publishes the installed application. It does not install tools/dependencies,
create `.env`, run `app/setup`, migrate databases, import seeds/documents, or convert legacy data.
After completing the applicable application installation and configuration checks, run:

```bash
taskctl -c scripts/taskctl.hosting.yaml run hosting:deploy
```

Equivalent Bash command:

```bash
bash scripts/hosting/deploy.sh
```

Run as the hosting account from the private checkout at `$HOME/repositories/<repository-name>`.
The publisher checks source files, permissions, routing, symlinks, and the selected public target,
then asks for interactive confirmation before publication. Select a dedicated DocumentRoot;
never select the private repository or a directory containing unrelated public files. Inspect any
failure before retrying.

### 3.9 Verify Application

After deployment, verify HTTPS, frontend and backend access, authentication and authorization,
storage downloads/uploads, and that uploaded files cannot execute as PHP. Confirm generated
application keys, public asset URLs, database connectivity, and that no private source/configuration
files are reachable. Test with controlled accounts and review hosting logs before reopening access.

## 4. Execution Workflows

### 4.1 Local Fresh Installation

```text
make env → Starter Kit dependencies → app/setup and asset build
         → project:setup:plan → project:setup → application verification
```

Run this only against an empty database.

### 4.2 Local Existing Installation and Update

```text
Starter Kit dependencies/assets (without app/setup)
    → verified backup and project:update:plan
    → rehearse on a copy → project:update
    → application verification
```

Never run fresh setup or optional seeds for an update. Use the full
[legacy rehearsal procedure](../docs/project/installation-project.md#manual-local-rehearsal-from-the-legacy-sql-fixture)
when converting the known legacy source.

### 4.3 Hosting Fresh Installation

```text
Install Taskctl → install/check hosting tools → make env and configure production
    → env:check-install → Starter Kit installation → project fresh installation
    → env:check → hosting:deploy → application verification
```

Run `env:check-install` before application/database setup. Only use this workflow for a new,
empty database.

### 4.4 Hosting Existing Installation and Update

```text
Install Taskctl → install/check hosting tools → Starter Kit dependencies/assets (no app/setup)
    → verified database and files backup → project:update:plan
    → rehearse on a copy → project:update
    → env:check → hosting:deploy → application verification
```

Do not run `app/setup`, seeds, fixture imports, or automatic database operations during
deployment. A legacy conversion must be completed and verified before publication.

## 5. Reuse in Other Projects

The root `Makefile` and `taskctl.yaml` belong to Starter Kit; retain them and copy this `scripts/`
directory as a unit. Taskctl installation, PHP/Composer/NVM/Node checks, and the Node environment
wrapper are reusable as-is when the destination project has the same runtime requirements.

Review `scripts/taskctl.project.yaml` and replace/remove tasks whose Console commands do not exist
in the destination project. `scripts/taskctl.hosting.yaml`, `check-env.php`, `deploy.sh`,
`index-template.php`, and `root.htaccess` assume a Yii2 advanced-style app with `frontend`,
`backend`, and `storage`, a private checkout under `$HOME/repositories/<repository-name>`, and
the documented public routing. Adapt the environment invariants in `check-env.php` and routing
or application bootstrap only where the destination differs. Document any project-only operation
in the destination's project installation guide; do not copy Starter Kit behavior into project
tasks or deployment.
