# Migration verification still open

See the [console procedures](../docs/project/console-project.md#manual-fixture-replay). The four SQL files here are runtime inputs for the Starter Kit, reference and applicant audits in `ProjectController`.

## Manual local and hosting acceptance

Use the [documented rehearsal procedure](../docs/project/installation-project.md#manual-local-rehearsal-from-the-legacy-sql-fixture). Record the owner's actual results; do not include credentials, administrator identities or applicant information.

- [x] Read `AGENTS.md` on `dev-template` and inspect the implemented clear, import and update commands; document their targets and execution order.
- [ ] Local: confirm branch synchronization and separation from the automated test database before switching the application connection.
- [x] Local: verify console bootstrap and help for clear, import and update (owner log, 2026-12-18).
- [x] Local: clear the target and verify it is empty (44 objects removed; owner log, 2026-12-18).
- [x] Local: import the pinned raw legacy SQL fixture and verify import and orphan audit results (38 tables, 39 foreign keys, 21,689 rows; six orphan references on `tx_auth_item_child_ibfk_2`, consistent with the known legacy RBAC anomaly by count; owner log, 2026-12-18). No setup or replay commands were run. Exact orphan set remains subject to RBAC conversion preflight.
- [x] Local: redirect the application connection to the imported schema and verify raw-legacy dry-run (owner log, 2026-12-18: `State: raw legacy`, 12 approved legacy tables planned for removal, `tx_migration` and physical files retained, two pending project RBAC migrations; no writes).
- [ ] Local: verify the restorable raw backup and stopped writers, confirm the detected administrator and complete interactive update.
- [ ] Local: verify converted-legacy dry-run and zero pending migrations.
- [ ] Local: owner accepts frontend, backend, authentication and permissions, applicant workflows, reports and relevant storage screens.
- [ ] Hosting: rehearse against a private copy of the actual source, verify backups, convert only after local acceptance, and check console and web results.

## Additional migration safety and recovery

- [ ] Verify the complete interactive `project/replay-legacy` on an empty disposable TEST_DB, including repeat rebuild refusal and recovery from partial failure. The recorded `project/update` rehearsal covers a separate command.
- [ ] Before deployment, compare the intended source schema, history, indirect dependencies, identity mapping, user references, profile uniqueness and storage with the approved fixture. Resolve any differences with the owner. Verify controlled login and least privilege.
- [ ] Verify target isolation, refusal of unsafe targets, stopped writers and backup restoration. Rehearse conversion and recovery on a private copy before destructive operations. Preserve IDs, retained data and migration evidence.
- [ ] Review access to the sensitive tracked fixture with the owner. Verify physical assets and outstanding storage dependencies before any removal.
