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

3. Adapt [the project configuration](config/project.php). Set the table groups, schema-managed
   fields, string primary keys, allowed CRUD resources and fields, grid columns, and version field.
   The Enrolment configuration reads the table inventory from its project schema classes. Replace
   those references with the target project's inventory. The configured version field is posted
   as a top-level field by these CRUD templates. Match the destination controller and form when
   the target uses a different form convention.
4. Verify the existing `@console`, `@base`, `@common`, and `@backend` aliases, Yii Gii development
   dependency, template foundation classes, and the target schema before generation. Use the
   target project's installed database migrations and RBAC rather than copying Enrolment's data
   or migration history.
5. Run `generator/base`, `generator/model-all`, `generator/search-all`, and
   `generator/crud-reference` with `--dry-run` first. Review the plans before any write.

Templates and their rendering classes travel with this directory. File ownership, interactive
confirmation, and overwrite protections remain the same. See the
[project console guide](../../../docs/console_project.md#project-code-generation) for the Enrolment
commands and scopes.
