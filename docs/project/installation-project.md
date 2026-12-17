# Project installation

Run the commands from the project checkout unless a step specifies another directory. Choose Taskctl or the direct console workflow, run one command at a time, and stop if a step fails. Taskctl updates need the Linux `script` utility for interactive prompts. Use the console update if it is unavailable. See the [README requirements](../../README.md#requirements) and the [project console guide](console-project.md).

## Local development

### Local checkout and Apache VirtualHost

```bash
git clone --branch dev-template https://github.com/esnanta/yii2-enrolment13.git
cd yii2-enrolment13
test -f .env || cp .env.dist .env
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
BACKEND_BASE_URL=/yii2-enrolment13/backend
STORAGE_HOST_INFO=http://enrolment.localhost
STORAGE_BASE_URL=/yii2-enrolment13/storage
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
| Backend | `/home/user/yii2-enrolment13/backend/web` | `http://enrolment.localhost` | `/yii2-enrolment13/backend` | `http://enrolment.localhost/yii2-enrolment13/backend/` |
| Storage | `/home/user/yii2-enrolment13/storage/web` | `http://enrolment.localhost` | `/yii2-enrolment13/storage` | `http://enrolment.localhost/yii2-enrolment13/storage/` |

Yii uses each app's `HOST_INFO` for the scheme and host and `BASE_URL` for the path prefix. For example, to serve the backend at `http://enrolment.localhost/backend/`, change its Apache `Alias` to `/backend` and set `BACKEND_BASE_URL=/backend`. If you change the hostname, update Apache's `ServerName` and the matching `*_HOST_INFO` values. Keep `FRONTEND_BASE_URL` empty when serving the frontend at the domain root.

### Fresh local installation

**Use Taskctl**

```bash
taskctl -c taskctl.enrolment.yaml run prepare-local
taskctl -c taskctl.enrolment.yaml run setup-base
taskctl -c taskctl.enrolment.yaml run setup-plan
# Review the target and dry-run result before applying.
taskctl -c taskctl.enrolment.yaml run setup
```

**Or use console**

```bash
composer install --prefer-dist --optimize-autoloader && npm ci && npm run build
php console/yii app/setup
php console/yii project/setup --dry-run
# Review the target and dry-run result before applying.
php console/yii project/setup
```

After setup, you can populate empty reference tables by running the optional seed. Choose one command.

```bash
# Taskctl
taskctl -c taskctl.enrolment.yaml run seed

# Direct Yii console equivalent
php console/yii project-seed-migrate/up
```

The `-c` option selects [taskctl.enrolment.yaml](../../taskctl.enrolment.yaml). `run seed` executes the `seed` task defined there, which runs the Yii command shown above and keeps its confirmation prompt.

Change the [default account passwords](../installation.md#default-accounts) before exposing a fresh installation.

### Migrate the legacy database locally

The audited legacy source uses `tx_` tables. Export it and restore it into a separate empty schema. Replace the example hosts, accounts, and schema names. Keep the dump outside the checkout and web root.

```bash
umask 077
mysqldump -h 127.0.0.1 -u backup_user -p --single-transaction --no-tablespaces --set-gtid-purged=OFF enrolment_legacy > "$HOME/enrolment-legacy.sql"
mysql -h 127.0.0.1 -u migration_user -p enrolment_conversion < "$HOME/enrolment-legacy.sql"
```

Set `YII_ENV=dev` or `test` in the conversion checkout. Point `DB_DSN` at the restored schema using a TCP MySQL host, set the matching credentials, and keep `DB_TABLE_PREFIX=t_`. Use the normal console entry point below so it reads the `DB_*` settings. The guarded fixture import is a separate workflow for disposable test databases.

Use one of the update sequences below. Review the target and plan, stop writers on the conversion schema, and verify the active legacy administrator’s ID before answering the prompts. Run the plan again after the conversion. If the database is already converted or initialized, use the same update sequence after taking a backup. See [legacy conversion preconditions](console-project.md#one-time-conversion-of-the-known-legacy-source).

**Taskctl**

```bash
taskctl -c taskctl.enrolment.yaml run prepare-local
taskctl -c taskctl.enrolment.yaml run update-plan
# Review the target and dry-run result before applying.
taskctl -c taskctl.enrolment.yaml run update
taskctl -c taskctl.enrolment.yaml run update-plan
```

**Console**

```bash
composer install --prefer-dist --optimize-autoloader && npm ci && npm run build
php console/yii project/update --dry-run
# Review the target and dry-run result before applying.
php console/yii project/update
php console/yii project/update --dry-run
```

Run the legacy conversion in an interactive terminal. If the local checkout still has `<generated_key>` placeholders after conversion, use `taskctl -c taskctl.enrolment.yaml run keys` or `php console/yii app/set-keys` before opening the application.


#### Debug toolbar runtime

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

1. Use Linux hosting with PHP CLI/web 8.4+, Composer 2, Node.js 24+, Apache 2.4, Bash, and standard Linux utilities. Apache needs rewrite and symlink support. Configure a dedicated DocumentRoot and trusted TLS certificate through the hosting panel; allow `.htaccess` rules. See [Apache documentation](https://httpd.apache.org/docs/2.4/howto/htaccess.html).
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

### Install Taskctl (optional)

1. Download `checksums.txt` and the Linux archive matching the server architecture from the [Taskctl 1.4.2 release](https://github.com/taskctl/taskctl/releases/tag/1.4.2). This example is for `x86_64`:

   ```bash
   mkdir -p "$HOME/.cache/taskctl-1.4.2"
   cd "$HOME/.cache/taskctl-1.4.2"
   curl -fLO https://github.com/taskctl/taskctl/releases/download/1.4.2/checksums.txt
   curl -fLO https://github.com/taskctl/taskctl/releases/download/1.4.2/taskctl_1.4.2_linux_amd64.tar.gz
   grep ' taskctl_1.4.2_linux_amd64.tar.gz$' checksums.txt | sha256sum --check -
   tar -xzf taskctl_1.4.2_linux_amd64.tar.gz
   install -Dm0755 "$HOME/.cache/taskctl-1.4.2/taskctl" "$HOME/.local/bin/taskctl"
   ```

2. For another architecture, substitute its archive name in the download, checksum, and extraction commands. Add `$HOME/.local/bin` to `PATH`; verify with `taskctl --version`.

### Fresh hosting installation

Prepare the private checkout and configure `.env` as shown under [Prepare the host](#prepare-the-host). The install check accepts `<generated_key>` placeholders. Starter Kit setup generates the keys and initializes the empty database.

```bash
mkdir -p "$HOME/repositories"
cd "$HOME/repositories"
git clone --branch dev-template https://github.com/esnanta/yii2-enrolment13.git
cd yii2-enrolment13
test -f .env || cp .env.dist .env
```

**Taskctl**

```bash
taskctl -c taskctl.enrolment.yaml run prepare-hosting
taskctl -c taskctl.hosting.yaml run check-install
taskctl -c taskctl.enrolment.yaml run setup-base
taskctl -c taskctl.enrolment.yaml run setup-plan
# Review the target and dry-run result before applying.
taskctl -c taskctl.enrolment.yaml run setup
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

### Migrate the legacy database to hosting

Convert the raw `tx_` database in a separate `dev` or `test` checkout by following [Migrate the legacy database locally](#migrate-the-legacy-database-locally). Pause writes to the old application before taking the final backup so the export includes the latest records. Export the verified conversion, transfer the dump privately, then restore it into an empty hosting database. The export runs on the conversion host and the restore runs on the hosting account.

```bash
# On the conversion host.
umask 077
mysqldump -h 127.0.0.1 -u migration_user -p --single-transaction --no-tablespaces --set-gtid-purged=OFF enrolment_conversion > "$HOME/enrolment-converted.sql"

# On hosting, once the converted dump has been transferred to the account's home directory.
mysql -h localhost -u hosting_user -p enrolment_hosting < "$HOME/enrolment-converted.sql"
```

Point the production `.env` at the restored database with `YII_ENV=prod` and `DB_TABLE_PREFIX=t_`. Use the update sequence below to verify the migration histories and apply any pending migrations. For an existing Enrolment installation, back up its database and uploads, then use the same sequence on the existing database. Preserve its `.env` and keys. For a checkout that still has `<generated_key>` placeholders, use `taskctl -c taskctl.enrolment.yaml run keys` or `php console/yii app/set-keys` before publication.

```bash
cd "$HOME/repositories/yii2-enrolment13"
git pull --ff-only origin dev-template
```

**Taskctl**

```bash
taskctl -c taskctl.enrolment.yaml run prepare-hosting
taskctl -c taskctl.hosting.yaml run check-install
taskctl -c taskctl.enrolment.yaml run update-plan
# Review the target and dry-run result before applying.
taskctl -c taskctl.enrolment.yaml run update
taskctl -c taskctl.enrolment.yaml run update-plan
```

**Console**

```bash
composer install --no-dev --prefer-dist --optimize-autoloader && npm ci && npm run build
php scripts/hosting/check-env.php install
php console/yii project/update --dry-run
# Review the target and dry-run result before applying.
php console/yii project/update
php console/yii project/update --dry-run
```

If the old project has an applicant document archive, follow the [archive import procedure](#applicant-documents) before publication.

### Publish the application

**Taskctl**

```bash
taskctl -c taskctl.hosting.yaml run check
taskctl -c taskctl.hosting.yaml run deploy
```

**Console**

```bash
php scripts/hosting/check-env.php && bash scripts/hosting/deploy.sh
```

Enter a dedicated DocumentRoot relative to `$HOME`, such as `/enrolment.example.com` or `/public_html/enrolment`. Confirm the target and calculated index depth when prompted. The publisher checks for conflicting rewrite rules, unexpected files, and symlinks. Inspect any failure before retrying. After publication, verify HTTPS, frontend and backend login, storage, and upload protection.

## Applicant finalization

1. Applicants can edit drafts during the event registration window. Finalized applications are read-only in both apps.
2. An administrator can select **Cancel finalization** on the backend Applicant detail page to return an application to draft. Its registration number is retained; admission decisions remain separate.
3. Owners of finalized applications can print **Cetak Berkas** and **Cetak Kartu** using the browser's A4 print or Save as PDF. Both views become unavailable if finalization is cancelled.

## Applicant documents

1. Applicants can upload one PDF, JPG, or PNG (up to 5 MB) per document type while the draft is editable. Authorized applicants and staff download files through Yii routes.
2. A portrait is required before finalization. JPEG, PNG, GIF, and WebP images are cropped to 215 × 215 JPEG. New files are stored in `storage/applicant/documents`, outside the web root; preserve this directory across deployments and grant the PHP account read/write access. Set suitable PHP upload and POST limits.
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

   The import matches exact filenames, validates PDF/JPEG/PNG files, copies privately before updating references, and preserves source files. Resolve duplicate names, missing files, or invalid files against the archive. The command can be rerun after fixing the source. An explicit directory argument overrides the configured path. For TEST_DB, use `php tests/bin/yii`.

## Language

Frontend and backend source messages are in English, with Indonesian message catalogs. Database reference labels and event titles display as entered.
