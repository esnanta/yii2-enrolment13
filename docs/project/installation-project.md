# Project installation

Project deployment instructions. For starter-kit dependencies, see [installation.md](../installation.md).

## Database installation and upgrade

1. For a new empty database, initialize the starter kit and review the project setup plan:

   ```bash
   php console/yii app/setup
   php console/yii project/setup --dry-run
   ```

2. After verifying the setup and target, apply the project setup:

   ```bash
   php console/yii project/setup
   ```

3. Optional: apply reference seed data separately:

   ```bash
   php console/yii project-seed-migrate/up
   ```

4. For an existing database, back it up and test `project/update --dry-run` on a disposable copy before applying `project/update`.
5. For a raw `tx_` database, follow the [legacy conversion procedure](console-project.md#one-time-conversion-of-the-known-legacy-source). The guarded fixture import is only for disposable test databases.

See the [README Quickstart](../../README.md#quickstart) and [project console guide](console-project.md) for commands and migration order.

## Local Apache

The [Enrolment virtual host](enrolment-apache.conf) follows the local Yii2 Demographic Apache
setup. It maps the frontend, backend, and storage to their `web` directories, uses the PHP 8.4
FPM socket, and allows local requests.

1. From the repository root, enable the required Apache modules and install the site.

   ```bash
   sudo a2enmod rewrite proxy_fcgi alias &&
   sudo install -m 0644 docs/project/enrolment-apache.conf /etc/apache2/sites-available/enrolment.conf
   ```

2. If the checkout is elsewhere, use `sudoedit /etc/apache2/sites-available/enrolment.conf`
   to set `ENROLMENT_ROOT` to its absolute path. Enable the site and reload Apache.

   ```bash
   sudo a2ensite enrolment.conf &&
   sudo apache2ctl configtest &&
   sudo systemctl reload apache2
   ```

3. Configure `.env` with these local URLs.

   ```dotenv
   FRONTEND_HOST_INFO=http://enrolment.localhost
   FRONTEND_BASE_URL=
   BACKEND_HOST_INFO=http://enrolment.localhost
   BACKEND_BASE_URL=/yii2-enrolment13/backend
   STORAGE_HOST_INFO=http://enrolment.localhost
   STORAGE_BASE_URL=/yii2-enrolment13/storage
   ```

4. Open the [frontend](http://enrolment.localhost/). Sign in through the
   [backend login](http://enrolment.localhost/yii2-enrolment13/backend/sign-in/login).
   The [backend root](http://enrolment.localhost/yii2-enrolment13/backend/) opens the dashboard
   after sign-in. If the site does not load, confirm `enrolment.localhost` resolves locally.

### Debug toolbar runtime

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

### Build and install

1. From the private checkout, install production dependencies and build assets:

   ```bash
   cd "$HOME/repositories/yii2-enrolment13"
   composer install --no-dev --prefer-dist --optimize-autoloader
   npm ci
   npm run build
   php scripts/hosting/check-env.php install
   ```

   The install check allows `<generated_key>` placeholders. Set the three application keys before publication.
2. Follow **Database installation and upgrade** above. Confirm every migration succeeds.
3. Check and publish:

   ```bash
   taskctl -c taskctl.hosting.yaml run check
   taskctl -c taskctl.hosting.yaml run deploy
   ```

   Without Taskctl, run `php scripts/hosting/check-env.php` and `bash scripts/hosting/deploy.sh`.
4. Enter a dedicated DocumentRoot relative to `$HOME`, such as `/enrolment.example.com` or `/public_html/enrolment`. Confirm the target and calculated index depth when prompted.
5. Back up data before updates. Publication is not atomic; inspect failures before retrying. It preserves hosting PHP configuration, certificate challenge directories, runtime assets, uploads, and database contents. Conflicting rewrite rules, unexpected files, and symlinks require review or stop publication. Verify routes, authentication, storage, and upload protection.

## Applicant finalization

1. Applicants can edit drafts during the event registration window. Finalized applications are read-only in both apps.
2. An administrator can select **Cancel finalization** on the backend Applicant detail page to return an application to draft. Its registration number is retained; admission decisions remain separate.
3. Owners of finalized applications can print **Cetak Berkas** and **Cetak Kartu** using the browser's A4 print or Save as PDF. Both views become unavailable if finalization is cancelled.

## Applicant documents

1. Applicants can upload one PDF, JPG, or PNG (up to 5 MB) per document type while the draft is editable. Authorized applicants and staff download files through Yii routes.
2. A portrait is required before finalization. JPEG, PNG, GIF, and WebP images are cropped to 215 × 215 JPEG. New files are stored in `storage/applicant/documents`, outside the web root; preserve this directory across deployments and grant the PHP account read/write access. Set suitable PHP upload and POST limits.
3. Existing files in `backend/runtime/registration-documents` remain available. To move them, copy the existing `registration/` subdirectory into `storage/applicant/documents` and retain filenames.
4. To import an old `backend/web/uploads/document` archive, transfer it to private hosting storage and set `.env` to the directory containing the files:

   ```dotenv
   LEGACY_REGISTRATION_DOCUMENT_PATH=/home/account/private/enrolment/legacy-documents
   ```

5. As the PHP application account, audit the matches:

   ```bash
   php console/yii legacy-documents/import
   ```

6. Verify the database and match counts, then import:

   ```bash
   php console/yii legacy-documents/import --apply=1
   ```

   The import matches exact filenames, validates PDF/JPEG/PNG files, copies privately before updating references, and preserves source files. Resolve duplicate names, missing files, or invalid files against the archive. The command can be rerun after fixing the source. An explicit directory argument overrides the configured path. For TEST_DB, use `php tests/bin/yii`.

## Language

Frontend and backend source messages are in English, with Indonesian message catalogs. Database reference labels and event titles display as entered.
