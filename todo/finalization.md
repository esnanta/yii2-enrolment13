# Finalization checklist

See [roadmap](roadmap.md). Planned work is not implemented until verified. Each batch requires approved scope, focused diff review and recorded local verification.

## Batch 36 — Audit unused legacy source
- [x] Identify tracked Visual Studio workspace files and review legacy modules, migration tools, and dependencies.
- [x] Approve cleanup of Visual Studio workspace files only.

## Batch 37 — Clean up dependencies and code
- [x] Stop tracking `.vs/` and ignore it at the repository root. Keep the local workspace files.
- [x] Verify that Git no longer tracks the 12 files and that the local files still exist.
- [ ] Review Composer changes in a separate batch.

## Batch 38 — Fresh installation verification
- [x] Verify a fresh `yii2_enrolment_test` schema on an isolated MySQL 8.0.46 instance through a Unix socket, using a separate copy of the application with synthetic configuration. The initial `project/setup --dry-run` refused the empty schema and left it empty.
- [x] Run `app/setup` to create the 23 Starter Kit tables. Then verify that `project/setup --dry-run` reports four project schema migrations and two project RBAC migrations, with no table changes.
- [x] Run `project/setup` with one confirmation. Verify 44 installed tables, migration histories of 16/3/4/2 versions, 19 project `verlock` columns, the three Starter Kit roles, and representative administrator permission grants. No applicants, optional seed history, or legacy tables were created.
- [x] Verify that `project/update --dry-run` and a subsequent `project/update` report no pending migrations. A repeat `project/setup --dry-run` correctly rejects the initialized schema.

## Batch 39 — Existing database upgrade verification
- [x] Import the pinned fixture into an empty disposable `yii2_enrolment_test` on an isolated MySQL 8.0.46 instance bound to loopback. Verify 38 source tables and 39 foreign keys. The raw `project/update --dry-run` leaves the table inventory and sampled data signatures unchanged.
- [x] Run `project/update` through both confirmations, all eight conversion stages, and the two project RBAC migrations. Verify 49 final tables, 10 conversion history rows including the Yii baseline, and the eight original `tx_migration` rows. No optional seed history was created.
- [x] Match 26 ordered source-to-target data signatures. Check IDs across 14 reference tables (86 rows), retained account fields including password hashes and mapped profile names (1,114 each), selected data in 1,113 Applicant rows and 15,622 detail rows, and exact mapped RBAC assignments. Preserve the three archive and link tables.
- [x] Verify one administrator, 1,113 users, and no manager assignment. Yii DbManager grants backend login and representative Applicant, family, and Data Master write permissions to the administrator, and denies the same permissions to a regular user.
- [x] Run `project/update --dry-run` and repeat `project/update`. Both find zero pending migrations. The ordered database dump checksum, table inventory, and migration histories match before and after the repeat.

## Batch 40 — Shared hosting verification
- [x] Add a Taskctl hosting workflow and configuration check based on Yii2 Demografi. Verify publication in a disposable local directory and exercise valid and invalid synthetic configuration through MySQL.
- [x] Verify a local HTTPS subdomain with Apache and PHP-FPM. The frontend and login page respond, the backend redirects to its HTTPS login URL, both CSS bundles load, and public storage serves static files while denying PHP files. The certificate challenge path remains accessible.
- [ ] Confirm the actual hosting provider's DNS, TLS certificate, authentication and storage after the owner publishes the application.

## Batch 41 — Full regression testing
- [x] Run all configured Codeception suites against a fresh disposable `yii2_enrolment_test` through a MySQL Unix socket. Run HTTP acceptance on a loopback PHP server. The standard run passed 212 tests with 2,027 assertions and skipped 14 opt-in tests.
- [x] Run all 14 opt-in cases on dedicated disposable schemas. Model, search, foundation, setup, cleanup, and seed isolation checks passed with 1,485 assertions. The seed isolation case used a separate loopback TCP instance as required by its DSN guard.
- [x] Align test home and Timeline routes with the current application, verify redirects after login and signup, and allow the event activation test to commit its own transaction. Mark project-owned Applicant CRUD files for preservation and verify all five Applicant controllers are preserved in an explicit overwrite dry run.

## Batch 42 — Finalize documentation
- [x] Document the verified local and shared-hosting workflows in the README. Keep all console commands in one block and distinguish empty database setup from existing database updates.
- [x] Align the detailed installation and migration guides with verified behavior, including the local frontend root URL and Taskctl installation and publication.
- [x] Review release readiness. Fresh setup, audited legacy upgrade, and the full Codeception regression passed locally. Provider DNS, TLS, authentication, storage, and the original legacy document archive still need owner verification. Branch integration remains pending.

## Batch 43 — Integrate dev-template into dev
- [ ] Obtain owner approval and verify branch state.
- [ ] Review integration and regression.

## Batch 44 — Review and integrate dev into master
- [ ] Obtain explicit release approval and verify actual target branch; no direct agent push to master.
- [ ] Record final integration status.
