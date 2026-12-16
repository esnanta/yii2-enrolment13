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
- [ ] Test populated fixture upgrade and repeat update.
- [ ] Compare retained data, access and behavior.

## Batch 40 — Shared hosting verification
- [ ] Verify documented HTTPS subdomain configuration and deployment.
- [ ] Test routes, authentication and storage.

## Batch 41 — Full regression testing
- [ ] Run complete supported suite.
- [ ] Record results and blockers.

## Batch 42 — Finalize documentation
- [ ] Update verified usage and remaining limitations.
- [ ] Review release readiness.

## Batch 43 — Integrate dev-template into dev
- [ ] Obtain owner approval and verify branch state.
- [ ] Review integration and regression.

## Batch 44 — Review and integrate dev into master
- [ ] Obtain explicit release approval and verify actual target branch; no direct agent push to master.
- [ ] Record final integration status.
