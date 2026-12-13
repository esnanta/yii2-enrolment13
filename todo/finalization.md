# Finalization checklist

See [roadmap](roadmap.md). Planned work is not implemented until verified. Each batch requires approved scope, focused diff review and recorded local verification.

## Batch 36 — Audit unused legacy source
- [ ] Identify obsolete modules and dependencies.
- [ ] Approve cleanup scope.

## Batch 37 — Clean up dependencies and code
- [ ] Remove approved unused code/packages.
- [ ] Verify references and regressions.

## Batch 38 — Fresh installation verification
- [ ] Test complete empty-database setup.
- [ ] Record results.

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
