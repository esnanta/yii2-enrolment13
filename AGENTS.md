# Yii 2 Starter Kit

Yii 2 application template with `frontend`, `backend`, `api`, `console` and `storage` apps, a
Docker stack and a Codeception suite. Contributor rules: [CONTRIBUTING.md](CONTRIBUTING.md) and
[docs/development-workflow.md](docs/development-workflow.md).

## Stack
- PHP `^8.4` (CI runs 8.4 and 8.5), Yii `^2.0.55`, MySQL 8.4
- Node 24, webpack 5, LESS
- Codeception 5, Docker Compose v2 (`yiisoftware/yii2-php:8.4-fpm-latest`, Mailpit)

## Commands
- Install: `make install`, then `make build` for the Docker stack, migrations and assets
- Test (all): `make test` (Docker) or `make test-local` (local MySQL). Acceptance suites need
  `docker compose exec console php -S 127.0.0.1:8080 -t /app` running first
- Test (filtered): `docker compose exec console vendor/bin/codecept run -c tests/<app> <suite> [<Test>]`
  (e.g. `-c tests/backend functional LoginCept`). The root `codeception.yml` uses `include:`, so
  `codecept run <app>` fails. Suites share one test database: never run two at once
- Lint: `make lint`; everything a pull request must pass: `make verify`
- Static analysis: none configured
- Assets: `npm run build`, `npm run watch`; all targets: `make help`

## Standards
- PSR-12 and Yii 2 conventions; `.editorconfig` for whitespace. No formatter configured.
- Conventional Commits, enforced by `commitlint.config.js`: lower-case scope, header up to 100
  characters. Follow release-branch signing requirements.
- Branches: `feat/`, `fix/`, `chore/`, `docs/`, `ci/`.
- The version lives in the git tag only. Never add a `version` field to `composer.json` or
  `package.json`.
- `docs/` describes the code: update the page when the behaviour it documents changes.

## Boundaries
- Never: commit `.env`, push directly to `master`, or edit `CHANGELOG.md` outside a release pull request.
- Ask first: adding, removing or upgrading Composer or npm packages; migrations; CI workflows;
  `docker-compose.yml` services.

## Traps
- `docker/php/php-app.ini` is a file bind mount. After replacing the file, run
  `docker compose up -d --force-recreate <service>`. Do not repeat settings the base image
  already sets (listed in the file header).
- Recreating `console` kills the acceptance server (`cURL error 7`). `nginx` resolves upstreams
  once at startup, so recreate it last.
- Codeception 5 suites use `actor:`, not `class_name:`. Acceptance configs must not `require`
  `functional.php`: `ArrayHelper::merge` corrupts the callbacks.
- Yii 2.0.55 `['like', $col, $val, false]` disables escaping, not case sensitivity.
- `shivammathur/cache-extensions` has no `v2` tag; stay on `@v1`.

## Workflow
- Non-trivial changes start with a GitHub issue; the pull request links it.
- Decisions go in `docs/adr/`. Maintainers' local specs live in `specs/<date>-<slug>/`
  (gitignored), see [ADR 0001](docs/adr/0001-agent-workflow.md).


# AGENTS.md — Repository Instructions

**Role: HOW TO WORK.** This document guides coding agents working in this Yii2-based repository. Prefer reusable engineering and framework conventions; keep project-specific requirements in the relevant project documentation. It defines repository-specific instructions, architecture boundaries, workflow expectations, and verification requirements. It does not replace project documentation, functional specifications, or software-design references, and it must not describe unimplemented features as current behavior.

## Read first

Before changing code:

- Read this `AGENTS.md` and any applicable nested `AGENTS.md` before working in a subdirectory. Read `tests/AGENTS.md` for agent-specific testing instructions.
- Read the relevant project documentation, especially `README.md` and related files under `docs/`.
- Read `docs/project/console-project.md` before changing starter-kit, project, or RBAC migrations.
- Read `.agents/se_principle.md` when making design, abstraction, architecture, or refactoring decisions.
- Inspect the existing implementation, dependencies, migrations, and tests related to the task.
- Prefer the existing Yii2 conventions and project structure over introducing new patterns.

`.agents/se_principle.md` contains the repository's software-engineering principles, including how SOLID is balanced with DRY, KISS, YAGNI, and Yii2 MVC. This file does not duplicate those principles; it defines how agents must work in this repository.

## Repository workflow

- Work only on the `dev-template` branch unless explicitly instructed otherwise.
- Verify the target branch before making changes. Integrate dev-template into dev, then dev into master, only with separate owner approval.
- Prefer existing template features and dependencies. Do not introduce Dektrium or Mootensai into the target application. Use the template user, profile, authentication, session, token and RBAC mechanisms. Any Composer or npm package addition, removal, replacement or upgrade requires prior owner approval.
- Preserve existing behavior, starter-kit scripts, bootstrap, configuration hierarchy, and framework conventions. Prefer existing extension points and narrowly scoped configuration over modifying inherited code. Change inherited scripts only when necessary to satisfy a verified requirement or fix a demonstrated defect; explain why less invasive alternatives are insufficient and add regression coverage where practical.
- Prefer small, focused, reversible changes over broad refactors.
- Do not modify unrelated files.
- Preserve existing uncommitted or remote work.
- Prefer coherent implementation batches; split a batch into smaller stages only when its scope or risk warrants it. Keep commits small, focused and independently reviewable.
- Complete and verify each logical change within the batch before proceeding to the next batch.
- Review the diff before committing.
- Stage and commit only files related to the current logical change.
- Use clear, descriptive commit messages in English.
- Do not amend, squash, rewrite, or force-push existing commits without explicit authorization.
- Before changing files or creating commits, inspect the relevant implementation and present a proposed change to the owner: scope, affected files, rationale, risks, and verification plan. Wait for the owner's approval before implementation.
- Approval of the proposed change authorizes implementation, review, commit, and push to `dev-template` within the approved scope. Do not ask for separate push approval for the same change. An explicit instruction to make a specific change also authorizes that change.
- If the required scope materially changes, explain the new proposal and obtain approval before implementing it.
- Push only approved changes to `dev-template`, using a non-force fast-forward update. If verification is blocked by the environment, disclose the limitation and provide the owner with the required verification commands.
- After pushing, verify the remote branch HEAD and provide a local synchronization command before the grouped test commands. Do not assume the owner's checkout is already synchronized.

## Core architecture

- This is a Yii2 advanced-style multi-application repository.
- Application-specific code lives in `frontend/`, `backend/`, `api/`, and `console/`.
- Shared domain and infrastructure code belongs in `common/`.
- File-serving and storage-related runtime code lives in `storage/`.
- Respect the existing Yii2 bootstrap and configuration hierarchy.
- Environment configuration comes from `.env` through the existing Yii2 environment helpers. Prefer `env()` over direct `getenv()` calls in application code.
- Do not introduce parallel configuration mechanisms when the existing Yii2 configuration system is sufficient.

## MVC boundaries

Follow Yii2 MVC conventions and the detailed design guidance in `.agents/se_principle.md`.

### Models

- Canonical cross-application ActiveRecord domain models belong in `common/models/`.
- Keep shared domain rules, validation, relations, query behavior, and entity-owned domain operations close to the canonical model.
- **"Fat Models" does not mean that all logic belongs in ActiveRecord.**
- Do not turn ActiveRecord into a dumping ground for unrelated orchestration, external integrations, infrastructure concerns, or large cross-model workflows.
- Use an appropriate service or Yii component when the responsibility does not naturally belong to one model.
- Search models, form models, API resources, and presentation helpers may adapt canonical models for their application-specific purpose, but must not duplicate the full domain implementation.
- Check existing relations, validators, behaviors, events, query classes, and components before adding duplicate logic.

### Controllers

- Emit user-facing success notifications through the shared controller helper only after successful persistence, transaction completion and expected-version checks. Preserve failure responses and specialized workflow messages; do not emit success for GET forms, rejected requests or rollbacks.

- Keep controllers focused on request/command orchestration.
- Controllers should receive input, load or construct models, invoke model/service/component behavior, and return the appropriate response.
- Keep substantial reusable business rules out of controllers.
- Do not create unnecessary services merely to make controllers artificially small.

### Views

- Keep views presentation-focused.
- Do not perform application database queries in views.
- Do not mutate domain state in views.
- Do not implement business rules or request orchestration in views.
- Prepare required data before rendering.

### Services and components

- Add a service or Yii component only when a responsibility clearly does not belong to one model or controller.
- Typical examples include cross-model orchestration, external-system integration, and substantial reusable operations.
- Do not introduce a generic service or repository layer by default.
- When deciding whether an abstraction is justified, follow `.agents/se_principle.md`.

## Database and migration streams

Keep the starter-kit and project migration streams separate. The approved enrolment migration architecture is planned in [todo/migration.md](todo/migration.md) and the [roadmap](todo/roadmap.md); do not assume its commands are implemented until verified.

- Run the starter-kit setup first:

  ```bash
  php console/yii app/setup
  ```

- Apply project-specific migrations afterward:

  ```bash
  php console/yii project-migrate/up --interactive=0
  php console/yii project-rbac-migrate/up --interactive=0
  ```

- `app/setup` remains responsible for the existing starter-kit setup flow, including writable/executable paths, generated keys, database migrations, and RBAC migrations.
- Starter-kit database migrations remain under `common/migrations/db/`.
- Starter-kit RBAC migrations remain under `common/migrations/rbac/`.
- Preserve `console/controllers/AppController.php` and historical starter-kit migrations unchanged. New project console behavior belongs in project controllers and configuration.
- Project database schema migrations belong under `common/migrations/project/db/` and use `project-migrate`. Optional seed migrations belong under `common/migrations/project/seed/` and use `project-seed-migrate` with independent history; never run project seeds automatically in setup/update. Keep small seed datasets directly in PHP migrations. Required data transformations belong in schema or legacy migrations, not optional seeds.
- The authoritative legacy schema and data fixture is `common/migrations/project/seed/sql/zttrhcuc_psb.sql` (tx_ prefix); target configuration is `DB_TABLE_PREFIX=t_`. Resolve source names explicitly only during legacy conversion; never hardcode target names in regular migrations. Verify collisions and history before renaming.
- Implemented `project/import-legacy` (owner-verified locally) is a separate, interactive dev/test-only fixture import into an explicitly verified empty disposable database. Never invoke it in setup/update or normal seeds; do not log data or credentials. Protect the dump as sensitive data.
- Implemented `project/clear-db` (owner-verified locally) only clears an explicitly confirmed disposable TEST_DB schema; it refuses DB_DSN, never rebuilds or imports automatically, and requires isolated credentials and no concurrent writers. See `docs/project/console-project.md`.
- One-time in-place legacy conversion belongs under `common/migrations/project/legacy/` and uses `project-legacy-migrate` with independent history. Preserve existing data and primary keys; prefer ALTER and RENAME over replacing tables. Never drop legacy tables until dependencies and retention decisions are verified.
- Planned `project/setup` orchestrates project schema and RBAC after `app/setup` on a new installation. Planned `project/update` orchestrates existing-database preflight, legacy conversion and verified baseline where needed, then pending base and project schema/RBAC migrations and validation. Do not call `app/setup` on legacy databases. Stop on any failed step; never baseline unverified effects. Back up and test on a disposable copy before production updates.
- Project RBAC migrations belong under `common/migrations/project/rbac/` and use `project-rbac-migrate` (independent project RBAC history).
- Never mix schema changes and permission changes in the same migration.
- Database migrations extend `yii\db\Migration`, use `safeUp()`/`safeDown()`, Yii schema builders, and reverse dependency order on rollback.
- Use `{{%table_name}}` for all table references, including foreign-key targets and migration history tables. The connection resolves the prefix through `env('DB_TABLE_PREFIX')` from `.env`; never hardcode a physical prefix or concatenate it manually.
- For domain tables with shared audit and soft-delete columns, use a local `auditColumns()` helper when appropriate, following [the yii2-news database reference](https://github.com/esnanta/yii2-news/blob/main/common/migrations/db/m260420_100000_create_news_domain_tables.php). Do not add those columns to unrelated junction tables automatically.
- RBAC migrations extend `common\rbac\Migration`, use `up()`/`down()` and `$this->auth` (configured `authManager`), not direct SQL against RBAC tables. Follow [the yii2-news RBAC reference](https://github.com/esnanta/yii2-news/blob/main/common/migrations/rbac/m260406_090000_init_content_menu_permissions.php).
- Define project permissions using `module.action`, group modules and action sets, check existing permissions and role-child relationships before adding them, and invalidate the auth cache. Resolve roles through `User::ROLE_*`; fail explicitly if required roles are absent. Grant only permissions required by the project; rollback must not remove unrelated permissions or inherited starter-kit roles.
- Do not rewrite historical starter-kit migrations merely to introduce project functionality.
- Use Yii2 migration APIs for table, index, and foreign-key changes.
- Keep migrations incremental and reversible when practical.
- Never use `fresh` on any project migration stream; it would drop the full schema before applying only project migrations.
- For a destructive development reset, follow `docs/project/console-project.md` and rebuild in this order: `migrate/fresh`, `rbac-migrate/up`, then `project-migrate/up`, then `project-rbac-migrate/up`.
- The test database remains a separate target configured through `TEST_DB_*` values.

## Project optimistic locking

- All enrolment domain tables, including project reference and junction tables, must have a non-null integer `verlock` column with database default 0. Apply this only to project domain tables; do not modify starter-kit, RBAC, migration-history or infrastructure tables.
- Use native Yii2 optimistic locking in the shared enrolment model contract; do not add Mootensai dependencies. Treat the submitted version as an expected version, not a user-editable business attribute. Reject missing or malformed versions for versioned HTTP mutations and preserve the original expected version until final persistence. Do not silently replace it with a newly loaded version or automatically retry a stale submission.
- Treat verlock and audit metadata as persistence responsibilities, not business logic. Prefer native instance persistence and existing model extension points; direct writes are permitted when necessary, with explicit atomic version predicate/increment and audit handling. Do not globally override updateAll or introduce duplicate locking behavior. Keep tested persistence implementations intact unless a demonstrated need justifies refactoring.
- Preserve transaction boundaries, locked-state domain validation, history protection, audit and status synchronization. Audit all project write paths, including soft delete/restore, conditional/bulk updates and derived state writes, so successful changes invalidate earlier versions and failed transactions restore both database and object state.
- Keep `verlock` out of normal editable fields, search filters and business displays; render it explicitly as a hidden expected-version field where required. Preserve RBAC, CSRF and input validation. Handle stale conflicts without exposing internal exceptions.
- Update the console project `_gii` generator before previewing regeneration. Regenerate only schema base models after owner review; never overwrite existing extended models, query classes, controllers, views or search models for this revision. Adapt existing files in place, preserving custom behavior. Starter-kit Gii remains unchanged.
- Generated base models are schema-owned; extended models, query classes, search models, controllers and views are application-owned. Console model commands may regenerate base models after a dedicated confirmation and create missing extended, query and search files under separate confirmations. Never overwrite existing extended/query/search models, including search files during explicit CRUD overwrite. Dry runs never write; noninteractive writes are rejected. Review each generated diff before committing.
- Follow [the migration checklist](todo/migration.md) for project-specific scope and progress. Planned behavior is not implemented until verified.

## Testing and verification

- Follow `tests/AGENTS.md` for testing instructions, `.agents/testing_principles.md` for testing design decisions, and `tests/README.md` for runnable commands.
- Runtime verification is performed locally by the repository owner. Provide runnable commands and record the owner's reported results; do not claim unexecuted tests passed.
- Start with the smallest relevant test or command.
- Verify that existing behavior remains intact.
- Do not remove or weaken tests merely to make an implementation pass.
- Use the existing Codeception suites and Yii console commands.
- Run Codeception functional tests with explicit PHP CLI output buffering: `php -d output_buffering=65536 vendor/bin/codecept run -c tests/backend functional` (use the corresponding application suite as needed). PHP CLI defaults to disabled output buffering regardless of `php.ini`; the explicit option avoids session header errors. Do not change global PHP configuration, add shell aliases, or modify application/vendor session behavior solely for this purpose.
- For console or database-related changes, verify command bootstrap first with commands such as:

  ```bash
  php console/yii help
  php console/yii help project-migrate
  php console/yii help project-rbac-migrate
  ```

- Use targeted lint and tests relevant to the current batch. Defer full regression testing to final implementation closeout.
- If verification cannot be completed, state the limitation clearly.
- Always present `git pull --ff-only origin dev-template` in its own shell code block, separate from verification, migration and testing commands. Present all verification commands relevant to the current batch together in one copyable shell code block in execution order: PHP lint, migration when applicable, and targeted tests. Include full regression commands in the final closeout batch only. Keep lint commands compact, one command per line without blank lines between lint commands; combine with related execution commands when practical. Keep destructive operations separately gated by confirmed database targets. Keep the explicit PHP CLI buffering option for functional tests.
- Review the final diff for unintended changes before committing.

## Documentation

- Keep `README.md` focused on project usage and developer onboarding.
- Keep this `AGENTS.md` focused on general repository instructions for coding agents, reusable across similar Yii2 projects. Retain local architecture and safety constraints where needed.
- Keep agent-specific testing instructions in `tests/AGENTS.md`, testing principles in `.agents/testing_principles.md`, and developer-facing testing workflows in `tests/README.md`. Keep domain requirements and roadmap progress in project-specific documentation.
- Keep software-design principles in `.agents/se_principle.md`.
- Update documentation when behavior, configuration, commands, installation flow, or architecture changes.
- Do not document planned or hypothetical functionality as if it already exists.
- Avoid duplicating the same guidance across multiple documents when a clear reference is sufficient.

## Code and commit quality

- Use English for source code, comments, docblocks, tests, and commit messages.
- Follow the existing naming conventions and directory structure.
- Prefer readable code and framework-native solutions.
- Avoid unrelated refactors.
- Keep changes traceable, testable, and reversible.
- Apply the software-engineering principles in `.agents/se_principle.md` when choosing between competing designs.

## Core rule

Work conservatively within the existing Yii2 architecture: understand first, make the smallest necessary change, verify it, and keep design rationale in the appropriate reference document rather than mixing it into repository instructions.
