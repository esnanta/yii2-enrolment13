# Project installation

Project-specific deployment instructions. For general starter-kit installation and dependencies, see [installation.md](installation.md).

## Database installation and upgrade

The project-specific commands below are approved design, **not yet implemented or verified**. Follow [Project Console Extensions](console_project.md) and [migration progress](../todo/migration.md) before executing them.

Set the target prefix in the local, untracked `.env`:

```dotenv
DB_TABLE_PREFIX=t_
```

The legacy SQL fixture uses tx_ names. For isolated migration testing, provision an empty disposable development/test database and use the planned `php console/yii project/import-legacy` command after implementation; see [console documentation](console_project.md). Never import the fixture into production. Existing deployments are upgraded in place, with explicit prefix conversion and collision checks.

For a new empty database, retain the default `php console/yii app/setup` workflow, then run `php console/yii project/setup` after implementation. Apply optional reference seeds separately using `php console/yii project-seed-migrate/up` only when needed.

For an existing enrolment database, preserve the database and records in place; do not run `app/setup`. After backing up, testing on a disposable copy and restricting application writes, use the planned `php console/yii project/update`. Confirm successful migration and validate retained records, authentication and permissions before publication. The update does not run optional project seeds or regenerate existing keys.

## Apache on Linux: single-domain development setup

For a local checkout of this project, Apache can expose the three web roots under one
hostname without exposing the repository root. The following example uses PHP 8.4 FPM
and detects the checkout path from the current working directory. Adjust the FPM
socket if your machine uses a different one.

Replace `your_project_name` with your project name (use letters, digits or hyphens,
for example `my-project`); underscores are placeholders only and should not be used
in hostnames. Set the matching URL pairs in the local, untracked `.env`:

```dotenv
FRONTEND_HOST_INFO=http://your_project_name.localhost
FRONTEND_BASE_URL=/your_project_name
BACKEND_HOST_INFO=http://your_project_name.localhost
BACKEND_BASE_URL=/your_project_name/backend
STORAGE_HOST_INFO=http://your_project_name.localhost
STORAGE_BASE_URL=/your_project_name/storage
```

### Local hostname resolution

Check whether the local hostname is already available:

```bash
PROJECT_NAME="your_project_name" # Replace with your actual project name
getent hosts "${PROJECT_NAME}.localhost"
```

If it already resolves to `127.0.0.1` or `::1`, skip the next step.
If there is no result and the hostname is not already in `/etc/hosts`, add it:

```bash
sudo cp /etc/hosts /etc/hosts.bak &&
    echo "127.0.0.1 ${PROJECT_NAME}.localhost" | sudo tee -a /etc/hosts

getent hosts "${PROJECT_NAME}.localhost"
```

If an existing entry has the wrong IP, correct it with `sudoedit /etc/hosts`
instead of adding a duplicate. No Apache restart is needed.

### Apache VirtualHost configuration

On Debian/Ubuntu, run the following commands from the repository root. They back up
an existing VirtualHost file and replace it with the single-domain configuration.
Confirm that any old project VirtualHosts in that file are no longer needed first.

```bash
# Use the PROJECT_NAME set in the hostname resolution step above.
PROJECT_ROOT="$(pwd -P)"
VHOST="/etc/apache2/sites-available/${PROJECT_NAME}.conf"

if [ "$PROJECT_NAME" != 'your_project_name' ] && \
   [[ "$PROJECT_NAME" =~ ^[a-zA-Z0-9]([a-zA-Z0-9-]*[a-zA-Z0-9])?$ ]] && \
   [ -f "$PROJECT_ROOT/frontend/web/index.php" ] && \
   [ -f "$PROJECT_ROOT/backend/web/index.php" ] && \
   [ -d "$PROJECT_ROOT/storage/web" ]; then
    if sudo test -f "$VHOST"; then
        sudo cp -a "$VHOST" "$VHOST.bak.$(date +%Y%m%d-%H%M%S)"
    fi
    sudo tee "$VHOST" > /dev/null <<EOF
<VirtualHost *:80>
    ServerName ${PROJECT_NAME}.localhost
    DocumentRoot "${PROJECT_ROOT}/frontend/web"

    Alias /${PROJECT_NAME}/backend "${PROJECT_ROOT}/backend/web"
    Alias /${PROJECT_NAME}/storage "${PROJECT_ROOT}/storage/web"
    Alias /${PROJECT_NAME} "${PROJECT_ROOT}/frontend/web"

    <Directory "${PROJECT_ROOT}/frontend/web">
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    <Directory "${PROJECT_ROOT}/backend/web">
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    <Directory "${PROJECT_ROOT}/storage/web">
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    DirectoryIndex index.php
    RedirectMatch 302 "^/$" "/${PROJECT_NAME}/"

    <FilesMatch \\.php$>
        SetHandler "proxy:unix:/run/php/php8.4-fpm.sock|fcgi://localhost"
    </FilesMatch>

    ErrorLog \${APACHE_LOG_DIR}/${PROJECT_NAME}-error.log
    CustomLog \${APACHE_LOG_DIR}/${PROJECT_NAME}-access.log combined
</VirtualHost>
EOF
else
    echo 'Set a valid PROJECT_NAME and run from the project repository root.' >&2
fi
```

Keep the more specific backend and storage aliases before the frontend alias. Preserve
the existing application-level `.htaccess` files. This example does not configure the API.

```bash
sudo a2enmod alias dir rewrite proxy proxy_fcgi
sudo a2ensite "${PROJECT_NAME}.conf"
sudo apachectl configtest && sudo systemctl reload apache2 && sudo apachectl -S
```

Only reload after a successful configuration test. Back up existing site configuration
before editing; remove superseded project VirtualHosts only after confirming that
nothing depends on them. Do not change unrelated sites. Check that PHP-FPM is running
and that Apache has the required filesystem permissions.

The expected frontend URL is `http://your_project_name.localhost/your_project_name/`.
With this mapping, Yii should detect these values automatically (substitute your actual project name):

| Yii value | Expected value |
| --- | --- |
| Request base URL | `/your_project_name` |
| Request script URL | `/your_project_name/index.php` |
| URL manager base URL | `/your_project_name` |
| Home URL | `/your_project_name/` |
| Generated dashboard URL | `/your_project_name/site/index` |

Verify the frontend, backend, a known storage file, login/logout redirects and asset
loading after deployment. The frontend URL mapping has been confirmed on a local
Apache installation; backend, storage and authentication retesting remain separate
checks.

**Security:** This HTTP example is for local development, not a production security
configuration. Ensure no other/default VirtualHost exposes the repository or its
parent directory. Restrict executable PHP in writable upload directories, disable
directory listings, and configure HTTPS and production security separately before
public deployment.

## Shared hosting

Use a Linux hosting account with PHP CLI and web 8.4+, Apache 2.4 with rewrite
and symlink support, Bash and standard Linux utilities. Apache must permit the
deployed .htaccess directives, including Options, SetHandler and Require.

Keep the private checkout at `$HOME/repositories/yii2-enrolment13`. The deployment
prompts for a dedicated public directory relative to HOME. It supports a subdomain root or a subdirectory below public_html and refreshes a compatible existing target. The API is not published.

Follow the [README hosting installation steps](../README.md#first-hosting-installation).

### Installing hosting tools

Run the CLI bootstrap as the hosting account, without sudo:

```bash
cd "$HOME/repositories/yii2-enrolment13"
bash scripts/hosting/install-tools.sh
export PATH="$HOME/.local/bin:$PATH"
```

The script requires PHP CLI 8.4+, the basic PHP extensions, Bash, curl, tar and standard Linux utilities. It installs
Composer 2 and Taskctl 1.4.2 into `$HOME/.local/bin`, verifies the Composer installer SHA-384
and Taskctl release SHA-256 checksums, and preserves existing executable tools. Taskctl
is pinned to the upstream release with published checksums; automatic installation supports
Linux amd64, 386, armv6 and armv7. Other architectures require manual installation or the
Bash workflow. An incompatible existing Composer must be resolved manually.

If Node.js 24+ or working npm is unavailable, the bootstrap installs Node.js 24.23.0
and bundled npm from the official checksummed Linux x64/arm64 distribution into a
versioned directory under `$HOME/.local`, linking node, npm and npx into `.local/bin`.
Existing system tools are untouched. The official binary requires a compatible Linux
runtime (glibc 2.28+); use the hosting provider's Node selector if it cannot run.
Existing conflicting user-local tools are not overwritten.

The script does not modify shell startup files. Add the export line to the appropriate
login profile (for example ~/.bash_profile or ~/.profile) if needed. Taskctl remains optional;
if using Bash only, Composer can be installed independently following the
[official Composer instructions](https://getcomposer.org/download/). See also
[Taskctl releases](https://github.com/taskctl/taskctl/releases).

Check PHP, Composer, Node.js, npm and Taskctl (if used) before proceeding.
The script does not install PHP, MySQL or Apache, or modify application files. The
hosting provider must supply the PHP extensions, database and web server. Composer
checks the full dependency platform requirements during application preparation.

### Initial installation

Follow the [README steps](../README.md#first-hosting-installation): create the database
manually, configure production .env, install dependencies, initialize the application,
then publish. Use the database installation or upgrade workflow above as appropriate; never run initial setup against a populated legacy database. Validate the database connection with `php scripts/hosting/check-env.php install`
before setup. The inherited app/setup does not propagate every child exit status;
confirm all migrations succeeded before publishing.

### Publication

```bash
taskctl -c taskctl.hosting.yaml deploy
```

Without Taskctl, run `bash scripts/hosting/deploy.sh`.

Enter a dedicated DocumentRoot relative to HOME, such as `/enrolment.example.com`
or `/public_html/enrolment`. Confirm the target and calculated index depth.
The interactive Taskctl task runs the Yii2 News-style phases in one Bash process to
keep the target consistent: prepare, permissions, publish, replace indexes and link storage.
Set public base URLs in `.env` independently of the filesystem path. For a dedicated
HTTPS subdomain with the frontend at the domain root, configure the following in the
local, untracked `.env` (replace the example hostname with the deployment hostname):

```dotenv
# Urls
# ----
FRONTEND_HOST_INFO=https://demographic.daraspace.com
FRONTEND_BASE_URL=
BACKEND_HOST_INFO=https://demographic.daraspace.com
BACKEND_BASE_URL=/backend
STORAGE_HOST_INFO=https://demographic.daraspace.com
STORAGE_BASE_URL=/storage
```

The frontend base URL is intentionally empty, not `/`. The backend and storage
are published under `/backend` and `/storage` on the same HTTPS hostname. For a
subdirectory deployment, adjust all three base URLs to match the public URL prefix. Existing hosting
PHP configuration and certificate challenge directories are preserved; conflicting
custom rewrite rules require manual review. Cleanup is scoped to managed static directories.
Host-generated regular error_log files at web roots are preserved and blocked from HTTP
access by the published root .htaccess. Yii-generated assets, uploads, database and .env
contents are preserved. Unexpected entries or conflicting symlinks stop publication.
No dependency installation, asset build or migration runs.

Back up data and restrict access before updates. Publication is not atomic; inspect
failures before retrying. Verify routes, authentication, storage and upload protection.

## Applicant finalization

The frontend shows completion percentages before finalization. A finalized application stays
read-only in both apps. Biodata, the portrait, previous schools, family, documents, and grades
can be changed again after an administrator selects **Cancel finalization** on the backend
Applicant detail page. The application returns to draft and keeps its registration number.
Self-service edits still follow the existing event registration window. Admission decisions
remain a separate administrator workflow.

The registration detail page offers **Cetak Berkas** and **Cetak Kartu** to the owner of a
finalized application. Both open an A4 layout for the browser's Print or Save as PDF action.
The packet includes biodata, previous schools, family, grades, a document list, and signature
spaces. The card includes the registration number, participant identity, available portrait,
school and NISN, and a space for supervisor verification. Both use the application office
and event for the heading when available. Cancelling finalization removes access to both
print views.

## Applicant documents

Frontend registration and backend administration use English source messages with Indonesian message catalogs.
Reference labels and event titles stored in the database are displayed as entered and are not translated automatically.

Frontend registration accepts one PDF, JPG, or PNG up to 5 MB per document type while the draft is editable. Yii serves each file through an authorized download route for the applicant or staff with `applicantDocument.view`.

For self-service registration, an Applicant must upload a portrait before finalization.
JPEG, PNG, GIF, and WebP inputs are validated and cropped to a 215 × 215 JPEG using the
same image-processing approach as profile avatars. The portrait is stored with the
application's other protected files and shown to the applicant and administrators.

Frontend, backend and console use `storage/applicant/documents` for new files.
Create this directory with read and write access for the PHP application account and retain
it across deployments. The File module uses `STORAGE_BASE_URL` for public files under
`storage/web/source`. Keep the registration directory outside the web root so that
downloads go through the application authorization checks.

Existing managed files in `backend/runtime/registration-documents` remain available through
the same download routes. A deployment that used a different private directory can copy its
existing `registration/` subdirectory into `storage/applicant/documents` while
retaining the stored filenames. The PHP upload and POST limits must accommodate a 5 MB file
with multipart form overhead.

On hosting, transfer the old site's `backend/web/uploads/document` archive manually to a private staging directory. Keep the original file names and point `LEGACY_REGISTRATION_DOCUMENT_PATH` at the directory containing the files, rather than the parent of the extracted archive. For example, add these settings on the new hosting account.

```dotenv
LEGACY_REGISTRATION_DOCUMENT_PATH=/home/account/private/enrolment/legacy-documents
```

Once the files are on hosting, run the audit there and verify the database name and number of matches before applying the import.

```bash
php console/yii legacy-documents/import
php console/yii legacy-documents/import --apply=1
```

Run the import as the PHP application account, or arrange equivalent access to the private storage directory. The command matches `applicant_document.file_name` to an exact filename in the archive, validates PDF/JPEG/PNG content, and updates the reference after the private copy succeeds. It preserves the source files and reports aggregate counts. Duplicate names shared by different applicants, missing files and invalid files need reconciliation against the original archive. The command can be rerun after the source is completed. An explicit directory argument overrides the configured source. On TEST_DB, use `php tests/bin/yii` in place of `php console/yii`.
