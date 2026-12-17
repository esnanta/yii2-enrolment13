# Project installation

Project-specific deployment instructions. For general starter-kit installation and dependencies, see [installation.md](installation.md).

## Database installation and upgrade

Use `DB_TABLE_PREFIX=t_` in the private application configuration. See the
[README command sequence](../README.md#instalasi-dan-update) and the
[project console guide](console_project.md) for the correct migration order.

For a new empty database, run `app/setup` first, check that all Starter Kit steps
succeeded, then review `project/setup --dry-run` and apply `project/setup`.
Run the optional reference seed separately when needed.

For an existing application database, back it up and test `project/update --dry-run`
on a disposable copy. Review the plan before applying `project/update`. A raw
`tx_` database follows the [one-time conversion procedure](console_project.md#one-time-conversion-of-the-known-legacy-source).
The guarded fixture import is for disposable test databases.

## Apache on Linux for local development

Use the [local Apache virtual host](local/README.md) and open the frontend at
[http://enrolment.localhost/](http://enrolment.localhost/). Set the frontend host
to `http://enrolment.localhost` and leave its base URL empty. The example
virtual host serves the backend and storage through the aliases shown in that
guide.

## Shared hosting

Use a Linux hosting account with PHP CLI and web 8.4+, Apache 2.4 with rewrite
and symlink support, Bash and standard Linux utilities. Set the subdomain's
DocumentRoot and install a trusted TLS certificate through the hosting panel.
Allow Apache to honor the published rewrite rules, directory options, handler
directives and access controls. See the [Apache .htaccess guide](https://httpd.apache.org/docs/2.4/howto/htaccess.html).

Keep the private checkout at `$HOME/repositories/yii2-enrolment13`. The deployment
prompts for a dedicated public directory relative to HOME. It supports a subdomain root or a subdirectory below public_html and refreshes a compatible existing target. The API is not published.

### Preparing the private checkout

Use Composer 2 and Node.js 24 with npm in the hosting account. Taskctl 1.4.2
is optional. Use the hosting provider's tools or install them in the account
with the [Composer instructions](https://getcomposer.org/download/) and
[Taskctl 1.4.2 release](https://github.com/taskctl/taskctl/releases/tag/1.4.2).
Choose the Linux archive for your architecture, verify its SHA-256 against
`checksums.txt`, and install the extracted executable in `$HOME/.local/bin`.
See the [README command sequence](../README.md#instalasi-dan-update).

Configure production `.env` in the private checkout. Set `YII_ENV=prod`,
`YII_DEBUG=0`, `LINK_ASSETS=0`, and `DB_TABLE_PREFIX=t_`. Create the MySQL
database and account in the hosting panel and configure `DB_DSN` with the
database name. Build application dependencies and assets before publication.

```bash
cd "$HOME/repositories/yii2-enrolment13"
composer install --no-dev --prefer-dist --optimize-autoloader
npm ci
npm run build
php scripts/hosting/check-env.php install
```

The install check accepts `<generated_key>` placeholders for the three application
keys. Use the database installation or upgrade workflow above as appropriate.
Confirm all migrations succeeded before publishing. The publication check requires
generated keys and verifies the selected database with a read-only query.

### Publication

```bash
taskctl -c taskctl.hosting.yaml run check
taskctl -c taskctl.hosting.yaml run deploy
```

Without Taskctl, run `bash scripts/hosting/deploy.sh`.

Enter a dedicated DocumentRoot relative to HOME, such as `/enrolment.example.com`
or `/public_html/enrolment`. Confirm the target and calculated index depth.
The interactive Taskctl task follows the Yii2 Demografi workflow. It validates
the target and configuration before publishing static files, hosting entry points,
and the storage link.
Set public base URLs in `.env` independently of the filesystem path. For a dedicated
HTTPS subdomain with the frontend at the domain root, configure the following in the
local, untracked `.env` (replace the example hostname with the deployment hostname):

```dotenv
# Urls
# ----
FRONTEND_HOST_INFO=https://enrolment.example.net
FRONTEND_BASE_URL=
BACKEND_HOST_INFO=https://enrolment.example.net
BACKEND_BASE_URL=/backend
STORAGE_HOST_INFO=https://enrolment.example.net
STORAGE_BASE_URL=/storage
```

The frontend base URL is intentionally empty, not `/`. The backend and storage
are published under `/backend` and `/storage` on the same HTTPS hostname. For a
subdirectory deployment, adjust all three base URLs to match the public URL prefix. Existing hosting
PHP configuration and certificate challenge directories are preserved; conflicting
custom rewrite rules require manual review. Cleanup is scoped to managed static directories.
Host-generated `error_log` files and PHP settings are preserved and blocked from
public requests. Runtime assets, uploads and database contents stay in place.
Unexpected entries or conflicting symlinks stop publication. Dependency
installation, asset builds and migrations are separate commands.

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
