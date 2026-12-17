# Yii2 Enrolment

An enrolment application with self-service registration on the frontend and event, applicant, and report management on the backend.

## Installation and updates

Install PHP 8.4+, MySQL 8, Composer 2, and Node.js 24+. Create the database and MySQL account first. Set `.env` to connect to the target database and configure `DB_TABLE_PREFIX=t_`.

- **Local.** Follow the [local Apache guide](docs/local/README.md) and open the frontend at [http://enrolment.localhost/](http://enrolment.localhost/).
- **Shared hosting.** Keep the checkout in `$HOME/repositories/yii2-enrolment13`. Configure an HTTPS subdomain and DocumentRoot through your hosting control panel. Follow the [URL and production setup guide](docs/installation_project.md#shared-hosting). To install Taskctl without sudo, download the archive for your architecture from the [Taskctl 1.4.2 release](https://github.com/taskctl/taskctl/releases/tag/1.4.2), verify its SHA-256 checksum against `checksums.txt`, then extract the binary.
- **Empty database.** Follow section 4A. Review the `app/setup` result and dry run before applying project migrations. Reference seeds are optional.
- **Database with existing data.** Follow section 4B after creating a restorable backup. Test the upgrade on a copy of the database first. Converting `tx_` tables requires a dev/test environment and a MySQL connection over TCP. [Legacy conversion procedure](docs/console_project.md#one-time-conversion-of-the-known-legacy-source)

Run the sections below as needed. Choose **4A or 4B** based on the database state.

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

# 5. Hosting. Run after the installation or update succeeds.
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
