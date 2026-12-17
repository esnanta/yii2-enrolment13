# Batch 12 — Rebuild legacy RBAC

Scope is the isolated development/test fixture. Fresh installations keep the original starter-kit migrations. Deployment orchestration remains in Batch 14.

- [x] 12A. Pin the complete migration inventory and allow each earlier fixture command to execute its bounded stage. Reject repeated prefix conversion when legacy history exists.
- [x] 12B. Owner replayed the individual commands through Batch 10 and passed the RBAC audit.
- [x] 12C. Audit the pinned dump statically. The four legacy tables contain 140 items, 148 links, 1,114 distinct account assignments and zero rules. Six links refer to missing archive actions.
- [x] 12D. Owner approved 1,113 regular accounts as user and one active, independently confirmed admin as administrator. No direct manager assignment. Reject unknown roles, duplicates, missing accounts and failed confirmation.
- [x] 12E. Implement the guarded rebuild, verified starter-kit baseline and separate legacy schema cleanup. Omit old permissions and serialized data. Keep project-specific permissions for approved application actions in the project RBAC stream.
- [x] 12F. Owner verified the standalone RBAC rebuild and removal of all four legacy auth tables.
- [ ] Verify transaction failure recovery and repeat rebuild refusal. No production changes authorized.
- [x] 12G. Implement two-prompt fixture replay, concise output, verbose mode and stop-on-error coverage.
- [x] 12H. Detect the sole active legacy administrator and share a default-no confirmation across standalone rebuild and replay.
- [x] 12I. Verify migrated assignments and effective permissions read-only. Exercise form login and protected routes on a separate synthetic schema.
- [ ] Verify a complete single-command replay on a future empty disposable target.

## Local verification

PHP lint passed for eight changed PHP files. Console command discovery passed. The targeted console suite passed 54 tests with 216 assertions, including bounded replay selection without database writes and synthetic role checks with an in-memory Yii manager. The read-only MySQL audit refused the empty test schema as expected. The MySQL rebuild, rollback and cleanup have not run.

The owner subsequently verified the individual commands through the read-only RBAC audit. The reported fixture has eight legacy and five project history rows, 86 reference rows, 16,735 applicant/detail rows, 1,113 regular accounts, one active administrator candidate and six orphan links. The target RBAC tables were empty. These counts describe the state before the standalone rebuild.

Batch 12G passed lint on eight PHP files and 59 targeted tests with 381 assertions. A simulated interactive run checked compact and verbose output and cancellation at the administrator prompt. The live command refused the populated TEST_DB before import. No fixture was cleared or rebuilt during this check.

The owner then reported a successful standalone rebuild with the manual ID prompt. The migration removed all four legacy auth tables and verified 1,113 direct user grants, one administrator and zero direct manager grants. The subsequent read-only audit refused at preflight. Preserve the converted fixture for access checks.

Batch 12H passed five PHP syntax checks and 62 targeted tests with 384 assertions. A synthetic terminal check verified the compact-mode prompt, default cancellation and explicit approval. The new prompt has not been used to rewrite the already converted fixture.

### 12I — Access verification

The read-only check matched all 1,114 direct assignments against the pinned legacy source. Only the active administrator had backend access. All 357 active and 756 inactive regular accounts lacked that permission. No real credentials were used.

The [demographic access test](https://github.com/esnanta/yii2-demographic/blob/main/tests/backend/functional/DemographicAccessCept.php) informed the form and route checks. Its resident permissions do not apply to enrolment. With the original configuration, restoring the identity blocked inactive and deleted administrators on the next request, but both login attempts had already changed `logged_at`. The backend now uses the Yii beforeLogin event and keeps the template login form unchanged.

On isolated MySQL 8.0.46 with synthetic fixtures, backend login and RBAC passed 13 tests with 49 assertions and frontend login passed one test with four assertions. The fixture helper also refused a synthetic legacy history marker before loading. See [testing instructions](../tests/README.md#login-and-backend-access).

## Fixture replay on a future empty target

Use [project/replay-legacy](../docs/project/console-project.md#interactive-fixture-replay) for a new empty disposable TEST_DB. For troubleshooting, the individual sequence below stops at the audit. Choose one path. Never run app/setup, raw migration streams or optional seeds on this fixture.

```bash
(
set -e
php console/yii project/import-legacy
php console/yii project/convert-prefix
php console/yii project/convert-identity
php console/yii project/audit-starter-kit
php console/yii project/reconcile-page
php console/yii project/reconcile-starter-kit
php console/yii project/verify-starter-kit
php console/yii project/audit-reference-tables
php console/yii project/preflight-references
php console/yii project/reconcile-references
php console/yii project/reconcile-reference-history
php console/yii project/verify-references
php console/yii project/audit-applicants
php console/yii project/preflight-applicants
php console/yii project/reconcile-applicants
php console/yii project/reconcile-applicant-history
php console/yii project/verify-applicants
php console/yii project/audit-rbac
)
```

Expect eight legacy and five project history rows including base markers, 86 reference rows, 16,735 applicant/detail rows, empty target RBAC and no RBAC histories. Verify the active legacy administrator identity privately before execution. Do not paste personal data or credentials into reports.

## Standalone destructive step after a successful audit

Only after the above checks, verify a restorable Batch 10 backup and stop all writers. Verify the detected ID and username in the local terminal. One yes/no confirmation authorizes the administrator assignment and removal of only tx_auth_assignment, tx_auth_item_child, tx_auth_item and tx_auth_rule. No manual ID entry is required.

```bash
php console/yii project/rebuild-rbac
```

Expect three roles, two starter-kit permissions, one ownership rule, six direct hierarchy links, 1,114 assignments, four starter-kit RBAC history rows and nine legacy history rows including base markers. The project RBAC history remains absent. The pre-rebuild audit should now refuse. Check login with controlled accounts. Verify that ordinary users cannot access the backend. The administrator inherits manager access.

MySQL history creation and table drops commit independently. A failed transaction may leave the base history marker. Failed cleanup may leave committed RBAC and partial DDL. Inspect and restore the protected backup before another attempt. Do not mark history manually or run down/redo.
