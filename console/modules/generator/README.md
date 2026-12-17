# Console generator module

This module uses Yii's module registration, console controller map, Gii templates, and the existing
application aliases and database connection. The module does not register anything in the web apps.

## Entry points

```bash
php console/yii generator/model-list
php console/yii code-generator/generator/model-list
php console/yii help code-generator
```

Both routes use the same controller. `generator/...` preserves the original console commands.
`code-generator/generator/...` is the native Yii module route. The module IDs differ because the
application controller map takes precedence over a registered module with the same ID.

## Install in another Yii2 application

1. Copy `console/modules/generator/` to the target project's console directory.
2. Merge the module and controller entries into `console/config/console.php`. Preserve existing
   registrations. If the target already has a `generator` controller entry, replace that mapping
   after checking that the commands you use are available.

   ```php
   'modules' => [
       'code-generator' => console\modules\generator\Module::class,
   ],
   'controllerMap' => [
       'generator' => console\modules\generator\controllers\GeneratorController::class,
   ],
   ```

3. Create `console/config/generator.php` in the destination application using
   [the Enrolment configuration](../../config/generator.php) as a reference. Set the table groups,
   schema-managed fields, string primary keys, allowed CRUD resources and fields, grid columns, and
   version field for the destination. The form CSS class and search timezone can also be configured.
   The CRUD templates submit the version as a top-level field.
4. Verify the existing `@console`, `@base`, `@common`, and `@backend` aliases, Yii Gii development
   dependency, template foundation classes, and the target schema before generation. Use the
   target project's installed database migrations and RBAC rather than copying Enrolment's data
   or migration history.
5. Run `generator/base`, `generator/model-all`, `generator/search-all`, and
   `generator/crud-reference` with `--dry-run` first. Review the plans before any write.

Templates and their rendering classes travel with this directory. File ownership, interactive
confirmation, and overwrite protections remain the same. Add `@generator-preserve` to
an application-owned file to preserve it even when an explicit overwrite option is used. See the
[project console guide](../../../docs/project/console-project.md#project-code-generation) for the Enrolment
commands and scopes.

## Backend CRUD review

Preview one master and one transaction against an isolated, migrated test schema.

```bash
php tests/bin/yii generator/crud course --dry-run --show-code --interactive=0
php tests/bin/yii generator/crud-transaction --tables=applicant_grade --dry-run --show-code --interactive=0
```

Backend web Gii still uses the Starter Kit template. Console CRUD uses Gii's own
`generate()`, `render()` and `CodeFile` with the project template. The console adapter validates
the selected schema and passes the files to the existing preview and ownership checks.
The project template adds permission checks, expected versions and administrative detail writes.

Configure shared foreign keys in `crudReferences` and model overrides in `crudMetadata` in
[generator.php](../../config/generator.php). The generator checks scalar foreign keys against
has-one links. Review unmatched relations manually. Use `dropdown` for bounded lists,
`searchable` for local Select2 and `ajax` with a lookup permission for large lists.
AJAX requires both the resource index permission and the configured permission. It returns
only IDs and labels, with 20 results per page, at most 100 pages and 2–100 search characters.
The controller loads selected labels for editing and redisplay. Review lookup scope and
display fields for each resource before enabling a route.

The grid uses native filters and the Starter Kit ActionColumn with optional permission and
version settings. Extra filters and date ranges appear in a collapsible form. Generated searches eager-load displayed relations. Controllers also request grid relations
when using existing application-owned searches. DetailView uses the application formatter and related labels.
CSS is scoped to generated screens. A port needs the matching ActionColumn options and the
installed Kartik Select2 widget for searchable fields.

## Transaction overwrite

Run the preview against a migrated test schema. Review the controller, six views and search
for each resource. Run the second command interactively only after reviewing the preview.

```bash
php tests/bin/yii generator/crud-transaction --overwrite --dry-run --show-code --interactive=0
php tests/bin/yii generator/crud-transaction --overwrite
```

Use the same `--tables=applicant_grade` on both commands to limit the selection. Each changed
resource has a separate confirmation. Declining any prompt cancels the batch before writing.

- The main Applicant workflow uses `preserveCrud`. Its controller and views stay application-owned,
  including the shared `_form.php` for Create and Update. Both accept biodata and address fields.
  Create allows a name-only draft and an optional event. Update retains the event and submits
  the expected version. Existing search models always remain protected.
  Their filters and sort orders continue to apply, including the existing grade text match.
- The four detail controllers use `Registration::writeAdministrativeDetail()` for writes. The
  templates retain finalized-record restrictions, RBAC checks, POST delete and expected versions.
- A protected controller or view blocks partial replacement of that resource. The only exception
  is a full `--overwrite` of an exact reviewed legacy detail bundle from commit `a5ecb5cb`.
  The configured SHA-256 digest covers the concatenated binary SHA-256 hashes of the controller
  and six views sorted by path. A missing file or changed byte prevents this exception.
  A views-only run also skips a resource if its controller needs updating.
- After the upgrade, the generated controllers and views use normal explicit overwrite rules.
  Add `@generator-preserve` to protect subsequent customizations. Review unexpected
  `preserved` results before proceeding. Never update a digest just to bypass a local change.
