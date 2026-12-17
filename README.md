# Yii2 Enrolment

An enrolment application with self-service registration on the frontend and event, applicant, and report management on the backend.

## Installation and updates

Requires PHP 8.4+, MySQL 8, Composer 2, and Node.js 24+. Create the database and its MySQL user, then set the connection and `DB_TABLE_PREFIX=t_` in `.env`.

### Local installation

On Debian or Ubuntu with Apache and PHP 8.4 FPM, set all three app origins to `http://enrolment.localhost`. Leave `FRONTEND_BASE_URL` empty and use `/yii2-enrolment13/backend` and `/yii2-enrolment13/storage` for backend and storage. Step 5 installs the VirtualHost. Open [http://enrolment.localhost/](http://enrolment.localhost/).

### Shared hosting

Keep the checkout in `$HOME/repositories/yii2-enrolment13` and configure the HTTPS subdomain and DocumentRoot in the hosting panel. Use that origin for all three apps, with base URLs of empty, `/backend`, and `/storage`, respectively. Set `YII_ENV=prod`, `YII_DEBUG=0`, and `LINK_ASSETS=0`. For step 3, download [Taskctl 1.4.2](https://github.com/taskctl/taskctl/releases/tag/1.4.2), verify the archive against `checksums.txt`, and extract the binary.

### Database migration

Use **4A** for an empty database or **4B** for an existing installation. For an upgrade, create a restorable backup and test the migration on a copy first. Raw `tx_` databases follow the [legacy conversion procedure](docs/console_project.md#one-time-conversion-of-the-known-legacy-source).

Run the steps for your environment.

```bash
# 1. Get the code. On hosting, run git clone from the $HOME/repositories directory.
git clone --branch dev-template https://github.com/esnanta/yii2-enrolment13.git
cd yii2-enrolment13
# For an existing checkout, synchronize the code with git pull --ff-only.
test -f .env || cp .env.dist .env
# Configure .env before running database commands.

# 2. Install dependencies and build assets. On hosting, add --no-dev to composer install.
composer install --prefer-dist --optimize-autoloader
npm ci
npm run build

# 3. Hosting. Replace the source path with the location of the extracted Taskctl binary.
install -Dm0755 /path/to/extracted/taskctl "$HOME/.local/bin/taskctl"
export PATH="$HOME/.local/bin:$PATH"
taskctl --version
taskctl -c taskctl.hosting.yaml run check-install

# 4A. New installation, only on an empty database.
php console/yii app/setup
php console/yii project/setup --dry-run
# Apply after reviewing the setup result and dry-run target.
php console/yii project/setup
# Optional: php console/yii project-seed-migrate/up

# 4B. Update a database that already contains data.
php console/yii project/update --dry-run
# Apply after reviewing the target and migration plan.
php console/yii project/update

# 5. Local installation. Configure Apache once from the checkout.
sudo a2enmod rewrite proxy_fcgi
sudo install -m 0644 docs/local/enrolment-apache.conf /etc/apache2/sites-available/enrolment.conf
# If needed, use sudoedit on the installed file and set ENROLMENT_ROOT to this checkout's absolute path.
sudo a2ensite enrolment.conf
sudo apache2ctl configtest && sudo systemctl reload apache2

# 6. Hosting. Run after the installation or update succeeds.
taskctl -c taskctl.hosting.yaml run check
taskctl -c taskctl.hosting.yaml run deploy
```

For a new installation, change the [default account passwords](docs/installation.md#default-accounts) before going live.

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

## Credits

This project is based on the [Yii2 Starter Kit](https://github.com/yii-starter-kit/yii2-starter-kit), originally created by [Yevhen Terentiev](https://github.com/trntv). Licensed under the [BSD 3-Clause License](LICENSE.md).
