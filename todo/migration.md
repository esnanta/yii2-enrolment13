# Migration verification still open

See the [console procedures](../docs/project/console-project.md#manual-fixture-replay). The four SQL files here are runtime inputs for the Starter Kit, reference and applicant audits in `ProjectController`.

- [ ] Verify the complete interactive `project/replay-legacy` on an empty disposable TEST_DB, including repeat rebuild refusal and recovery from partial failure. The recorded `project/update` rehearsal covers a separate command.
- [ ] Before deployment, compare the intended source schema, history, indirect dependencies, identity mapping, user references, profile uniqueness and storage with the approved fixture. Resolve any differences with the owner. Verify controlled login and least privilege.
- [ ] Verify target isolation, refusal of unsafe targets, stopped writers and backup restoration. Rehearse conversion and recovery on a private copy before destructive operations. Preserve IDs, retained data and migration evidence.
- [ ] Review access to the sensitive tracked fixture with the owner. Verify physical assets and outstanding storage dependencies before any removal.
