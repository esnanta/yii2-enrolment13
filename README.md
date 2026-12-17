# Yii2 Enrolment

A Yii2 application for self-service registration, event and applicant management, and Excel reports.

## Requirements

PHP 8.4+, MySQL 8, Composer 2, Node.js 24+, and Apache with rewrite support. The local Apache example uses PHP 8.4 FPM. Taskctl 1.4.2 is optional. The Taskctl update uses the Linux `script` utility for the interactive migration prompt. Use the direct Yii command if it is unavailable.

## Local Development

### Local installation

Clone the project and create an empty MySQL database and user. Configure `.env` with the database connection and `DB_TABLE_PREFIX=t_`. Set `FRONTEND_HOST_INFO`, `BACKEND_HOST_INFO`, and `STORAGE_HOST_INFO` to `http://enrolment.localhost`. Leave `FRONTEND_BASE_URL` empty, and use `/yii2-enrolment13/backend` and `/yii2-enrolment13/storage` for the other base URLs.

Run **Local installation** in the command block. Install the included Apache VirtualHost, then open [http://enrolment.localhost/](http://enrolment.localhost/).

### Local update

Pull the intended revision and rebuild dependencies and assets. Preserve the existing `.env` and keys. Use **Update an existing database** for databases already initialized or converted.

For the audited legacy database with `tx_` tables, use **Convert a legacy database**. Start with a restorable backup and a copy in dev/test. The conversion requires a TCP MySQL DSN and the MySQL client. Review the plan, stop writers on the target, and confirm the active legacy administrator. `project/update` handles schema conversion and RBAC together. [Legacy conversion details](docs/console_project.md#one-time-conversion-of-the-known-legacy-source)

## Hosting Deployment

### First hosting installation

Check out the project in `$HOME/repositories/yii2-enrolment13`. In the hosting panel, create an empty database, configure the HTTPS subdomain, and set a dedicated DocumentRoot. In `.env`, set `YII_ENV=prod`, `YII_DEBUG=0`, `LINK_ASSETS=0`, and `DB_TABLE_PREFIX=t_`. Use the same HTTPS origin for frontend, backend, and storage. Use an empty frontend base URL and `/backend` and `/storage` for the other apps. Run **Hosting installation** and **Hosting publication** below.

For Taskctl, download the archive for your architecture from [release 1.4.2](https://github.com/taskctl/taskctl/releases/tag/1.4.2), verify it against `checksums.txt`, and extract the binary. The direct workflow uses Composer, npm, Yii console, and the Bash publisher.

### Hosting update and migration

For an existing converted database, back up the database and uploads, synchronize the checkout, run the hosting dependency build, then use **Update an existing database** before publication.

For a raw legacy database, pause writes to the old application before taking the final backup. Convert a restored copy in dev/test, then restore the verified converted database into an empty hosting database. Point the production `.env` at it, generate keys if needed, and run **Update an existing database** again before publication. If you have an old applicant document archive, copy it to a directory outside the web root and set `LEGACY_REGISTRATION_DOCUMENT_PATH` before auditing and importing it.

### Commands

Run only the sections you need. For each operation, choose either Taskctl or the direct equivalent.

```bash
# Checkout and configuration. On hosting, clone from $HOME/repositories.
git clone --branch dev-template https://github.com/esnanta/yii2-enrolment13.git
cd yii2-enrolment13
test -f .env || cp .env.dist .env
# Configure .env before running database commands.

# Existing checkout, local or hosting. Then run the matching dependency build below.
git pull --ff-only origin dev-template

# Local installation, Taskctl. For updates, run only prepare-local here.
taskctl -c taskctl.enrolment.yaml run prepare-local
taskctl -c taskctl.enrolment.yaml run setup-base
taskctl -c taskctl.enrolment.yaml run setup-plan
# Review the setup result and dry-run target before applying.
taskctl -c taskctl.enrolment.yaml run setup

# Local installation, direct. For updates, run only the dependency build here.
composer install --prefer-dist --optimize-autoloader && npm ci && npm run build
php console/yii app/setup
php console/yii project/setup --dry-run
# Review the setup result and dry-run target before applying.
php console/yii project/setup

# Local Apache on Debian/Ubuntu, once for either installation method.
sudo a2enmod rewrite proxy_fcgi
sudo install -m 0644 docs/local/enrolment-apache.conf /etc/apache2/sites-available/enrolment.conf
# Use sudoedit /etc/apache2/sites-available/enrolment.conf to adjust ENROLMENT_ROOT if needed.
sudo a2ensite enrolment.conf
sudo apache2ctl configtest && sudo systemctl reload apache2

# Hosting tools, if using Taskctl.
install -Dm0755 /path/to/extracted/taskctl "$HOME/.local/bin/taskctl"
export PATH="$HOME/.local/bin:$PATH"

# Hosting installation, Taskctl. For updates, run only prepare-hosting here.
taskctl -c taskctl.enrolment.yaml run prepare-hosting
taskctl -c taskctl.hosting.yaml run check-install
taskctl -c taskctl.enrolment.yaml run setup-base
taskctl -c taskctl.enrolment.yaml run setup-plan
# Review the setup result and dry-run target before applying.
taskctl -c taskctl.enrolment.yaml run setup

# Hosting installation, direct. For updates, run only the dependency build here.
composer install --no-dev --prefer-dist --optimize-autoloader && npm ci && npm run build
php scripts/hosting/check-env.php install
php console/yii app/setup
php console/yii project/setup --dry-run
# Review the setup result and dry-run target before applying.
php console/yii project/setup

# Optional reference data after a fresh installation, for local or hosting.
# taskctl -c taskctl.enrolment.yaml run seed
# php console/yii project-seed-migrate/up

# Convert a legacy database (dev/test). Back up and restore into a separate empty schema.
# Replace the host, account, and database names. Keep dumps outside the checkout and web root.
umask 077
mysqldump -h 127.0.0.1 -u backup_user -p --single-transaction --no-tablespaces --set-gtid-purged=OFF enrolment_legacy > "$HOME/enrolment-legacy.sql"
mysql -h 127.0.0.1 -u migration_user -p enrolment_conversion < "$HOME/enrolment-legacy.sql"
# Set YII_ENV to dev or test, DB_DSN to the restored schema on a TCP host,
# DB credentials to the migration account, and DB_TABLE_PREFIX to t_.
# Run the update plan and apply it using one of the alternatives below.

# Update an existing database or apply the legacy conversion, Taskctl.
taskctl -c taskctl.enrolment.yaml run update-plan
# Review the target and plan before applying.
taskctl -c taskctl.enrolment.yaml run update
# Repeat after conversion to check the final state.
taskctl -c taskctl.enrolment.yaml run update-plan

# Update an existing database or apply the legacy conversion, direct.
php console/yii project/update --dry-run
# Review the target and plan before applying.
php console/yii project/update
php console/yii project/update --dry-run

# Move a verified conversion to hosting if needed.
# Export from dev/test, transfer the dump privately, then restore it into an empty hosting database.
mysqldump -h 127.0.0.1 -u migration_user -p --single-transaction --no-tablespaces --set-gtid-purged=OFF enrolment_conversion > "$HOME/enrolment-converted.sql"
mysql -h localhost -u hosting_user -p enrolment_hosting < "$HOME/enrolment-converted.sql"
# Point production .env at enrolment_hosting and repeat the update steps above there.

# After legacy conversion, if the deployment still has key placeholders.
taskctl -c taskctl.enrolment.yaml run keys            # or: php console/yii app/set-keys

# Optional legacy documents. Review the audit before importing.
taskctl -c taskctl.enrolment.yaml run documents-audit  # or: php console/yii legacy-documents/import
taskctl -c taskctl.enrolment.yaml run documents-import # or: php console/yii legacy-documents/import --apply=1

# Hosting publication, after successful migration.
taskctl -c taskctl.hosting.yaml run check
taskctl -c taskctl.hosting.yaml run deploy
# Direct alternatives:
# php scripts/hosting/check-env.php
# bash scripts/hosting/deploy.sh
```

After publishing, verify login, storage, and HTTPS. For a fresh installation, change the [default account passwords](docs/installation.md#default-accounts).

## Documentation

### Guides

- [Installation](docs/installation_project.md)
- [Configuration](docs/configuration.md)
- [Components](docs/components.md)
- [Console commands](docs/console_project.md)
- [Testing](docs/testing.md)
- [FAQ](docs/faq.md)

### Project

- [Contributing](CONTRIBUTING.md)
- [Development workflow](docs/development-workflow.md)
- [Changelog](CHANGELOG.md)
- [Upgrading from 4.x](docs/upgrade-5.0.md)
- [Security policy](SECURITY.md)

## Credits and license

Based on [Yii2 Starter Kit](https://github.com/yii-starter-kit/yii2-starter-kit), originally created by [Yevhen Terentiev](https://github.com/trntv). Licensed under [BSD 3-Clause](LICENSE.md).
