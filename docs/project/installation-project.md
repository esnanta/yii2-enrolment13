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
taskctl -c taskctl.enrolment.yaml run prepare-local
taskctl -c taskctl.enrolment.yaml run setup-base
taskctl -c taskctl.enrolment.yaml run setup-plan
# Review the target and dry-run result before applying.
taskctl -c taskctl.enrolment.yaml run setup
# If you need seed data
taskctl -c taskctl.enrolment.yaml run seed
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

The `-c` option selects [taskctl.enrolment.yaml](../../taskctl.enrolment.yaml). `run seed` executes the `seed` task defined there, which runs the Yii command shown above and keeps its confirmation prompt.

## Database updates

### Migrate the legacy database

The update commands are the same locally and on hosting. In the migration checkout, point `DB_DSN`, `DB_USERNAME`, and `DB_PASSWORD` in `.env` at the intended database and set `DB_TABLE_PREFIX=t_`.

For a raw `tx_` database, use a TCP MySQL DSN and run the commands in an interactive terminal with writers stopped. On hosting, use `YII_ENV=prod` and point `DB_DSN` at the old database to convert it in place. Verify the active legacy administrator when prompted. See [legacy conversion preconditions](console-project.md#one-time-conversion-of-the-known-legacy-source).

For a production checkout, use `prepare-hosting` instead of `prepare-local`, or add `--no-dev` to `composer install` in the direct sequence.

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

If the checkout still has `<generated_key>` placeholders after conversion, use `taskctl -c taskctl.enrolment.yaml run keys` or `php console/yii app/set-keys` before opening the application.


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

### Hosting database updates

Point the production `.env` at the hosting database and follow [Migrate the legacy database](#migrate-the-legacy-database). Use the same update sequence for a raw `tx_` database and for an existing Enrolment installation. If the old project has an applicant document archive, follow the [archive import procedure](#applicant-documents) before publication.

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
